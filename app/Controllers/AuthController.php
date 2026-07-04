<?php
/**
 * Nova Wood - Auth Controller
 *
 * Handles login, register, logout, email verification, password reset.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;
use App\Validation\Validator;
use App\Models\CartModel;

class AuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        parent::__construct();
        $this->authService = new AuthService();

        // Try remember me on every request
        $this->authService->tryRememberMe();
    }

    // -------------------------------------------------------
    // Login
    // -------------------------------------------------------

    public function loginForm(Request $request, Response $response): void
    {
        if ($this->session->isLoggedIn()) {
            $this->redirect('/account');
        }

        $this->view('frontend.auth.login', [
            'title'       => 'Login — Nova Wood',
            'meta_desc'   => 'Sign in to your Nova Wood account to manage orders and wishlist.',
        ]);
    }

    public function login(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $rateLimiter = new \App\Services\RateLimiter();
        $rateLimitKey = 'login:' . $request->ip();

        // Limit login attempts to 5 per 60 seconds
        if ($rateLimiter->tooManyAttempts($rateLimitKey, 5, 60)) {
            $seconds = $rateLimiter->availableIn($rateLimitKey, 60);
            $message = "Too many login attempts. Please try again in {$seconds} seconds.";
            if ($request->isAjax()) {
                $this->error($message, 429);
                return;
            }
            $this->session->error($message);
            $this->back();
            return;
        }

        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            $rateLimiter->hit($rateLimitKey);
            if ($request->isAjax()) {
                $this->error('Validation failed.', 422, $validator->errors());
                return;
            }
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $request->only(['email']));
            $this->back();
            return;
        }

        $result = $this->authService->login(
            $request->post('email'),
            $request->raw('password'),
            (bool) $request->post('remember'),
            $request->ip()
        );

        if (!$result['success']) {
            $rateLimiter->hit($rateLimitKey);
            if ($request->isAjax()) {
                $this->error($result['message'], 401);
                return;
            }
            $this->session->error($result['message']);
            $this->back();
            return;
        }

        // Clear attempts on success
        $rateLimiter->clear($rateLimitKey);

        // Merge guest cart
        $cartModel = new CartModel();
        $cartModel->mergeGuestCart(session_id(), $result['user']['id']);

        if ($request->isAjax()) {
            $this->success($result['message'], ['redirect' => $this->getIntendedUrl()]);
            return;
        }

        $this->redirect($this->getIntendedUrl());
    }

    // -------------------------------------------------------
    // Register
    // -------------------------------------------------------

    public function registerForm(Request $request, Response $response): void
    {
        if ($this->session->isLoggedIn()) {
            $this->redirect('/account');
        }

        $this->view('frontend.auth.register', [
            'title'     => 'Create Account — Nova Wood',
            'meta_desc' => 'Create your Nova Wood account to shop, track orders, and save your favourites.',
        ]);
    }

    public function register(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|min:2|max:80',
            'last_name'  => 'required|min:2|max:80',
            'email'      => 'required|email|max:180|unique:users,email',
            'phone'      => 'required|min:8|max:20',
            'password'   => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            if ($request->isAjax()) {
                $this->error('Validation failed.', 422, $validator->errors());
                return;
            }
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $request->only(['first_name', 'last_name', 'email', 'phone']));
            $this->back();
            return;
        }

        $result = $this->authService->register([
            'first_name' => $request->post('first_name'),
            'last_name'  => $request->post('last_name'),
            'email'      => $request->post('email'),
            'phone'      => $request->post('phone'),
            'password'   => $request->raw('password'),
        ]);

        if (!$result['success']) {
            if ($request->isAjax()) {
                $this->error($result['message'], 422);
                return;
            }
            $this->session->error($result['message']);
            $this->back();
            return;
        }

        // Registration successful — user must verify email before logging in
        $this->session->success(
            '✅ Account created! A verification link has been sent to <strong>' .
            htmlspecialchars($request->post('email')) .
            '</strong>. Please check your inbox (and spam folder) to activate your account.'
        );

        if ($request->isAjax()) {
            $this->success($result['message'], ['redirect' => '/login']);
            return;
        }

        $this->redirect('/login');
    }

    // -------------------------------------------------------
    // Logout
    // -------------------------------------------------------

    public function logout(Request $request, Response $response): void
    {
        $this->authService->logout();
        $this->session->success('You have been logged out successfully.');
        $this->redirect('/');
    }

    // -------------------------------------------------------
    // Email Verification
    // -------------------------------------------------------

    public function verifyEmail(Request $request, Response $response, array $params): void
    {
        $token = $params['token'] ?? '';

        $userModel = new \App\Models\UserModel();
        $success   = $userModel->verifyEmail($token);

        if ($success) {
            $this->session->success('Email verified successfully! You can now log in.');
        } else {
            $this->session->error('Invalid or expired verification link.');
        }

        $this->redirect('/login');
    }

    public function resendVerificationForm(Request $request, Response $response): void
    {
        $this->view('frontend.auth.resend-verification', [
            'title' => 'Resend Verification Link — Nova Wood',
        ]);
    }

    public function resendVerification(Request $request, Response $response): void
    {
        $this->verifyCsrf();
        $email = trim((string)$request->post('email', ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->error('Please enter a valid email address.');
            $this->back();
            return;
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->findByEmail($email);

        if ($user) {
            if ((bool)$user['is_verified']) {
                $this->session->success('Your email is already verified. You can log in.');
                $this->redirect('/login');
                return;
            }

            // Generate new token if empty or recreate it
            $token = $user['verification_token'];
            if (!$token) {
                $token = bin2hex(random_bytes(32));
                $userModel->update((int)$user['id'], ['verification_token' => $token]);
            }

            $fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
            $fullName = $fullName ?: $user['email'];
            
            (new \App\Services\MailService())->sendVerificationEmail($user['email'], $fullName, $token);
        }

        // Always show success message to prevent email harvesting
        $this->session->success('If the email is registered and not verified yet, a new verification link has been sent.');
        $this->redirect('/login');
    }

    // -------------------------------------------------------
    // Forgot Password
    // -------------------------------------------------------

    public function forgotForm(Request $request, Response $response): void
    {
        $this->view('frontend.auth.forgot-password', [
            'title' => 'Forgot Password — Nova Wood',
        ]);
    }

    public function forgotPassword(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $rateLimiter = new \App\Services\RateLimiter();
        $rateLimitKey = 'forgot_password:' . $request->ip();

        // Limit forgot password attempts to 3 per 300 seconds (5 minutes)
        if ($rateLimiter->tooManyAttempts($rateLimitKey, 3, 300)) {
            $seconds = $rateLimiter->availableIn($rateLimitKey, 300);
            $this->session->error("Too many password reset requests. Please try again in {$seconds} seconds.");
            $this->back();
            return;
        }

        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            $rateLimiter->hit($rateLimitKey);
            $this->session->error('Please enter a valid email address.');
            $this->back();
            return;
        }

        $rateLimiter->hit($rateLimitKey);
        $result = $this->authService->forgotPassword($request->post('email'));
        $this->session->success($result['message']);
        $this->back();
    }

    // -------------------------------------------------------
    // Reset Password
    // -------------------------------------------------------

    public function resetForm(Request $request, Response $response, array $params): void
    {
        $this->view('frontend.auth.reset-password', [
            'title' => 'Reset Password — Nova Wood',
            'token' => $params['token'] ?? '',
        ]);
    }

    public function resetPassword(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $validator = Validator::make($request->all(), [
            'token'    => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->back();
            return;
        }

        $result = $this->authService->resetPassword(
            $request->post('token'),
            $request->raw('password')
        );

        if ($result['success']) {
            $this->session->success($result['message']);
            $this->redirect('/login');
        } else {
            $this->session->error($result['message']);
            $this->back();
        }
    }

    // -------------------------------------------------------
    // Helper
    // -------------------------------------------------------

    private function getIntendedUrl(): string
    {
        $url = $this->session->get('intended_url', '/account');
        $this->session->forget('intended_url');

        // Don't redirect to admin if customer
        if (str_starts_with($url, '/admin') && !$this->session->isAdmin()) {
            $url = '/account';
        }

        return $url;
    }
}
