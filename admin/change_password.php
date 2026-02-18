<?php
// change_password.php
session_start();
include 'includes/db_connection.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    
    // Check if passwords match
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Validate password: at least 8 characters, one uppercase, one lowercase, one digit, one special character.
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password)) {
            $error = "Password must be at least 8 characters long and include an uppercase letter, a lowercase letter, a number, and a special character.";
        } else {
            // Hash the new password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $email = $_SESSION['email'];
            // Update password in the admins table
            $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $hashed_password, $email);
            if ($stmt->execute()) {
                header("Location: confirm_password.php");
                exit();
            } else {
                $error = "Failed to update password. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Change Password</title>
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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
    function validatePassword() {
       var password = document.getElementById("password").value;
       var regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
       if (!regex.test(password)) {
           document.getElementById("passwordHelp").innerHTML = "Password must be at least 8 characters, include uppercase, lowercase, a number, and a special character.";
           return false;
       }
       document.getElementById("passwordHelp").innerHTML = "";
       return true;
    }
  </script>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6 form-container">
      <h3 class="text-center">Change Password</h3>
      <?php if ($error) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
      <form method="post" onsubmit="return validatePassword();" novalidate>
         <div class="form-group">
           <label for="password">New Password:</label>
           <input type="password" name="password" id="password" class="form-control" required>
           <small id="passwordHelp" class="form-text text-danger"></small>
         </div>
         <div class="form-group">
           <label for="confirm_password">Confirm New Password:</label>
           <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
         </div>
         <button type="submit" class="btn btn-primary btn-block">Change Password</button>
      </form>
    </div>
  </div>
</div>
</body>
</html>
