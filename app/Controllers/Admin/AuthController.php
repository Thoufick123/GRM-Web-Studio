<?php
/**
 * Admin Auth Controller
 */

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Validator;
use App\Core\Session;
use App\Core\Logger;
use App\Services\RateLimiterService;

class AuthController extends Controller
{
    private RateLimiterService $rateLimiter;

    public function __construct()
    {
        $this->rateLimiter = new RateLimiterService();
    }

    public function loginForm(Request $request): void
    {
        if (Auth::check()) {
            Response::redirect('/admin');
        }
        $this->render('admin.login', [], 'blank');
    }

    public function login(Request $request): void
    {
        Csrf::guard();

        $ip = $request->ip();

        // IP-based rate limiting (MongoDB-persisted — survives browser restarts)
        if ($this->rateLimiter->isLimited($ip, 'login')) {
            $remaining = $this->rateLimiter->getRemainingSeconds($ip, 'login');
            $minutes = ceil($remaining / 60);
            Response::back("Too many login attempts. Please wait {$minutes} minute(s) before trying again.");
        }

        $input = $request->allInput();
        $validator = Validator::make($input)
            ->required('email')
            ->email('email')
            ->required('password');

        if ($validator->fails()) {
            Session::flashInput(['email' => $input['email'] ?? '']);
            Response::back('Please enter a valid email and password.');
        }

        // Handle 2FA verification step
        if (Auth::isPending2FA()) {
            $this->verify2FA($request, $input, $ip);
            return;
        }

        if (Auth::attempt($input['email'], $input['password'])) {
            $this->rateLimiter->reset($ip, 'login');

            // If admin has 2FA enabled, pause and ask for OTP
            if (Auth::requires2FA()) {
                $this->render('admin.login2fa', [], 'blank');
                return;
            }

            Response::redirect('/admin');
        } else {
            $this->rateLimiter->increment($ip, 'login');
            Session::flashInput(['email' => $input['email'] ?? '']);
            Response::back('Invalid credentials.');
        }
    }

    private function verify2FA(Request $request, array $input, string $ip): void
    {
        $otp = trim($input['totp_code'] ?? '');
        if (Auth::confirm2FA($otp)) {
            $this->rateLimiter->reset($ip, 'login');
            Response::redirect('/admin');
        } else {
            $this->rateLimiter->increment($ip, '2fa');
            Response::back('Invalid or expired verification code. Please try again.');
        }
    }

    public function logout(Request $request): void
    {
        Auth::logout();
        Response::redirect('/admin/login', 'You have been logged out.');
    }
}
