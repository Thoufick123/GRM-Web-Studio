<?php
/**
 * Mail Service
 * Handles sending emails using PHPMailer
 */

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\Core\Logger;

class MailService
{
    private PHPMailer $mailer;
    private bool $isConfigured = false;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->configure();
    }

    /**
     * Configure PHPMailer using environment variables
     */
    private function configure(): void
    {
        try {
            $host = $_ENV['SMTP_HOST'] ?? '';
            $username = $_ENV['SMTP_USERNAME'] ?? '';
            $password = $_ENV['SMTP_PASSWORD'] ?? '';
            $port = $_ENV['SMTP_PORT'] ?? 587;
            $fromEmail = $_ENV['SMTP_FROM_EMAIL'] ?? $username;
            $fromName = $_ENV['SMTP_FROM_NAME'] ?? 'GRM Web Studio';

            if (empty($host) || empty($username) || empty($password)) {
                Logger::warning('SMTP configuration is missing. Emails will not be sent.');
                return;
            }

            // Server settings
            $this->mailer->isSMTP();
            $this->mailer->Host       = $host;
            $this->mailer->SMTPAuth   = true;
            $this->mailer->Username   = trim($username);
            $this->mailer->Password   = str_replace(' ', '', trim($password));
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port       = (int)$port;

            // Sender info
            $this->mailer->setFrom($fromEmail, $fromName);
            
            $this->isConfigured = true;
        } catch (Exception $e) {
            Logger::error('Mail configuration failed', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Send an email
     */
    public function send(string $toAddress, string $toName, string $subject, string $htmlBody, string $replyTo = ''): bool
    {
        if (!$this->isConfigured) {
            Logger::error('Attempted to send email but MailService is not configured properly.');
            return false;
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearReplyTos();
            
            $this->mailer->addAddress($toAddress, $toName);
            
            if (!empty($replyTo)) {
                $this->mailer->addReplyTo($replyTo);
            }

            // Content
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $htmlBody;
            $this->mailer->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody));

            return $this->mailer->send();
        } catch (Exception $e) {
            Logger::error('Email sending failed', [
                'error' => $this->mailer->ErrorInfo,
                'to' => $toAddress,
                'subject' => $subject
            ]);
            return false;
        }
    }
}
