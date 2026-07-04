<?php
/**
 * Nova Wood - Mail Service
 *
 * Sends transactional emails via SMTP using PHPMailer.
 * All settings are read from the .env file.
 */

declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as MailerException;
use App\Core\Config;

class MailService
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true); // true = throw exceptions

        $this->mailer->isSMTP();
        $this->mailer->Host       = (string) Config::get('MAIL_HOST', 'smtp.gmail.com');
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = (string) Config::get('MAIL_USERNAME', '');
        $this->mailer->Password   = (string) Config::get('MAIL_PASSWORD', '');
        $this->mailer->SMTPSecure = Config::get('MAIL_ENCRYPTION', 'tls') === 'ssl'
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = (int) Config::get('MAIL_PORT', 587);
        $this->mailer->CharSet    = 'UTF-8';

        $this->mailer->setFrom(
            (string) Config::get('MAIL_FROM_ADDRESS', 'noreply@novawood.com'),
            (string) Config::get('MAIL_FROM_NAME', 'Nova Wood')
        );
    }

    /**
     * Render a PHP view file as a string.
     */
    private function renderTemplate(string $templatePath, array $data = []): string
    {
        $fullPath = APP_PATH . '/Views/' . ltrim($templatePath, '/');
        if (!file_exists($fullPath)) {
            return '';
        }
        ob_start();
        extract($data);
        require $fullPath;
        return ob_get_clean();
    }

    /**
     * Send a password reset email.
     */
    public function sendPasswordResetEmail(string $toEmail, string $toName, string $token): bool
    {
        $resetUrl = rtrim((string) Config::get('APP_URL', 'http://localhost'), '/') . '/reset-password/' . $token;
        $appName  = (string) Config::get('APP_NAME', 'Nova Wood');

        $subject = "Reset Your {$appName} Password";

        $html = $this->buildPasswordResetTemplate($toName, $resetUrl, $appName);
        $plain = "Hi {$toName},\n\nWe received a request to reset your password.\n"
               . "Click the link below (valid for 1 hour):\n\n{$resetUrl}\n\n"
               . "If you did not request a password reset, please ignore this email.\n\n"
               . "— The {$appName} Team";

        return $this->send($toEmail, $toName, $subject, $html, $plain);
    }

    /**
     * Send order confirmation email to customer.
     */
    public function sendOrderConfirmationEmail(array $order, array $items): bool
    {
        $toEmail = $order['guest_email'] ?? '';
        
        // If not a guest order, fetch email from DB or user object
        if (empty($toEmail) && !empty($order['user_id'])) {
            $db = \App\Core\Database::getInstance();
            $user = $db->fetchOne("SELECT email, first_name, last_name FROM `users` WHERE id = ? LIMIT 1", [(int)$order['user_id']]);
            if ($user) {
                $toEmail = $user['email'];
                $order['customer_name'] = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
            }
        }

        if (empty($toEmail)) {
            error_log('[MailService] Failed to send order confirmation: no recipient email found.');
            return false;
        }

        $toName = $order['guest_name'] ?? $order['customer_name'] ?? 'Valued Customer';
        $appName = (string) Config::get('APP_NAME', 'Nova Wood');
        $subject = "Order Confirmation: #{$order['order_number']} - {$appName}";

        $html = $this->renderTemplate('emails/order-confirmation.php', [
            'order' => $order,
            'items' => $items
        ]);

        $plain = "Thank you for your order!\n\nOrder Number: {$order['order_number']}\nTotal: EGP " . number_format((float)$order['grand_total'], 2) . "\n\nWe are processing your order and will contact you soon.\n\n— The {$appName} Team";

        return $this->send($toEmail, $toName, $subject, $html, $plain);
    }

    /**
     * Send an email verification email.
     */
    public function sendVerificationEmail(string $toEmail, string $toName, string $token): bool
    {
        $verifyUrl = rtrim((string) Config::get('APP_URL', 'http://localhost'), '/') . '/verify-email/' . $token;
        $appName   = (string) Config::get('APP_NAME', 'Nova Wood');

        $subject = "Verify Your {$appName} Email Address";

        $html = $this->buildVerificationTemplate($toName, $verifyUrl, $appName);
        $plain = "Hi {$toName},\n\nPlease verify your email address by visiting:\n\n{$verifyUrl}\n\n"
               . "— The {$appName} Team";

        return $this->send($toEmail, $toName, $subject, $html, $plain);
    }

    // -------------------------------------------------------
    // Private: Core send method
    // -------------------------------------------------------

    private function send(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $plainBody
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail, $toName);

            $this->mailer->Subject = $subject;
            $this->mailer->isHTML(true);
            $this->mailer->Body    = $htmlBody;
            $this->mailer->AltBody = $plainBody;

            $this->mailer->send();
            return true;
        } catch (MailerException $e) {
            error_log('[MailService] SMTP failed for ' . $toEmail . ': ' . $e->getMessage() . ' — falling back to file log.');
            return $this->saveToFile($toEmail, $toName, $subject, $plainBody);
        }
    }

    /**
     * Fallback: save email to a local file when SMTP is not configured.
     * Useful during local development on XAMPP.
     * Emails are stored in: storage/logs/emails/
     */
    private function saveToFile(
        string $toEmail,
        string $toName,
        string $subject,
        string $plainBody
    ): bool {
        try {
            $dir = defined('BASE_PATH') ? BASE_PATH . '/storage/logs/emails' : dirname(__DIR__, 2) . '/storage/logs/emails';
            if (!is_dir($dir)) {
                mkdir($dir, 0775, true);
            }

            $filename = $dir . '/' . date('Y-m-d_H-i-s') . '_' . preg_replace('/[^a-z0-9]/i', '_', $toEmail) . '.txt';
            $content  = implode("\n", [
                '============================================================',
                'Nova Wood — Email Log (SMTP not configured)',
                '============================================================',
                'Date    : ' . date('Y-m-d H:i:s'),
                'To      : ' . $toName . ' <' . $toEmail . '>',
                'Subject : ' . $subject,
                '------------------------------------------------------------',
                $plainBody,
                '============================================================',
            ]);

            file_put_contents($filename, $content);
            error_log('[MailService] Email saved to file: ' . $filename);
            return true;
        } catch (\Throwable $e) {
            error_log('[MailService] Could not save email to file: ' . $e->getMessage());
            return false;
        }
    }

    // -------------------------------------------------------
    // Private: Email Templates
    // -------------------------------------------------------

    private function buildPasswordResetTemplate(string $name, string $url, string $appName): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Your Password</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:'Segoe UI',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:40px 0;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
        <!-- Header -->
        <tr>
          <td style="background:linear-gradient(135deg,#2d5a27 0%,#4a8a3f 100%);padding:36px 40px;text-align:center;">
            <h1 style="margin:0;color:#ffffff;font-size:28px;font-weight:700;letter-spacing:-0.5px;">{$appName}</h1>
            <p style="margin:4px 0 0;color:rgba(255,255,255,0.8);font-size:14px;">Premium Woodwork & Furniture</p>
          </td>
        </tr>
        <!-- Body -->
        <tr>
          <td style="padding:48px 40px 32px;">
            <h2 style="margin:0 0 16px;color:#1a1a1a;font-size:22px;font-weight:600;">Reset Your Password</h2>
            <p style="margin:0 0 12px;color:#555;font-size:15px;line-height:1.6;">Hi <strong>{$name}</strong>,</p>
            <p style="margin:0 0 28px;color:#555;font-size:15px;line-height:1.6;">
              We received a request to reset your password. Click the button below to create a new password.
              This link is valid for <strong>1 hour</strong>.
            </p>
            <!-- CTA Button -->
            <table cellpadding="0" cellspacing="0" style="margin:0 auto 32px;">
              <tr>
                <td style="background:linear-gradient(135deg,#2d5a27,#4a8a3f);border-radius:8px;text-align:center;">
                  <a href="{$url}" style="display:inline-block;padding:14px 36px;color:#ffffff;font-size:16px;font-weight:600;text-decoration:none;letter-spacing:0.3px;">
                    Reset Password
                  </a>
                </td>
              </tr>
            </table>
            <p style="margin:0 0 8px;color:#888;font-size:13px;">Or copy and paste this URL into your browser:</p>
            <p style="margin:0 0 32px;word-break:break-all;">
              <a href="{$url}" style="color:#2d5a27;font-size:13px;">{$url}</a>
            </p>
            <p style="margin:0;color:#888;font-size:13px;line-height:1.6;padding:16px;background:#f9f9f9;border-radius:8px;border-left:3px solid #2d5a27;">
              <strong>Didn't request this?</strong> You can safely ignore this email. Your password will remain unchanged.
            </p>
          </td>
        </tr>
        <!-- Footer -->
        <tr>
          <td style="padding:24px 40px;background:#f9f9f9;border-top:1px solid #eee;text-align:center;">
            <p style="margin:0;color:#aaa;font-size:12px;">
              &copy; {$appName} &bull; All rights reserved
            </p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
