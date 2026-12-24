<?php
/**
 * Nova Wood - HTTP Request Wrapper
 *
 * Wraps PHP superglobals with type-safe accessors,
 * CSRF protection, and file upload handling.
 */

declare(strict_types=1);

namespace App\Core;

class Request
{
    /** @var array URL route parameters set by router */
    private array $routeParams = [];

    // -------------------------------------------------------
    // HTTP Method & URI
    // -------------------------------------------------------

    public function method(): string
    {
        return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    }

    public function isMethod(string $method): bool
    {
        return $this->method() === strtoupper($method);
    }

    public function isGet(): bool  { return $this->isMethod('GET');  }
    public function isPost(): bool { return $this->isMethod('POST'); }
    public function isAjax(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
    }

    /**
     * Get the current URI path without query string.
     */
    public function uri(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';

        // Remove XAMPP base path if running in a subdirectory
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        
        // Handle root .htaccess rewrite (where SCRIPT_NAME includes /public but REQUEST_URI does not)
        if (str_ends_with($basePath, '/public') && !str_starts_with($uri, $basePath)) {
            $basePath = substr($basePath, 0, -7);
        }

        if ($basePath && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }

        // Strip query string
        $uri = parse_url($uri, PHP_URL_PATH) ?? '/';
        $trimmed = trim($uri, '/');
        return $trimmed === '' ? '/' : '/' . $trimmed;
    }

    public function fullUrl(): string
    {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        return $protocol . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $_SERVER['REQUEST_URI'];
    }

    // -------------------------------------------------------
    // Input Accessors
    // -------------------------------------------------------

    /**
     * Get all input (GET + POST merged, POST takes precedence).
     */
    public function all(): array
    {
        return array_merge($_GET, $_POST, $this->routeParams);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->sanitize($_GET[$key] ?? $this->routeParams[$key] ?? $default);
    }

    public function post(string $key, mixed $default = null): mixed
    {
        return $this->sanitize($_POST[$key] ?? $default);
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->post($key) ?? $this->get($key) ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($_POST[$key]) || isset($_GET[$key]) || isset($this->routeParams[$key]);
    }

    public function only(array $keys): array
    {
        $data = [];
        foreach ($keys as $key) {
            $data[$key] = $this->input($key);
        }
        return $data;
    }

    public function except(array $keys): array
    {
        return array_diff_key($this->all(), array_flip($keys));
    }

    // -------------------------------------------------------
    // JSON Body
    // -------------------------------------------------------

    public function json(): array
    {
        $body = file_get_contents('php://input');
        return json_decode($body ?: '{}', true) ?? [];
    }

    // -------------------------------------------------------
    // Route Parameters
    // -------------------------------------------------------

    public function setRouteParams(array $params): void
    {
        $this->routeParams = $params;
    }

    public function param(string $key, mixed $default = null): mixed
    {
        return $this->routeParams[$key] ?? $default;
    }

    // -------------------------------------------------------
    // Files
    // -------------------------------------------------------

    public function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    public function hasFile(string $key): bool
    {
        return isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK;
    }

    // -------------------------------------------------------
    // Headers & Cookies
    // -------------------------------------------------------

    public function header(string $name, mixed $default = null): mixed
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return $_SERVER[$key] ?? $default;
    }

    public function cookie(string $name, mixed $default = null): mixed
    {
        return $_COOKIE[$name] ?? $default;
    }

    public function ip(): string
    {
        return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public function userAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }

    // -------------------------------------------------------
    // Security
    // -------------------------------------------------------

    /**
     * Strip tags and trim string input to prevent XSS.
     * Arrays are sanitized recursively; other scalars are returned as-is.
     */
    private function sanitize(mixed $value): mixed
    {
        if (is_string($value)) {
            return htmlspecialchars(trim($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        if (is_array($value)) {
            return array_map([$this, 'sanitize'], $value);
        }

        return $value;
    }

    /**
     * Get raw (unsanitized) input — only use when explicitly needed.
     */
    public function raw(string $key): mixed
    {
        return $_POST[$key] ?? $_GET[$key] ?? null;
    }
}
