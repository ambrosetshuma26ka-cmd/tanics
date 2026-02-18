<?php
include 'includes/db_connection.php';

// Check if the admin already exists
$query = "SELECT COUNT(*) as count FROM admins WHERE id = 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    // Insert default admin credentials
    $default_username = 'admin';
    $default_password = password_hash('admin123', PASSWORD_BCRYPT); // Hash the password
    $default_email = 'admin@example.com';
    $default_picture = 'default.jpg';

    $insert_query = "INSERT INTO admins (username, password, email, profile_picture) 
                     VALUES ('$default_username', '$default_password', '$default_email', '$default_picture')";

    if (mysqli_query($conn, $insert_query)) {
        echo "Default admin inserted successfully.";
    } else {
        echo "Error inserting default admin: " . mysqli_error($conn);
    }
}
?>
<?php include 'includes/db_connection.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background-color: #1a1a1a;
            color: white;
            font-family: Arial, sans-serif;
        }
        .login-container {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(to right, #2c3e50, #3498db);
        }
        .login-form {
            background-color: #fff;
            color: black;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            opacity: 0;
            animation: fadeIn 1s forwards;
        }
        .login-form h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Tanics Animation for the logo */
        @keyframes tanicsAnimation {
            0% {
                transform: scale(1);
            }
            25% {
                transform: scale(1.1);
            }
            50% {
                transform: scale(1);
            }
            75% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        .logo {
            display: block;
            margin: 0 auto 20px;
            width: 120px;
            height: 120px;
            background-color: #fff;
            border-radius: 50%;
            text-align: center;
            line-height: 120px;
            font-size: 24px;
            color: #3498db;
            font-weight: bold;
            animation: tanicsAnimation 2s infinite;
        }

        .logo img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 50%;
        }

        .alert {
            display: none; /* Hide the message */
        }

        .forgot-password {
            text-align: center;
            margin-top: 10px;
        }
        .forgot-password a {
            color: #3498db;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-form">
        <div class="logo">
            <img src="path/to/logo.jpg" alt="Logo" id="logoImage" onerror="replaceLogo()">
            <!-- If logo image is missing, this will show "Tanics" -->
            <span id="logoText" style="display: none;">Tanics</span>
        </div>
        <h3>Admin Login</h3>
        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <div class="forgot-password">
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>
</div>

<!-- Alert for default admin insertion, hidden by default -->
<div class="alert alert-success" id="defaultAdminMessage">
    Default admin details inserted successfully.
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function replaceLogo() {
        document.getElementById('logoText').style.display = 'block';
        document.getElementById('logoImage').style.display = 'none';
    }
</script>

</body>
</html>