HTML;
    }

    private function buildVerificationTemplate(string $name, string $url, string $appName): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Verify Your Email</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:'Segoe UI',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;padding:40px 0;">
    <tr><td align="center">
      <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">
        <tr>
          <td style="background:linear-gradient(135deg,#2d5a27 0%,#4a8a3f 100%);padding:36px 40px;text-align:center;">
            <h1 style="margin:0;color:#ffffff;font-size:28px;font-weight:700;">{$appName}</h1>
          </td>
        </tr>
        <tr>
          <td style="padding:48px 40px 32px;">
            <h2 style="margin:0 0 16px;color:#1a1a1a;font-size:22px;">Verify Your Email Address</h2>
            <p style="margin:0 0 28px;color:#555;font-size:15px;line-height:1.6;">
              Hi <strong>{$name}</strong>, thank you for creating an account. Please verify your email address.
            </p>
            <table cellpadding="0" cellspacing="0" style="margin:0 auto 32px;">
              <tr>
                <td style="background:linear-gradient(135deg,#2d5a27,#4a8a3f);border-radius:8px;">
                  <a href="{$url}" style="display:inline-block;padding:14px 36px;color:#ffffff;font-size:16px;font-weight:600;text-decoration:none;">
                    Verify Email
                  </a>
                </td>
              </tr>
            </table>
            <p style="margin:0;color:#888;font-size:13px;">
              Or visit: <a href="{$url}" style="color:#2d5a27;">{$url}</a>
            </p>
          </td>
        </tr>
        <tr>
          <td style="padding:24px 40px;background:#f9f9f9;border-top:1px solid #eee;text-align:center;">
            <p style="margin:0;color:#aaa;font-size:12px;">&copy; {$appName} &bull; All rights reserved</p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
</body>
</html>
HTML;
    }
}
