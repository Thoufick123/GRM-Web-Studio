<?php
/**
 * Application Bootstrap
 * Initializes session, router, and dispatches the request
 */

namespace App\Core;

class App
{
    private Router $router;
    private Request $request;
    private static array $config = [];

    public function __construct()
    {
        // Load application config
        self::$config = require __DIR__ . '/../../config/app.php';

        // Initialize session
        Session::start();

        // Initialize router and request
        $this->router = new Router();
        $this->request = new Request();
    }

    /**
     * Run the application
     */
    public function run(): void
    {
        try {
            // Load route definitions
            $registerRoutes = require __DIR__ . '/../../config/routes.php';
            $registerRoutes($this->router);

            // Dispatch the current request
            $this->router->dispatch($this->request);

        } catch (\Throwable $e) {
            $this->handleException($e);
        }
    }

    /**
     * Get config value
     */
    public static function config(string $key, mixed $default = null): mixed
    {
        $keys = explode('.', $key);
        $value = self::$config;

        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }

    /**
     * Get the base URL
     */
    public static function url(string $path = ''): string
    {
        $base = rtrim($_ENV['APP_URL'] ?? '', '/');
        return $base . '/' . ltrim($path, '/');
    }

    /**
     * Get asset URL with cache busting
     */
    public static function asset(string $path): string
    {
        $filePath = __DIR__ . '/../../assets/' . ltrim($path, '/');
        $version = file_exists($filePath) ? filemtime($filePath) : time();
        return self::url('assets/' . ltrim($path, '/')) . '?v=' . $version;
    }

    /**
     * Handle uncaught exceptions and errors
     */
    private function handleException(\Throwable $e): void
    {
        Logger::error('Unhandled exception', [
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        if (self::config('debug')) {
            echo '<h1>Error</h1>';
            echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
        } else {
            http_response_code(500);
            if (file_exists(__DIR__ . '/../../views/errors/500.php')) {
                include __DIR__ . '/../../views/errors/500.php';
            } else {
                echo '<h1>500 — Server Error</h1><p>Something went wrong. Please try again later.</p>';
            }
        }
    }
}
