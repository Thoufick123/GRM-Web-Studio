<?php
/**
 * CSRF Protection
 * Token generation and validation for forms
 */

namespace App\Core;

class Csrf
{
    private const TOKEN_KEY = '_csrf_token';

    /**
     * Generate or retrieve CSRF token
     */
    public static function token(): string
    {
        if (!Session::has(self::TOKEN_KEY)) {
            $token = bin2hex(random_bytes(32));
            Session::set(self::TOKEN_KEY, $token);
        }
        return Session::get(self::TOKEN_KEY);
    }

    /**
     * Generate hidden input field for forms
     */
    public static function field(): string
    {
        $token = self::token();
        return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Generate meta tag for AJAX requests
     */
    public static function meta(): string
    {
        $token = self::token();
        return '<meta name="csrf-token" content="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }

    /**
     * Validate CSRF token from request
     */
    public static function validate(?string $token = null): bool
    {
        $token = $token ?? $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $sessionToken = Session::get(self::TOKEN_KEY, '');

        if (empty($token) || empty($sessionToken)) {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

    /**
     * Validate and throw if invalid — also rotates the token on success
     */
    public static function guard(): void
    {
        if (!self::validate()) {
            Logger::warning('CSRF validation failed', [
                'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                'uri' => $_SERVER['REQUEST_URI'] ?? 'unknown',
            ]);

            if (self::isAjax()) {
                Response::json(['error' => 'Invalid security token. Please refresh and try again.'], 403);
            } else {
                Response::back('Invalid security token. Please refresh and try again.');
            }
        }

        // Rotate token after non-AJAX POSTs; keep session token stable for concurrent/inline AJAX actions
        if (!self::isAjax()) {
            self::regenerate();
        }
    }

    /**
     * Regenerate CSRF token
     */
    public static function regenerate(): string
    {
        $token = bin2hex(random_bytes(32));
        Session::set(self::TOKEN_KEY, $token);
        return $token;
    }

    /**
     * Check if request is AJAX
     */
    private static function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }
}
