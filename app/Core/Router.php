<?php
/**
 * Router
 * URL routing engine with dynamic parameter support
 */

namespace App\Core;

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    /**
     * Register a GET route
     */
    public function get(string $uri, array $action): void
    {
        $this->addRoute('GET', $uri, $action);
    }

    /**
     * Register a POST route
     */
    public function post(string $uri, array $action): void
    {
        $this->addRoute('POST', $uri, $action);
    }

    /**
     * Add a route to the registry
     */
    private function addRoute(string $method, string $uri, array $action): void
    {
        // Convert URI pattern to regex
        // e.g., /projects/{slug} → /projects/([^/]+)
        $paramNames = [];
        $pattern = preg_replace_callback('/\{([a-zA-Z_]+)\}/', function ($matches) use (&$paramNames) {
            $paramNames[] = $matches[1];
            return '([^/]+)';
        }, $uri);

        $pattern = '#^' . $pattern . '$#';

        $this->routes[$method][] = [
            'pattern' => $pattern,
            'action' => $action,
            'paramNames' => $paramNames,
        ];
    }

    /**
     * Dispatch the request to the matching route
     */
    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $uri = $request->uri();

        // Try to find a matching route
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $route) {
                if (preg_match($route['pattern'], $uri, $matches)) {
                    array_shift($matches); // Remove the full match

                    // Build named parameters
                    $params = [];
                    foreach ($route['paramNames'] as $i => $name) {
                        $params[$name] = $matches[$i] ?? null;
                    }

                    $this->callAction($route['action'], $params, $request);
                    return;
                }
            }
        }

        // No route found — 404
        $this->notFound($request);
    }

    /**
     * Call the controller action
     */
    private function callAction(array $action, array $params, Request $request): void
    {
        [$controllerClass, $method] = $action;

        if (!class_exists($controllerClass)) {
            throw new \RuntimeException("Controller not found: {$controllerClass}");
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $method)) {
            throw new \RuntimeException("Method not found: {$controllerClass}::{$method}");
        }

        // Call with request and route params
        $controller->$method($request, $params);
    }

    /**
     * Handle 404 Not Found
     */
    private function notFound(Request $request): void
    {
        http_response_code(404);
        try {
            \App\Core\Response::view('errors.404', ['title' => '404 - Page Not Found']);
        } catch (\Exception $e) {
            if (file_exists(__DIR__ . '/../../views/errors/404.php')) {
                include __DIR__ . '/../../views/errors/404.php';
            } else {
                echo '<h1>404 — Page Not Found</h1>';
            }
        }
    }
}
