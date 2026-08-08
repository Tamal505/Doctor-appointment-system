<?php
/**
 * Mailer helper — wraps PHPMailer to send the password reset OTP email.
 * Requires config/mail.php to already be included.
 */
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

/**
 * Sends a 6-digit OTP code by email.
 * Returns true on success, or a string with the error message on failure.
 */
function send_otp_email($toEmail, $toName, $otp) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = 'Your MediCare password reset code';
        $mail->Body    = '
            <div style="font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto;">
                <h2 style="color:#0A4A45;">Reset your password</h2>
                <p>Hi ' . htmlspecialchars($toName) . ',</p>
                <p>Use the verification code below to reset your MediCare password. This code expires in 10 minutes.</p>
                <div style="margin: 28px 0; text-align:center;">
                    <span style="display:inline-block;background:#E3F0EB;color:#0A4A45;font-size:32px;font-weight:bold;letter-spacing:8px;padding:16px 28px;border-radius:12px;font-family: monospace;">' . $otp . '</span>
                </div>
                <p>Enter this code on the password reset page to continue. Never share this code with anyone — MediCare staff will never ask you for it.</p>
                <p>If you didn\'t request this, you can safely ignore this email.</p>
            </div>
        ';
        $mail->AltBody = "Your MediCare password reset code is: $otp (expires in 10 minutes)";

        $mail->send();
        return true;
    } catch (PHPMailerException $e) {
        return $mail->ErrorInfo ?: $e->getMessage();
    }
}
