<?php
/**
 * Nova Wood - Auth Middleware
 *
 * Ensures the user is authenticated before accessing protected routes.
 */

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Application;

class AuthMiddleware
{
    public function handle(Request $request, Response $response, callable $next): void
    {
        $session = Application::getInstance()->make('session');

        if (!$session->isLoggedIn()) {
            if ($request->isAjax()) {
                $response->error('Unauthenticated. Please log in.', 401);
                return;
            }
            $session->set('intended_url', $request->uri());
            $response->redirect('/login');
            return;
        }

        $next();
    }
}
