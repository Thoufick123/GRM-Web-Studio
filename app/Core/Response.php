<?php
/**
 * Response
 * View rendering, JSON responses, and redirects
 */

namespace App\Core;

class Response
{
    /**
     * Render a PHP view file with data
     */
    public static function view(string $view, array $data = [], ?string $layout = null): void
    {
        // Extract data variables into scope
        extract($data);

        // Build the view path
        $viewPath = __DIR__ . '/../../views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("View not found: {$view}");
        }

        if ($layout) {
            // Capture view content for layout
            ob_start();
            include $viewPath;
            $content = ob_get_clean();

            $layoutPath = __DIR__ . '/../../views/layouts/' . $layout . '.php';
            if (!file_exists($layoutPath)) {
                throw new \RuntimeException("Layout not found: {$layout}");
            }
            include $layoutPath;
        } else {
            include $viewPath;
        }
    }

    /**
     * Send JSON response
     */
    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Redirect to URL
     */
    public static function redirect(string $url, ?string $flashMessage = null, string $flashType = 'success'): void
    {
        if ($flashMessage) {
            Session::flash($flashType, $flashMessage);
        }
        header('Location: ' . $url);
        exit;
    }

    /**
     * Redirect back to referrer
     */
    public static function back(?string $flashMessage = null, string $flashType = 'error'): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        self::redirect($referer, $flashMessage, $flashType);
    }

    /**
     * Send 404 response
     */
    public static function notFound(): void
    {
        http_response_code(404);
        self::view('errors.404');
        exit;
    }

    /**
     * Send 403 response
     */
    public static function forbidden(): void
    {
        http_response_code(403);
        echo '<h1>403 — Forbidden</h1>';
        exit;
    }

    /**
     * Send 500 response
     */
    public static function serverError(string $message = ''): void
    {
        http_response_code(500);
        self::view('errors.500');
        exit;
    }
}
