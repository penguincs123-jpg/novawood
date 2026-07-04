<?php
/**
 * Nova Wood - HTTP Response
 *
 * Fluent HTTP response builder: status codes, headers,
 * redirects, JSON responses, and view rendering.
 */

declare(strict_types=1);

namespace App\Core;

class Response
{
    private int    $statusCode = 200;
    private array  $headers    = [];

    // -------------------------------------------------------
    // Status
    // -------------------------------------------------------

    public function status(int $code): static
    {
        $this->statusCode = $code;
        http_response_code($code);
        return $this;
    }

    // -------------------------------------------------------
    // Headers
    // -------------------------------------------------------

    public function header(string $name, string $value): static
    {
        $this->headers[$name] = $value;
        header("{$name}: {$value}");
        return $this;
    }

    public function contentType(string $type): static
    {
        return $this->header('Content-Type', $type);
    }

    // -------------------------------------------------------
    // Redirects
    // -------------------------------------------------------

    public function redirect(string $url, int $code = 302): void
    {
        // If relative path (starts with /), prepend the base path for XAMPP subdirectory support
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            $url = base_path() . $url;
        }
        http_response_code($code);
        header("Location: {$url}");
        exit;
    }

    public function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? base_path() . '/';
        $this->redirect($referer);
    }

    // -------------------------------------------------------
    // JSON
    // -------------------------------------------------------

    public function json(mixed $data, int $status = 200): void
    {
        $this->status($status)
             ->contentType('application/json; charset=UTF-8')
             ->header('X-Content-Type-Options', 'nosniff');

        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public function success(string $message, array $data = [], int $status = 200): void
    {
        $this->json(['success' => true, 'message' => $message, 'data' => $data], $status);
    }

    public function error(string $message, int $status = 400, array $errors = []): void
    {
        $payload = ['success' => false, 'message' => $message];
        if (!empty($errors)) {
            $payload['errors'] = $errors;
        }
        $this->json($payload, $status);
    }

    // -------------------------------------------------------
    // View Rendering
    // -------------------------------------------------------

    /**
     * Render a view template with data.
     *
     * @param string $view  Dot-notation path relative to Views/ (e.g., 'frontend.home.index')
     * @param array  $data  Variables to extract into view scope
     */
    public function view(string $view, array $data = []): void
    {
        $file = VIEW_PATH . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($file)) {
            throw new \RuntimeException("View [{$view}] not found at [{$file}].");
        }

        // Extract data into local scope
        extract($data, EXTR_SKIP);

        require $file;
    }

    /**
     * Render a view and return its output as a string.
     */
    public function renderToString(string $view, array $data = []): string
    {
        ob_start();
        $this->view($view, $data);
        return ob_get_clean();
    }

    // -------------------------------------------------------
    // Download / File
    // -------------------------------------------------------

    public function download(string $filePath, string $fileName): void
    {
        if (!file_exists($filePath)) {
            $this->status(404);
            return;
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Content-Length: ' . filesize($filePath));
        header('Pragma: public');
        readfile($filePath);
        exit;
    }

    // -------------------------------------------------------
    // No-Cache
    // -------------------------------------------------------

    public function noCache(): static
    {
        return $this
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }
}
