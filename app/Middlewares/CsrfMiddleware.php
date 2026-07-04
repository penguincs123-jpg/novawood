<?php
/**
 * Nova Wood - CSRF Middleware
 *
 * Validates CSRF token on all state-changing requests.
 * Exempt routes (API endpoints) can be whitelisted.
 */

declare(strict_types=1);

namespace App\Middlewares;

use App\Core\Request;
use App\Core\Response;
use App\Core\Session;

class CsrfMiddleware
{
    /** Routes excluded from CSRF verification */
    private array $except = [
        '/api/*',
        '/webhook/*',
    ];

    public function handle(Request $request, Response $response, callable $next): void
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            $next();
            return;
        }

        if ($this->isExcluded($request->uri())) {
            $next();
            return;
        }

        $session = \App\Core\Application::getInstance()->make('session');
        $token   = $request->post('_csrf_token') ?? $request->header('X-CSRF-TOKEN');

        if (!$session->verifyCsrf($token)) {
            if ($request->isAjax()) {
                $response->error('CSRF token mismatch.', 419);
                return;
            }
            abort(419, 'Your session has expired. Please refresh and try again.');
        }

        $next();
    }

    private function isExcluded(string $uri): bool
    {
        foreach ($this->except as $pattern) {
            if (fnmatch($pattern, $uri)) {
                return true;
            }
        }
        return false;
    }
}
