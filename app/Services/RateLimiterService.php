<?php
/**
 * IP-Based Rate Limiter
 * Stores attempts in MongoDB indexed by IP and action type
 */

namespace App\Services;

use App\Models\RateLimit;
use App\Core\Logger;

class RateLimiterService
{
    private RateLimit $model;

    public function __construct()
    {
        $this->model = new RateLimit();
    }

    /**
     * Check if an IP is rate-limited for a given action
     */
    public function isLimited(string $ip, string $action = 'login'): bool
    {
        $maxAttempts = (int)($_ENV['RATE_LIMIT_LOGIN'] ?? 5);
        $lockoutSeconds = 900; // 15 minutes

        $record = $this->model->getRecord($ip, $action);

        if (!$record) {
            return false;
        }

        // Active lockout?
        if (!empty($record['locked_until'])) {
            $lockedUntil = $record['locked_until'] instanceof \MongoDB\BSON\UTCDateTime
                ? $record['locked_until']->toDateTime()->getTimestamp()
                : (int)$record['locked_until'];

            if (time() < $lockedUntil) {
                return true;
            }

            // Lockout expired — reset
            $this->model->reset($ip, $action);
            return false;
        }

        // Too many attempts in window?
        if (($record['count'] ?? 0) >= $maxAttempts) {
            // Apply lockout
            $this->model->applyLockout($ip, $action, $lockoutSeconds);
            Logger::warning('IP rate limit reached', ['ip' => $ip, 'action' => $action]);
            return true;
        }

        return false;
    }

    /**
     * Record a failed attempt for an IP
     */
    public function increment(string $ip, string $action = 'login'): void
    {
        $this->model->increment($ip, $action);
        Logger::info('Rate limit increment', ['ip' => $ip, 'action' => $action]);
    }

    /**
     * Clear rate limit record on success
     */
    public function reset(string $ip, string $action = 'login'): void
    {
        $this->model->reset($ip, $action);
    }

    /**
     * Get remaining lockout seconds
     */
    public function getRemainingSeconds(string $ip, string $action = 'login'): int
    {
        $record = $this->model->getRecord($ip, $action);
        if (!$record || empty($record['locked_until'])) {
            return 0;
        }

        $lockedUntil = $record['locked_until'] instanceof \MongoDB\BSON\UTCDateTime
            ? $record['locked_until']->toDateTime()->getTimestamp()
            : (int)$record['locked_until'];

        return max(0, $lockedUntil - time());
    }
}
