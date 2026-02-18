<?php
session_start();
include 'includes/db_connection.php';

// Get login form data
$username = $_POST['username'];
$password = $_POST['password'];

// Check if admin exists in the database
$query = "SELECT * FROM admins WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if ($admin && password_verify($password, $admin['password'])) {
    // Set session variables
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['username'] = $admin['username'];

    header("Location: dashboard.php"); // Redirect to the admin dashboard
} else {
    echo "Invalid credentials!";
}
?>
