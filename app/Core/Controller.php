<?php
/**
 * Nova Wood - Base Controller
 *
 * All controllers extend this class to inherit shared functionality:
 * view rendering, JSON responses, redirects, auth checks, and validation.
 */

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected Request  $request;
    protected Response $response;
    protected Session  $session;

    public function __construct()
    {
        $app = Application::getInstance();
        $this->request  = $app->make('request');
        $this->response = $app->make('response');
        $this->session  = $app->make('session');
    }

    // -------------------------------------------------------
    // View Rendering
    // -------------------------------------------------------

    /**
     * Render a view with shared data automatically injected.
     */
    protected function view(string $view, array $data = []): void
    {
        // Inject global template helpers
        $data['session']    = $this->session;
        $data['flash']      = $this->getFlashMessages();
        $data['csrfToken']  = $this->session->csrfToken();
        $data['currentUrl'] = $this->request->uri();

        // Inject i18n context
        $data['locale']     = \App\Libraries\Lang::getLocale();
        $data['dir']        = \App\Libraries\Lang::getDir();
        $data['lang']       = \App\Libraries\Lang::getLang();
        $data['is_rtl']     = \App\Libraries\Lang::isRtl();

        $this->response->view($view, $data);
    }

    /**
     * Render a view inside the admin layout.
     */
    protected function adminView(string $view, array $data = []): void
    {
        $data['adminLayout'] = true;
        $this->view($view, $data);
    }

    // -------------------------------------------------------
    // JSON
    // -------------------------------------------------------

    protected function json(mixed $data, int $status = 200): void
    {
        $this->response->json($data, $status);
    }

    protected function success(string $message, array $data = [], int $status = 200): void
    {
        $this->response->success($message, $data, $status);
    }

    protected function error(string $message, int $status = 400, array $errors = []): void
    {
        $this->response->error($message, $status, $errors);
    }

    // -------------------------------------------------------
    // Redirects
    // -------------------------------------------------------

    protected function redirect(string $url): void
    {
        $this->response->redirect($url);
    }

    protected function back(): void
    {
        $this->response->back();
    }

    protected function redirectWithSuccess(string $url, string $message): void
    {
        $this->session->success($message);
        $this->redirect($url);
    }

    protected function redirectWithError(string $url, string $message): void
    {
        $this->session->error($message);
        $this->redirect($url);
    }

    // -------------------------------------------------------
    // CSRF
    // -------------------------------------------------------

    protected function verifyCsrf(): void
    {
        $token = $this->request->post('_csrf_token') ?? $this->request->header('X-CSRF-TOKEN');

        if (!$this->session->verifyCsrf($token)) {
            if ($this->request->isAjax()) {
                $this->error('CSRF token mismatch.', 403);
            }
            abort(403, 'CSRF token mismatch.');
        }
    }

    // -------------------------------------------------------
    // Auth Guards
    // -------------------------------------------------------

    protected function requireAuth(): void
    {
        if (!$this->session->isLoggedIn()) {
            if ($this->request->isAjax()) {
                $this->error('Unauthenticated.', 401);
            }
            $this->session->set('intended_url', $this->request->uri());
            $this->redirect('/login');
        }
    }

    protected function requireAdmin(): void
    {
        if (!$this->session->isAdmin()) {
            if ($this->request->isAjax()) {
                $this->error('Forbidden.', 403);
            }
            abort(403, 'Access denied.');
        }
    }

    protected function requireSuperAdmin(): void
    {
        if (!$this->session->isSuperAdmin()) {
            abort(403, 'Super admin access required.');
        }
    }

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    private function getFlashMessages(): array
    {
        return [
            'success' => $this->session->getFlash('success'),
            'error'   => $this->session->getFlash('error'),
            'warning' => $this->session->getFlash('warning'),
            'info'    => $this->session->getFlash('info'),
        ];
    }

    protected function paginate(int $total, int $perPage, int $page): array
    {
        $lastPage = (int) ceil($total / $perPage);
        $page     = max(1, min($page, $lastPage));

        return [
            'total'       => $total,
            'per_page'    => $perPage,
            'current'     => $page,
            'last_page'   => $lastPage,
            'offset'      => ($page - 1) * $perPage,
            'has_prev'    => $page > 1,
            'has_next'    => $page < $lastPage,
        ];
    }
}
