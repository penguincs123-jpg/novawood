<?php
/**
 * Nova Wood - Authentication Service
 *
 * Handles all authentication business logic:
 * login, register, logout, password reset, email verification.
 */

declare(strict_types=1);

namespace App\Services;

use App\Models\UserModel;
use App\Core\Session;
use App\Core\Application;
use App\Services\MailService;

class AuthService
{
    private UserModel $userModel;
    private Session   $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        // Use the shared session singleton from the container
        $this->session   = Application::getInstance()->make('session');
    }

    /**
     * Attempt to log in a user.
     *
     * @return array{success: bool, message: string, user?: array}
     */
    public function login(string $email, string $password, bool $remember = false, string $ip = ''): array
    {
        // Find user including password (don't use hidden fields here)
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }

        if (!(bool) $user['is_active']) {
            return ['success' => false, 'message' => 'Your account has been suspended. Please contact support.'];
        }

        // Enforce Email Verification for Customer accounts
        if ((int)$user['role_id'] === 3 && !(bool)$user['is_verified']) {
            // Bypass email verification in local development or if SMTP settings are not configured
            if (\App\Core\Config::get('APP_ENV') === 'local' || \App\Core\Config::get('MAIL_USERNAME') === 'your_email@gmail.com' || empty(\App\Core\Config::get('MAIL_USERNAME'))) {
                $this->userModel->update((int) $user['id'], [
                    'is_verified' => 1,
                    'email_verified_at' => date('Y-m-d H:i:s'),
                    'verification_token' => null
                ]);
                $user['is_verified'] = 1;
            } else {
                return [
                    'success'    => false,
                    'unverified' => true,
                    'message'    => 'Your email address is not verified yet. Please check your inbox or verify your email to log in.'
                ];
            }
        }

        // Remove sensitive data before storing in session
        unset($user['password'], $user['remember_token'], $user['password_reset_token'], $user['verification_token']);

        $this->session->setUser($user);
        $this->userModel->updateLastLogin((int) $user['id'], $ip);

        // Handle "Remember Me"
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $this->userModel->update((int) $user['id'], ['remember_token' => $token]);
            setcookie('remember_token', $token, time() + (86400 * 30), '/', '', false, true);
        }

        return ['success' => true, 'message' => 'Welcome back!', 'user' => $user];
     }

     /**
      * Register a new customer account.
      *
      * @return array{success: bool, message: string, user_id?: int}
      */
     public function register(array $data): array
     {
         // Check email uniqueness
         if ($this->userModel->findByEmail($data['email'])) {
             return ['success' => false, 'message' => 'This email address is already registered.'];
         }

         $verificationToken = bin2hex(random_bytes(32));
         $isVerified = (\App\Core\Config::get('APP_ENV') === 'local' || \App\Core\Config::get('MAIL_USERNAME') === 'your_email@gmail.com' || empty(\App\Core\Config::get('MAIL_USERNAME'))) ? 1 : 0;

         $userId = $this->userModel->create([
             'role_id'            => 3, // Customer
             'first_name'         => $data['first_name'],
             'last_name'          => $data['last_name'],
             'email'              => $data['email'],
             'phone'              => $data['phone'] ?? null,
             'password'           => password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]),
             'verification_token' => $isVerified ? null : $verificationToken,
             'is_active'          => 1,
             'is_verified'        => $isVerified,
             'email_verified_at'  => $isVerified ? date('Y-m-d H:i:s') : null,
         ]);

         // Send verification email
         if (!$isVerified) {
             $fullName = trim($data['first_name'] . ' ' . $data['last_name']);
             (new MailService())->sendVerificationEmail($data['email'], $fullName, $verificationToken);
         }

         return ['success' => true, 'message' => 'Account created successfully!', 'user_id' => (int) $userId];
     }

    /**
     * Log out the current user.
     */
    public function logout(): void
    {
        // Clear remember token cookie
        if (isset($_COOKIE['remember_token'])) {
            $userId = $this->session->getUserId();
            if ($userId) {
                $this->userModel->update($userId, ['remember_token' => null]);
            }
            setcookie('remember_token', '', time() - 3600, '/');
        }

        $this->session->logout();
    }

    /**
     * Initiate password reset flow.
     *
     * @return array{success: bool, message: string}
     */
    public function forgotPassword(string $email): array
    {
        $user = $this->userModel->findByEmail($email);

        // Always return success to prevent email enumeration
        if (!$user) {
            return ['success' => true, 'message' => 'If an account exists, a reset link has been sent.'];
        }

        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour

        $this->userModel->update((int) $user['id'], [
            'password_reset_token'   => $token,
            'password_reset_expires' => $expires,
        ]);

        // Send reset email
        $fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
        $fullName = $fullName ?: $user['email'];
        (new MailService())->sendPasswordResetEmail($user['email'], $fullName, $token);

        return ['success' => true, 'message' => 'If an account exists, a reset link has been sent.'];
    }

    /**
     * Complete password reset.
     *
     * @return array{success: bool, message: string}
     */
    public function resetPassword(string $token, string $password): array
    {
        $user = $this->userModel->findByToken('password_reset_token', $token);

        if (!$user) {
            return ['success' => false, 'message' => 'Invalid or expired reset link.'];
        }

        if (strtotime($user['password_reset_expires']) < time()) {
            return ['success' => false, 'message' => 'This reset link has expired. Please request a new one.'];
        }

        $this->userModel->update((int) $user['id'], [
            'password'               => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'password_reset_token'   => null,
            'password_reset_expires' => null,
        ]);

        return ['success' => true, 'message' => 'Password updated successfully. You can now log in.'];
    }

    /**
     * Try to authenticate via remember me cookie.
     */
    public function tryRememberMe(): void
    {
        if ($this->session->isLoggedIn()) return;

        $token = $_COOKIE['remember_token'] ?? null;
        if (!$token) return;

        $user = $this->userModel->findByRememberToken($token);

        if ($user && (bool) $user['is_active']) {
            unset($user['password'], $user['remember_token']);
            $this->session->setUser($user);
        } else {
            // Invalid cookie — clear it
            setcookie('remember_token', '', time() - 3600, '/');
        }
    }
}
