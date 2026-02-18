<?php
include 'includes/admin_check.php';
include 'includes/db_connection.php';
include 'includes/header.php';  // Including header

// Fetch admin details
$query = "SELECT * FROM admins WHERE id = 1"; // Single admin system
$result = mysqli_query($conn, $query);
$admin = mysqli_fetch_assoc($result);

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    // Profile update handling
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Handle profile picture upload
    if (!empty($_FILES['profile_picture']['name'])) {
        $target_dir = "uploads/";
        $imageFileType = strtolower(pathinfo($_FILES["profile_picture"]["name"], PATHINFO_EXTENSION));
        $target_file = $target_dir . "profile_" . time() . "." . $imageFileType;

        // Validate image type
        if (in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file);
        } else {
            $target_file = $admin['profile_picture']; // Keep old picture if invalid format
        }
    } else {
        $target_file = $admin['profile_picture'];
    }

    // Update admin details
    $update_query = "UPDATE admins SET username='$username', email='$email', profile_picture='$target_file' WHERE id=1";
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: profile.php");
        exit();
    } else {
        $_SESSION['error'] = "Error updating profile!";
    }
}

// Handle password update in the security tab
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_password'])) {
    // Validate old password
    $old_password = mysqli_real_escape_string($conn, $_POST['old_password']);
    if (!password_verify($old_password, $admin['password'])) {
        $_SESSION['error'] = "Incorrect old password!";
    } else {
        // Proceed with new password
        $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
        $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
        
        if ($new_password !== $confirm_password) {
            $_SESSION['error'] = "New password and confirmation do not match!";
        } else {
            $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
            $update_password_query = "UPDATE admins SET password='$new_password_hash' WHERE id=1";
            if (mysqli_query($conn, $update_password_query)) {
                $_SESSION['success'] = "Password updated successfully! You will be logged out in 5 seconds.";
                // JavaScript to log the user out after 5 seconds
                echo '<script>
                    setTimeout(function() {
                        window.location.href = "logout.php"; // Redirect to logout
                    }, 5000);
                </script>';
            } else {
                $_SESSION['error'] = "Error updating password!";
            }
        }
    }
}
?>

<!-- Profile Page Layout -->
<div class="container mt-5 pt-5"> <!-- Added pt-5 for top padding to avoid header overlap -->
    <h2 class="text-center">Admin Profile</h2>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Side Tabs for Profile & Security -->
        <div class="col-md-3">
            <ul class="nav nav-pills flex-column" id="profile-tabs">
                <li class="nav-item">
                    <a class="nav-link active" id="profile-tab" data-bs-toggle="pill" href="#profile">Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="security-tab" data-bs-toggle="pill" href="#security">Security</a>
                </li>
            </ul>
        </div>

        <!-- Tab Content -->
        <div class="col-md-9">
            <div class="tab-content" id="profile-tabs-content">
                <!-- Profile Tab -->
                <div class="tab-pane fade show active" id="profile">
                    <form method="POST" enctype="multipart/form-data" class="bg-light p-4 rounded shadow-sm">
                        <h4>Profile Information</h4>
                        <div class="mb-3 text-center">
                            <label class="form-label">Profile Picture</label><br>
                            <img src="<?= $admin['profile_picture']; ?>" alt="Profile Picture" class="img-thumbnail" width="150"><br>
                            <input type="file" name="profile_picture" class="form-control mt-2">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" value="<?= $admin['username']; ?>" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?= $admin['email']; ?>" class="form-control" required>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary w-100">Update Profile</button>
                    </form>
                </div>

                <!-- Security Tab -->
                <div class="tab-pane fade" id="security">
                    <form method="POST" class="bg-light p-4 rounded shadow-sm">
                        <h4>Change Password</h4>

                        <div class="mb-3">
                            <label class="form-label">Old Password</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>

                        <button type="submit" name="update_password" class="btn btn-warning w-100">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>
