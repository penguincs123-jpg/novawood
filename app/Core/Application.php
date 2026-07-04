<?php
/**
 * Nova Wood - Application Service Container
 *
 * Lightweight IoC container for dependency injection.
 * Supports binding, singletons, and auto-resolution.
 */

declare(strict_types=1);

namespace App\Core;

class Application
{
    /** @var array<string, callable> Registered bindings */
    private array $bindings = [];

    /** @var array<string, mixed> Singleton instances */
    private array $singletons = [];

    /** @var static Singleton application instance */
    private static self $instance;

    public function __construct()
    {
        static::$instance = $this;
    }

    /**
     * Get the global application instance.
     */
    public static function getInstance(): static
    {
        return static::$instance;
    }

    /**
     * Bind an abstract to a concrete factory callable.
     */
    public function bind(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    /**
     * Bind as a singleton (resolved once, reused thereafter).
     */
    public function singleton(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = function () use ($abstract, $factory) {
            if (!isset($this->singletons[$abstract])) {
                $this->singletons[$abstract] = $factory($this);
            }
            return $this->singletons[$abstract];
        };
    }

    /**
     * Resolve an abstract from the container.
     *
     * @throws \RuntimeException if not bound
     */
    public function make(string $abstract): mixed
    {
        if (isset($this->bindings[$abstract])) {
            return ($this->bindings[$abstract])($this);
        }

        // Try to auto-instantiate if class exists
        if (class_exists($abstract)) {
            return new $abstract();
        }

        throw new \RuntimeException("Service [{$abstract}] is not bound in the container.");
    }

    /**
     * Boot the application — dispatch the current HTTP request.
     */
    public function run(): void
    {
        try {
            $router = $this->make('router');
            $router->dispatch(
                $this->make('request'),
                $this->make('response')
            );
        } catch (\Throwable $e) {
            $this->handleException($e);
        }
    }

    /**
     * Global exception handler.
     */
    private function handleException(\Throwable $e): void
    {
        $debug = Config::get('APP_DEBUG', false);

        // Log the error
        $logFile = STORAGE_PATH . '/logs/app.log';
        $logLine = sprintf(
            "[%s] %s: %s in %s:%d\n%s\n",
            date('Y-m-d H:i:s'),
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );
        error_log($logLine, 3, $logFile);

        if (!headers_sent()) {
            http_response_code(500);
        }

        if ($debug) {
            echo '<pre style="background:#1a1a2e;color:#e94560;padding:20px;font-family:monospace">';
            echo '<strong>Nova Wood — Exception</strong>' . PHP_EOL;
            echo htmlspecialchars($logLine);
            echo '</pre>';
        } else {
            require VIEW_PATH . '/errors/500.php';
        }
    }
}
