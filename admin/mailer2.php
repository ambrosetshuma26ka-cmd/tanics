<?php
// mailer2.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer autoload files (adjust the paths if necessary)
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/**
 * Send an HTML email using PHPMailer.
 *
 * @param string $to Recipient email address.
 * @param string $subject The email subject.
 * @param string $message The main message content (in this case, the reset code).
 * @return bool Returns true if the email was sent successfully, false otherwise.
 */
function sendEmail($to, $subject, $message) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'mail.tanics.co.za';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'no-reply@tanics.co.za'; // Your Gmail address
        $mail->Password   = 'Mabhonzo@1910';           // Your app-specific password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('no-reply@tanics.co.za', 'Tanics Admin');
        $mail->addAddress($to);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "
            <html>
              <body style='font-family: Arial, sans-serif; color: #333;'>
                <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f9f9f9;'>
                  <h2 style='text-align: center; color: #3498db;'>Password Reset Request</h2>
                  <p style='font-size: 16px;'>You have requested to reset your password. Please use the following reset code to proceed:</p>
                  <h3 style='text-align: center; font-size: 30px; color: #e74c3c;'>$message</h3>
                  <p style='font-size: 16px;'>If you did not request a password reset, please ignore this email.</p>
                  <p style='text-align: center; color: #7f8c8d;'>&copy; 2025 Tanics</p>
                </div>
              </body>
            </html>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>
