<?php
/**
 * Application Configuration
 * Central config loader that reads from .env
 */

return [
    'env' => $_ENV['APP_ENV'] ?? 'production',
    'url' => rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/'),
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN),
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'UTC',

    'session' => [
        'name' => $_ENV['SESSION_NAME'] ?? 'portfolio_session',
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 3600),
    ],

    'rate_limit' => [
        'contact' => (int)($_ENV['RATE_LIMIT_CONTACT'] ?? 3),
        'login' => (int)($_ENV['RATE_LIMIT_LOGIN'] ?? 5),
        'window' => (int)($_ENV['RATE_LIMIT_WINDOW'] ?? 3600),
    ],

    'log_level' => $_ENV['LOG_LEVEL'] ?? 'error',
];
