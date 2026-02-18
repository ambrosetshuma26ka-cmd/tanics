<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function sendEmail($to, $subject, $name, $email, $meetingType, $appointmentDate, $appointmentTime, $location = null) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = 'mail.tanics.co.za';
        $mail->SMTPAuth = true;
        $mail->Username = 'no-reply@tanics.co.za'; // Your Gmail
        $mail->Password = 'Mabhonzo@1910'; // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port =587;

        // Sender and recipient
        $mail->setFrom('no-reply@tanics.co.za', 'Tanics Resources');
        $mail->addAddress($to);

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = $subject;

        // Construct the email body
        $body = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; }
                    .container { width: 100%; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; }
                    .header { background: #007bff; color: #fff; padding: 10px; text-align: center; font-size: 20px; }
                    .content { padding: 15px; }
                    .footer { background: #f8f9fa; padding: 10px; text-align: center; font-size: 14px; color: #555; }
                    .social-icons img { width: 30px; margin: 0 5px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>New Appointment Booked</div>
                    <div class='content'>
                        <p><strong>Appointment Details:</strong></p>
                        <p><strong>Name:</strong> $name</p>
                        <p><strong>Email:</strong> $email</p>
                        <p><strong>Meeting Type:</strong> $meetingType</p>
                        <p><strong>Date:</strong> $appointmentDate</p>
                        <p><strong>Time:</strong> $appointmentTime</p>";

        // If it's a Face-to-Face meeting, add location
        if ($meetingType == 'Face-to-Face' && $location) {
            $body .= "<p><strong>Location:</strong> $location</p>";
        }

        $body .= "
                    <p>You can manage the appointment in the admin panel.</p>
                    </div>
                    <div class='footer'>
                        <p>Follow us on:</p>
                        <div class='social-icons'>
                            <a href='#'><img src='https://cdn-icons-png.flaticon.com/512/2111/2111392.png' alt='Facebook'></a>
                            <a href='#'><img src='https://cdn-icons-png.flaticon.com/512/2111/2111738.png' alt='Twitter'></a>
                            <a href='#'><img src='https://cdn-icons-png.flaticon.com/512/2111/2111425.png' alt='LinkedIn'></a>
                        </div>
                    </div>
                </div>
            </body>
            </html>";

        $mail->Body = $body;
        $mail->send();

    } catch (Exception $e) {
        error_log("Email failed: {$mail->ErrorInfo}");
    }
}
?>
