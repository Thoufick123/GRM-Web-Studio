<?php
/**
 * Contact Service
 * Form processing and rate limiting
 */

namespace App\Services;

use App\Models\Inquiry;
use App\Core\Session;
use App\Core\Logger;

class ContactService
{
    private Inquiry $inquiryModel;
    private const RATE_LIMIT_KEY = 'contact_attempts';

    public function __construct()
    {
        $this->inquiryModel = new Inquiry();
    }

    /**
     * Process a contact form submission
     */
    public function submit(array $data, string $ip): array
    {
        if ($this->isRateLimited($ip)) {
            Logger::warning('Contact form rate limit exceeded', ['ip' => $ip]);
            return [
                'success' => false,
                'message' => 'Too many attempts. Please try again later.'
            ];
        }

        try {
            $inquiryData = [
                'name' => $data['name'] ?? '',
                'email' => $data['email'] ?? '',
                'phone' => $data['phone'] ?? '',
                'company' => $data['company'] ?? '',
                'service' => $data['service'] ?? '',
                'budget' => $data['budget'] ?? '',
                'message' => $data['message'] ?? '',
                'ip' => $ip,
                'status' => 'new'
            ];

            $this->inquiryModel->insert($inquiryData);
            $this->incrementRateLimit($ip);

            // Send Emails
            $mailService = new MailService();
            
            // 1. Notify Admin
            $adminEmail = $_ENV['ADMIN_EMAIL'] ?? '';
            if (!empty($adminEmail)) {
                $adminSubject = "New Inquiry from {$inquiryData['name']} ({$inquiryData['service']})";
                $adminBody = "<h3>New Contact Form Submission</h3>
                              <p><strong>Name:</strong> {$inquiryData['name']}</p>
                              <p><strong>Email:</strong> {$inquiryData['email']}</p>
                              <p><strong>Phone:</strong> {$inquiryData['phone']}</p>
                              <p><strong>Company:</strong> {$inquiryData['company']}</p>
                              <p><strong>Service:</strong> {$inquiryData['service']}</p>
                              <p><strong>Budget:</strong> {$inquiryData['budget']}</p>
                              <p><strong>Message:</strong><br/>" . nl2br(htmlspecialchars($inquiryData['message'])) . "</p>";
                $mailService->send($adminEmail, 'Admin', $adminSubject, $adminBody, $inquiryData['email']);
            }

            // 2. Auto-responder to Client
            if (!empty($inquiryData['email'])) {
                $clientSubject = "We received your inquiry - GRM Web Studio";
                $clientBody = "<h3>Hello {$inquiryData['name']},</h3>
                               <p>Thank you for reaching out to us regarding your interest in <strong>{$inquiryData['service']}</strong>.</p>
                               <p>We have received your message and our team is currently reviewing it. We will get back to you within 24-48 business hours with more information.</p>
                               <p>Here is a copy of your message:</p>
                               <blockquote style='border-left: 4px solid #eee; padding-left: 10px; color: #555;'>
                               " . nl2br(htmlspecialchars($inquiryData['message'])) . "
                               </blockquote>
                               <br/>
                               <p>Best regards,<br/><strong>GRM Web Studio Team</strong></p>";
                $mailService->send($inquiryData['email'], $inquiryData['name'], $clientSubject, $clientBody);
            }

            return [
                'success' => true,
                'message' => 'Thanks for choosing us! We have received your message and will get back to you shortly.'
            ];
        } catch (\Exception $e) {
            Logger::error('Contact form submission failed', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'An error occurred while sending your message. Please try again later.'
            ];
        }
    }

    /**
     * Check if the user/IP is rate limited
     */
    private function isRateLimited(string $ip): bool
    {
        // Simple session-based rate limiting
        $attempts = Session::get(self::RATE_LIMIT_KEY, 0);
        $maxAttempts = (int)($_ENV['RATE_LIMIT_CONTACT'] ?? 3);
        
        return $attempts >= $maxAttempts;
    }

    /**
     * Increment the rate limit counter
     */
    private function incrementRateLimit(string $ip): void
    {
        $attempts = Session::get(self::RATE_LIMIT_KEY, 0);
        Session::set(self::RATE_LIMIT_KEY, $attempts + 1);
    }
}
