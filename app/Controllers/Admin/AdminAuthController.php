<?php
/**
 * Nova Wood - Admin Authentication Controller
 */

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;
use App\Validation\Validator;

class AdminAuthController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        parent::__construct();
        $this->authService = new AuthService();
    }

    public function loginForm(Request $request, Response $response): void
    {
        // If already logged in as admin, redirect to dashboard
        if ($this->session->isLoggedIn() && $this->session->isAdmin()) {
            $this->redirect('/admin/dashboard');
        }

        $this->view('admin.auth.login', [
            'title' => 'Admin Login — Nova Wood Panel',
        ]);
    }

    public function login(Request $request, Response $response): void
    {
        $this->verifyCsrf();

        $validator = Validator::make($request->all(), [
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            $this->session->flash('errors', $validator->errors());
            $this->session->flash('old', $request->only(['email']));
            $this->back();
            return;
        }

        $result = $this->authService->login(
            $request->post('email'),
            $request->raw('password'),
            false,
            $request->ip()
        );

        if (!$result['success']) {
            $this->session->error($result['message']);
            $this->back();
            return;
        }

        // Verify role of logged-in user is Admin or Super Admin
        if (!in_array((int) $result['user']['role_id'], [1, 2], true)) {
            $this->authService->logout();
            $this->session->error('Unauthorized access. Admin privileges required.');
            $this->redirect('/admin/login');
            return;
        }

        // Log successful admin login
        \App\Services\ActivityLogger::log(
            'admin_login',
            'users',
            (int)$result['user']['id'],
            "Admin user #{$result['user']['id']} logged in from IP {$request->ip()}"
        );

        $this->redirect('/admin/dashboard');
    }

    public function logout(Request $request, Response $response): void
    {
        $userId = $this->session->getUserId();
        if ($userId) {
            \App\Services\ActivityLogger::log(
                'admin_logout',
                'users',
                (int)$userId,
                "Admin user #{$userId} logged out"
            );
        }
        $this->authService->logout();
        $this->session->success('Logged out from admin panel.');
        $this->redirect('/admin/login');
    }
}
