<?php
/**
 * Nova Wood - Session Manager
 *
 * Secure session management with flash messages,
 * CSRF token generation, and regeneration support.
 */

declare(strict_types=1);

namespace App\Core;

class Session
{
    private bool $started = false;

    /**
     * Start the session with secure settings.
     */
    public function start(): void
    {
        if ($this->started || session_status() === PHP_SESSION_ACTIVE) {
            $this->started = true;
            return;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

        session_set_cookie_params([
            'lifetime' => (int) Config::get('SESSION_LIFETIME', 7200),
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_name(Config::get('SESSION_NAME', 'nova_wood_session'));
        session_start();
        $this->started = true;

        // Regenerate session ID periodically (every 30 minutes)
        if (!isset($_SESSION['_last_regen'])) {
            $_SESSION['_last_regen'] = time();
        } elseif (time() - $_SESSION['_last_regen'] > 1800) {
            session_regenerate_id(true);
            $_SESSION['_last_regen'] = time();
        }

        // Generate CSRF token if not set
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    // -------------------------------------------------------
    // Basic Get/Set/Delete
    // -------------------------------------------------------

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function all(): array
    {
        return $_SESSION ?? [];
    }

    public function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        $this->started = false;
    }

    public function regenerate(): void
    {
        session_regenerate_id(true);
        $_SESSION['_last_regen'] = time();
    }

    // -------------------------------------------------------
    // Flash Messages
    // -------------------------------------------------------

    public function flash(string $key, mixed $value): void
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public function getFlash(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $value;
    }

    public function hasFlash(string $key): bool
    {
        return isset($_SESSION['_flash'][$key]);
    }

    /** Flash a success message */
    public function success(string $message): void
    {
        $this->flash('success', $message);
    }

    /** Flash an error message */
    public function error(string $message): void
    {
        $this->flash('error', $message);
    }

    /** Flash a warning message */
    public function warning(string $message): void
    {
        $this->flash('warning', $message);
    }

    /** Flash an info message */
    public function info(string $message): void
    {
        $this->flash('info', $message);
    }

    // -------------------------------------------------------
    // CSRF
    // -------------------------------------------------------

    public function csrfToken(): string
    {
        return $_SESSION['_csrf_token'] ?? '';
    }

    public function verifyCsrf(?string $token): bool
    {
        if (empty($token) || empty($_SESSION['_csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['_csrf_token'], $token);
    }

    // -------------------------------------------------------
    // Auth Helpers
    // -------------------------------------------------------

    public function setUser(array $user): void
    {
        $this->set('auth_user', $user);
        $this->set('auth_id',   $user['id']);
        $this->set('auth_role', $user['role_id']);
    }

    public function getUser(): ?array
    {
        return $this->get('auth_user');
    }

    public function getUserId(): ?int
    {
        $id = $this->get('auth_id');
        return $id !== null ? (int) $id : null;
    }

    public function isLoggedIn(): bool
    {
        return $this->has('auth_user');
    }

    public function logout(): void
    {
        $this->forget('auth_user');
        $this->forget('auth_id');
        $this->forget('auth_role');
        $this->regenerate();
    }

    public function getRoleId(): ?int
    {
        $r = $this->get('auth_role');
        return $r !== null ? (int) $r : null;
    }

    public function isAdmin(): bool
    {
        return in_array($this->getRoleId(), [1, 2], true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->getRoleId() === 1;
    }
}
