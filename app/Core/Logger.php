<?php
/**
 * Logger
 * Structured file-based logging
 */

namespace App\Core;

class Logger
{
    private const LOG_FILE = __DIR__ . '/../../storage/logs/app.log';

    /**
     * Log an info message
     */
    public static function info(string $message, array $context = []): void
    {
        self::log('INFO', $message, $context);
    }

    /**
     * Log a warning message
     */
    public static function warning(string $message, array $context = []): void
    {
        self::log('WARNING', $message, $context);
    }

    /**
     * Log an error message
     */
    public static function error(string $message, array $context = []): void
    {
        self::log('ERROR', $message, $context);
    }

    /**
     * Write a log entry
     */
    private static function log(string $level, string $message, array $context = []): void
    {
        // Check minimum log level
        $configLevel = strtoupper($_ENV['LOG_LEVEL'] ?? 'ERROR');
        $levels = ['INFO' => 0, 'WARNING' => 1, 'ERROR' => 2];

        if (($levels[$level] ?? 0) < ($levels[$configLevel] ?? 0)) {
            return;
        }

        // Ensure log directory exists
        $logDir = dirname(self::LOG_FILE);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        // Build log entry
        $timestamp = date('Y-m-d H:i:s');
        $contextStr = !empty($context) ? ' ' . json_encode($context, JSON_UNESCAPED_SLASHES) : '';
        $entry = "[{$timestamp}] [{$level}] {$message}{$contextStr}" . PHP_EOL;

        // Never log sensitive data
        $entry = self::sanitize($entry);

        // Append to log file
        file_put_contents(self::LOG_FILE, $entry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Remove sensitive data from log entries
     */
    private static function sanitize(string $entry): string
    {
        // Mask potential secrets
        $patterns = [
            '/password["\']?\s*[:=]\s*["\']?[^"\'}\s]+/i' => 'password=***REDACTED***',
            '/api_secret["\']?\s*[:=]\s*["\']?[^"\'}\s]+/i' => 'api_secret=***REDACTED***',
            '/mongodb\+srv:\/\/[^\s"]+/i' => 'mongodb+srv://***REDACTED***',
        ];

        foreach ($patterns as $pattern => $replacement) {
            $entry = preg_replace($pattern, $replacement, $entry);
        }

        return $entry;
    }
}
