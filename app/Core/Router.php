<?php
/**
 * Nova Wood - HTTP Router
 *
 * RESTful router with middleware support, named routes,
 * route groups, and parameter extraction.
 */

declare(strict_types=1);

namespace App\Core;

class Router
{
    /** @var array<string, array> Registered routes indexed by method */
    private array $routes = [];

    /** @var array Named route cache */
    private array $namedRoutes = [];

    /** @var array Current route group attributes */
    private array $groupStack = [];

    private Application $app;

    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    // -------------------------------------------------------
    // Route Registration
    // -------------------------------------------------------

    public function get(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('GET', $uri, $action, $name);
    }

    public function post(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('POST', $uri, $action, $name);
    }

    public function put(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('PUT', $uri, $action, $name);
    }

    public function patch(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('PATCH', $uri, $action, $name);
    }

    public function delete(string $uri, array|callable $action, ?string $name = null): self
    {
        return $this->addRoute('DELETE', $uri, $action, $name);
    }

    /**
     * Register a route group with shared attributes.
     */
    public function group(array $attributes, callable $callback): void
    {
        $this->groupStack[] = $attributes;
        $callback($this);
        array_pop($this->groupStack);
    }

    /**
     * Generate a URL for a named route.
     */
    public function route(string $name, array $params = []): string
    {
        if (!isset($this->namedRoutes[$name])) {
            throw new \RuntimeException("Route [{$name}] not defined.");
        }

        $uri = $this->namedRoutes[$name];

        foreach ($params as $key => $value) {
            $uri = str_replace([':' . $key, '{' . $key . '}'], (string) $value, $uri);
        }

        return $uri;
    }

    // -------------------------------------------------------
    // Dispatch
    // -------------------------------------------------------

    /**
     * Dispatch the current request to the appropriate handler.
     */
    public function dispatch(Request $request, Response $response): void
    {
        $method = $request->method();
        $uri    = $request->uri();

        // Support method spoofing via _method POST field
        if ($method === 'POST' && $request->post('_method')) {
            $method = strtoupper($request->post('_method'));
        }

        $matched = $this->match($method, $uri);

        if ($matched === null) {
            // Try GET routes for 405
            $any = $this->match('GET', $uri);
            if ($any !== null) {
                $response->status(405)->json(['error' => 'Method Not Allowed']);
                return;
            }
            $response->status(404);
            $this->renderError(404, $request, $response);
            return;
        }

        // Merge URL params into request
        $request->setRouteParams($matched['params']);

        // Run middleware pipeline
        $middlewares = $matched['route']['middlewares'] ?? [];
        $handler     = fn() => $this->runAction($matched['route']['action'], $request, $response, $matched['params']);

        $pipeline = $this->buildPipeline($middlewares, $handler, $request, $response);
        $pipeline();
    }

    // -------------------------------------------------------
    // Private Helpers
    // -------------------------------------------------------

    private function addRoute(string $method, string $uri, array|callable $action, ?string $name): self
    {
        // Merge group attributes
        $prefix      = $this->getGroupAttribute('prefix', '');
        $middlewares = $this->getGroupMiddlewares();

        $uri = '/' . trim($prefix . '/' . trim($uri, '/'), '/');

        $route = [
            'uri'         => $uri,
            'action'      => $action,
            'middlewares' => $middlewares,
            'pattern'     => $this->buildPattern($uri),
        ];

        $this->routes[$method][] = $route;

        if ($name) {
            $this->namedRoutes[$name] = $uri;
        }

        return $this;
    }

    private function getGroupAttribute(string $key, mixed $default): mixed
    {
        foreach (array_reverse($this->groupStack) as $group) {
            if (isset($group[$key])) {
                return $group[$key];
            }
        }
        return $default;
    }

    /**
     * Merge middlewares from all levels of the group stack (outermost first).
     */
    private function getGroupMiddlewares(): array
    {
        $middlewares = [];
        foreach ($this->groupStack as $group) {
            if (!empty($group['middleware'])) {
                foreach ((array) $group['middleware'] as $mw) {
                    if (!in_array($mw, $middlewares, true)) {
                        $middlewares[] = $mw;
                    }
                }
            }
        }
        return $middlewares;
    }

    private function buildPattern(string $uri): string
    {
        // Convert :param or {param} to named capture groups
        $pattern = preg_replace(
            ['#\{([a-zA-Z_]+)\}#', '#:([a-zA-Z_]+)#'],
            '(?P<$1>[^/]+)',
            $uri
        );
        return '#^' . $pattern . '$#';
    }

    private function match(string $method, string $uri): ?array
    {
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['pattern'], $uri, $matches)) {
                // Extract named params only
                $params = array_filter(
                    $matches,
                    fn($k) => is_string($k),
                    ARRAY_FILTER_USE_KEY
                );
                return ['route' => $route, 'params' => $params];
            }
        }

        return null;
    }

    private function runAction(array|callable $action, Request $request, Response $response, array $params): void
    {
        if (is_callable($action)) {
            $action($request, $response, $params);
            return;
        }

        [$controllerClass, $method] = $action;

        // Resolve controller from container or instantiate directly
        try {
            $controller = $this->app->make($controllerClass);
        } catch (\RuntimeException) {
            $controller = new $controllerClass();
        }

        if (!method_exists($controller, $method)) {
            throw new \RuntimeException("Method [{$method}] not found on [{$controllerClass}].");
        }

        $controller->{$method}($request, $response, $params);
    }

    private function buildPipeline(array $middlewares, callable $final, Request $req, Response $res): callable
    {
        $pipeline = $final;

        foreach (array_reverse($middlewares) as $middlewareClass) {
            $next = $pipeline;
            $mw   = new $middlewareClass();
            $pipeline = fn() => $mw->handle($req, $res, $next);
        }

        return $pipeline;
    }

    private function renderError(int $code, Request $request, Response $response): void
    {
        $view = VIEW_PATH . "/errors/{$code}.php";

        if (file_exists($view)) {
            require $view;
        } else {
            echo "<h1>Error {$code}</h1>";
        }
    }
}
