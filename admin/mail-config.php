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
        
        // HTML Email Body
        $htmlContent = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; color: #333; }
                .email-body { padding: 20px; background-color: #f4f4f4; border-radius: 5px; }
                .footer { background-color: #000; color: #fff; padding: 10px 0; text-align: center; font-size: 14px; }
                .footer a { color: #fff; text-decoration: none; margin: 0 10px; }
            </style>
        </head>
        <body>
            <div class='email-body'>
                <h2>Appointment Confirmation</h2>
                <p>Hello,</p>
                <p>Your appointment is confirmed. Below are the details:</p>
                <table>
                    <tr><td><strong>Appointment Date:</strong></td><td>{$message['date']}</td></tr>
                    <tr><td><strong>Time:</strong></td><td>{$message['time']}</td></tr>
                    <tr><td><strong>Meeting Type:</strong></td><td>{$message['type']}</td></tr>
                    <tr><td><strong>Location:</strong></td><td>{$message['location']}</td></tr>
                </table>
                <p>To attend the meeting, please click the link below:</p>
                <p><a href='{$message['zoom_link']}'>Join Zoom Meeting</a></p>
            </div>
            <div class='footer'>
                <p>Follow us:</p>
                <a href='https://facebook.com'>Facebook</a> | 
                <a href='https://twitter.com'>Twitter</a> | 
                <a href='https://linkedin.com'>LinkedIn</a>
            </div>
        </body>
        </html>
        ";

        $mail->Body = $htmlContent;

        $mail->send();
    } catch (Exception $e) {
        error_log("Email failed: {$mail->ErrorInfo}");
    }
}
?>
