<?php
// mail-config.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer autoload file
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendEmail($to, $subject, $message, $attachment = null) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'mail.tanics.co.za';
        $mail->SMTPAuth = true;
        $mail->Username = 'no-reply@tanics.co.za'; // Your Gmail address
        $mail->Password = 'Mabhonzo@1910'; // App-specific password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Recipients
        $mail->setFrom('no-reply@tanics.co.za', 'Tanics Resources');
        $mail->addAddress($to); // Recipient's email

        // Attach file if provided
        if ($attachment !== null && file_exists($attachment)) {
            $mail->addAttachment($attachment); // Attach file
        }

        // Email content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $message;

        $mail->send();
    } catch (Exception $e) {
        error_log("Email failed: {$mail->ErrorInfo}");
    }
}
?>
