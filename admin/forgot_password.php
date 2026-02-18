<?php
// forgot_password.php
session_start();
include 'includes/db_connection.php';
include 'mailer2.php'; // Ensure this file defines sendEmail($to, $subject, $body)

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    // Verify email exists in admins table
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        // Generate a random 6-digit code
        $code = rand(100000, 999999);
        $_SESSION['verification_code'] = $code;
        $_SESSION['email'] = $email;
        $_SESSION['code_expires'] = time() + 180; // Code valid for 3 minutes
        $_SESSION['attempt_count'] = 0;
        
        // Optionally, update the admins table with the new reset_code:
        $updateStmt = $conn->prepare("UPDATE admins SET reset_code = ? WHERE email = ?");
        $updateStmt->bind_param("ss", $code, $email);
        $updateStmt->execute();

        // Send the verification code via mailer2.php
        $subject = "Your Password Reset Verification Code";
        $body = "Your password reset code is: $code. It expires in 3 minutes.";

        // Debug: Log the details to help troubleshoot
        error_log("Attempting to send email to $email with code $code.");

        // For testing purposes, you can force a "successful" send:
        // $emailSent = true;
        // Once verified, remove the forced return.
        $emailSent = sendEmail($email, $subject, $body);

        if ($emailSent) {
            // Ensure no output is sent before header() is called.
            header("Location: verify_code.php");
            exit();
        } else {
            // Log detailed error information.
            error_log("sendEmail() failed for email: $email, subject: $subject, body: $body");
            $error = "Failed to send verification code. Please try again later.";
        }
    } else {
        $error = "Email address not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <!-- Bootstrap & FontAwesome -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    body { 
      background: url('background.jpg') no-repeat center center fixed; 
      background-size: cover; 
      font-family: Arial, sans-serif;
    }
    .form-container {
      margin-top: 100px;
      background: rgba(255,255,255,0.95);
      padding: 20px;
      border-radius: 8px;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6 form-container">
      <h3 class="text-center">Forgot Password</h3>
      <?php if ($error) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
      <form method="post" novalidate>
         <div class="form-group">
           <label for="email">Enter your registered email:</label>
           <input type="email" name="email" id="email" class="form-control" required>
         </div>
         <button type="submit" class="btn btn-primary btn-block">Send Verification Code</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
