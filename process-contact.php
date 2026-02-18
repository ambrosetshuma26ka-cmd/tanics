<?php
// process-contact.php

// Include the mail configuration
include 'mail-config.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user input
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }

    // Prepare the email content
    $subject = "New Contact Form Submission from $name";
    $body = "
        <html>
        <head>
            <title>Contact Form Submission</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .email-content { max-width: 600px; margin: 0 auto; }
                .email-header { text-align: center; font-size: 1.5em; margin-bottom: 20px; }
                .email-body { font-size: 1.1em; line-height: 1.6; }
                .email-footer { margin-top: 30px; font-size: 0.9em; color: #555; }
            </style>
        </head>
        <body>
            <div class='email-content'>
                <div class='email-header'>
                    <h2>Contact Form Submission</h2>
                </div>
                <div class='email-body'>
                    <p><strong>Name:</strong> $name</p>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Message:</strong></p>
                    <p>$message</p>
                </div>
                <div class='email-footer'>
                    <p>This email was sent from your website contact form.</p>
                    <p>Regards,</p>
                    <p>TANICS Team</p>
                </div>
            </div>
        </body>
        </html>
    ";

    // Send the email (ensure your sendEmail function is working)
    sendEmail('info@tanics.co.za', $subject, $body); // Replace with your email

    // Redirect back to contact.php with a success flag
    header("Location: contact.php?success=1");
    exit;
}
?>
