<?php
/**
 * Nova Wood - Admin Middleware
 *
 * Restricts access to admin panel routes.
 * Roles 1 (Super Admin) and 2 (Admin) are allowed.
 */

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Application;

class AdminMiddleware
{
    public function handle(Request $request, Response $response, callable $next): void
    {
        $session = Application::getInstance()->make('session');

        if (!$session->isLoggedIn()) {
            $response->redirect('/admin/login');
            return;
        }

        if (!$session->isAdmin()) {
            abort(403, 'You do not have permission to access the admin panel.');
        }

        $next();
    }
}

