<?php
// verify_code.php
session_start();
include 'includes/db_connection.php';
include 'mailer2.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the Resend Code button was clicked
    if (isset($_POST['resend'])) {
        $code = rand(100000, 999999);
        $_SESSION['verification_code'] = $code;
        $_SESSION['code_expires'] = time() + 180; // Reset expiry to 3 minutes from now
        $_SESSION['attempt_count'] = 0;
        $email = $_SESSION['email'];
        
        // Optionally, update the reset_code in the admins table.
        $updateStmt = $conn->prepare("UPDATE admins SET reset_code = ? WHERE email = ?");
        $updateStmt->bind_param("ss", $code, $email);
        $updateStmt->execute();
        
        $subject = "Your New Verification Code";
        $body = "Your new verification code is: $code. It expires in 3 minutes.";
        if (sendEmail($email, $subject, $body)) {
            $error = "A new verification code has been sent to your email.";
        } else {
            $error = "Failed to send a new verification code. Please try again later.";
        }
    } else {
        // User submitted a verification code
        $enteredCode = trim($_POST['code']);
        if (time() > $_SESSION['code_expires']) {
            $error = "The verification code has expired. Please click Resend Code.";
        } else {
            if ($enteredCode == $_SESSION['verification_code']) {
                // Code is correct; proceed to change password
                header("Location: change_password.php");
                exit();
            } else {
                $_SESSION['attempt_count']++;
                if ($_SESSION['attempt_count'] >= 3) {
                    $error = "Incorrect code entered 3 times. Please click Resend Code to get a new code.";
                } else {
                    $error = "Incorrect verification code. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Verify Code</title>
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
  <script>
    // Countdown timer for 3 minutes
    let timeLeft = 180;
    function startTimer(){
      const timerElement = document.getElementById('timer');
      const countdown = setInterval(function(){
        if(timeLeft <= 0){
           clearInterval(countdown);
           timerElement.innerHTML = "Expired";
        } else {
           let minutes = Math.floor(timeLeft / 60);
           let seconds = timeLeft % 60;
           timerElement.innerHTML = minutes + "m " + (seconds < 10 ? "0" + seconds : seconds) + "s";
        }
        timeLeft--;
      }, 1000);
    }
    window.onload = startTimer;
  </script>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6 form-container">
      <h3 class="text-center">Enter Verification Code</h3>
      <?php if ($error) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
      <p class="text-center">Time remaining: <span id="timer"></span></p>
      <form method="post" novalidate>
         <div class="form-group">
           <label for="code">6-Digit Code:</label>
           <input type="text" name="code" id="code" class="form-control" pattern="\d{6}" required>
         </div>
         <button type="submit" class="btn btn-primary btn-block">Verify Code</button>
      </form>
      <?php
      // If the code is expired or user has 3 or more wrong attempts, show a Resend button.
      if ((isset($_SESSION['attempt_count']) && $_SESSION['attempt_count'] >= 3) || time() > $_SESSION['code_expires']) {
      ?>
      <form method="post" class="mt-3">
         <button type="submit" name="resend" class="btn btn-warning btn-block">Resend Code</button>
      </form>
      <?php } ?>
    </div>
  </div>
</div>
</body>
</html>
