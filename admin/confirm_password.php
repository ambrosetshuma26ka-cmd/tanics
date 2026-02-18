<?php
// confirm_password.php
session_start();
// Clear the session since the process is complete.
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Password Changed Successfully</title>
  <!-- Bootstrap & FontAwesome -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    body { 
      background: url('background.jpg') no-repeat center center fixed; 
      background-size: cover; 
      font-family: Arial, sans-serif;
    }
    .message-container {
      margin-top: 150px;
      background: rgba(255,255,255,0.95);
      padding: 30px;
      border-radius: 8px;
    }
  </style>
  <script>
    // Redirect to login.php after 5 seconds.
    setTimeout(function(){
       window.location.href = "login.php";
    }, 5000);
  </script>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6 message-container text-center">
      <i class="fas fa-check-circle fa-4x text-success"></i>
      <h3>Password Changed Successfully!</h3>
      <p>You will be redirected to the login page shortly.</p>
    </div>
  </div>
</div>
</body>
</html>
