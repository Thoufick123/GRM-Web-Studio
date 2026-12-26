<?php
/**
 * Authentication Guard
 * Admin session management and access control
 */

namespace App\Core;

use App\Models\Admin;

class Auth
{
    private const AUTH_KEY     = '_admin_auth';
    private const PENDING_2FA  = '_admin_pending_2fa';

    /**
     * Attempt login with email and password
     * Returns true if fully authenticated, or starts 2FA pending state
     */
    public static function attempt(string $email, string $password): bool
    {
        $adminModel = new Admin();
        $admin = $adminModel->findByEmail($email);

        if (!$admin) {
            Logger::info('Login attempt failed: unknown email', ['email' => $email]);
            return false;
        }

        if (!password_verify($password, $admin['password'])) {
            Logger::info('Login attempt failed: wrong password', ['email' => $email]);
            return false;
        }

        if (($admin['status'] ?? 'active') !== 'active') {
            Logger::warning('Login attempt by inactive admin', ['email' => $email]);
            return false;
        }

        // Regenerate session to prevent fixation
        Session::regenerate();

        // If 2FA is enabled, store a pending state — don't grant full auth yet
        if (!empty($admin['two_fa_secret']) && !empty($admin['two_fa_enabled'])) {
            Session::set(self::PENDING_2FA, [
                'id'    => (string)$admin['_id'],
                'email' => $admin['email'],
                'name'  => $admin['name'] ?? '',
                'role'  => $admin['role'] ?? 'admin',
            ]);
            return true; // Credentials valid — caller checks requires2FA()
        }

        // No 2FA — grant full session
        self::grantSession($admin);
        $adminModel->updateLastLogin((string)$admin['_id']);
        Logger::info('Admin logged in', ['email' => $email]);
        return true;
    }

    /**
     * Check if admin credentials passed but 2FA is still required
     */
    public static function requires2FA(): bool
    {
        return Session::has(self::PENDING_2FA) && !Session::has(self::AUTH_KEY);
    }

    /**
     * Check if we're in a pending-2FA state
     */
    public static function isPending2FA(): bool
    {
        return Session::has(self::PENDING_2FA);
    }

    /**
     * Confirm 2FA code and finalize login
     */
    public static function confirm2FA(string $code): bool
    {
        $pending = Session::get(self::PENDING_2FA);
        if (!$pending) return false;

        $adminModel = new Admin();
        $admin = $adminModel->findByEmail($pending['email']);
        if (!$admin) return false;

        $totp = new \App\Services\TotpService();
        if (!\App\Services\TotpService::verify($admin['two_fa_secret'], $code)) {
            return false;
        }

        Session::remove(self::PENDING_2FA);
        self::grantSession($admin);
        $adminModel->updateLastLogin((string)$admin['_id']);
        Logger::info('Admin 2FA verified', ['email' => $admin['email']]);
        return true;
    }

    /**
     * Grant a full authenticated session
     */
    private static function grantSession(array $admin): void
    {
        Session::set(self::AUTH_KEY, [
            'id'           => (string)$admin['_id'],
            'name'         => $admin['name'] ?? '',
            'email'        => $admin['email'],
            'role'         => $admin['role'] ?? 'admin',
            'logged_in_at' => time(),
        ]);
        Session::set('_last_activity', time());
    }

    /**
     * Check if user is authenticated
     */
    public static function check(): bool
    {
        return Session::has(self::AUTH_KEY);
    }

    /**
     * Get current authenticated admin data
     */
    public static function user(): ?array
    {
        return Session::get(self::AUTH_KEY);
    }

    /**
     * Get authenticated admin ID
     */
    public static function id(): ?string
    {
        $user = self::user();
        return $user['id'] ?? null;
    }

    /**
     * Get authenticated admin name
     */
    public static function name(): string
    {
        $user = self::user();
        return $user['name'] ?? 'Admin';
    }

    /**
     * Guard an admin route — redirect to login if not authenticated or session expired
     */
    public static function guard(): void
    {
        if (!self::check()) {
            Session::flash('error', 'Please log in to access the admin panel.');
            Response::redirect('/admin/login');
        }

        // Idle timeout: 2 hours of inactivity
        $idleTimeout = (int)($_ENV['SESSION_IDLE_TIMEOUT'] ?? 7200);
        $lastActivity = Session::get('_last_activity', 0);

        if ($lastActivity > 0 && (time() - $lastActivity) > $idleTimeout) {
            $user = self::user();
            Logger::info('Admin session expired due to inactivity', ['email' => $user['email'] ?? 'unknown']);
            Session::destroy();
            Session::start();
            Session::flash('error', 'Your session has expired due to inactivity. Please log in again.');
            Response::redirect('/admin/login');
        }

        // Refresh the activity timestamp on every valid request
        Session::set('_last_activity', time());
    }

    /**
     * Logout and destroy session
     */
    public static function logout(): void
    {
        $user = self::user();
        if ($user) {
            Logger::info('Admin logged out', ['email' => $user['email'] ?? 'unknown']);
        }
        Session::destroy();
    }

    /**
     * Check if user has specific role
     */
    public static function hasRole(string $role): bool
    {
        $user = self::user();
        return ($user['role'] ?? '') === $role;
    }
}
