<?php
/**
 * TOTP Service — RFC 6238 Time-Based One-Time Passwords
 * Pure PHP implementation. No external library needed.
 */

namespace App\Services;

class TotpService
{
    private const DIGITS    = 6;
    private const PERIOD    = 30; // seconds per OTP window
    private const ALGORITHM = 'sha1';

    /**
     * Generate a random Base32 secret key (160-bit)
     */
    public static function generateSecret(): string
    {
        $bytes = random_bytes(20);
        return self::base32Encode($bytes);
    }

    /**
     * Verify a TOTP code against a secret (±1 window tolerance)
     */
    public static function verify(string $secret, string $code, int $tolerance = 1): bool
    {
        $code = trim($code);
        if (strlen($code) !== self::DIGITS || !ctype_digit($code)) {
            return false;
        }

        $timestamp = (int)floor(time() / self::PERIOD);

        for ($i = -$tolerance; $i <= $tolerance; $i++) {
            $expected = self::generateOtp($secret, $timestamp + $i);
            if (hash_equals($expected, $code)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Get the current TOTP code (for testing)
     */
    public static function currentCode(string $secret): string
    {
        return self::generateOtp($secret, (int)floor(time() / self::PERIOD));
    }

    /**
     * Generate OTP for a counter value
     */
    private static function generateOtp(string $secret, int $counter): string
    {
        $key = self::base32Decode($secret);
        $time = pack('N*', 0) . pack('N*', $counter);
        $hash = hash_hmac(self::ALGORITHM, $time, $key, true);
        $offset = ord($hash[strlen($hash) - 1]) & 0x0F;
        $code = (
            ((ord($hash[$offset])     & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8)  |
            ((ord($hash[$offset + 3]) & 0xFF))
        ) % (10 ** self::DIGITS);

        return str_pad((string)$code, self::DIGITS, '0', STR_PAD_LEFT);
    }

    /**
     * Build an otpauth:// URI for QR code generation
     */
    public static function getQrUri(string $secret, string $email, string $issuer = 'GRM Admin'): string
    {
        $issuer  = rawurlencode($issuer);
        $account = rawurlencode($email);
        return "otpauth://totp/{$issuer}:{$account}"
             . "?secret={$secret}&issuer={$issuer}&algorithm=" . strtoupper(self::ALGORITHM)
             . "&digits=" . self::DIGITS . "&period=" . self::PERIOD;
    }

    /**
     * Base32 encode (RFC 4648)
     */
    public static function base32Encode(string $bytes): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $output = '';
        $buffer = 0;
        $bufLen = 0;

        foreach (str_split($bytes) as $byte) {
            $buffer = ($buffer << 8) | ord($byte);
            $bufLen += 8;
            while ($bufLen >= 5) {
                $bufLen -= 5;
                $output .= $chars[($buffer >> $bufLen) & 0x1F];
            }
        }
        if ($bufLen > 0) {
            $output .= $chars[($buffer << (5 - $bufLen)) & 0x1F];
        }
        return $output;
    }

    /**
     * Base32 decode
     */
    public static function base32Decode(string $encoded): string
    {
        $chars  = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $encoded = strtoupper(trim($encoded));
        $output  = '';
        $buffer  = 0;
        $bufLen  = 0;

        foreach (str_split($encoded) as $char) {
            $pos = strpos($chars, $char);
            if ($pos === false) continue;
            $buffer = ($buffer << 5) | $pos;
            $bufLen += 5;
            if ($bufLen >= 8) {
                $bufLen -= 8;
                $output .= chr(($buffer >> $bufLen) & 0xFF);
            }
        }
        return $output;
    }
}
