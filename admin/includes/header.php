<?php
require_once "includes/db_connection.php";

// Fetch admin details
$sql = "SELECT username, profile_picture FROM admins WHERE id = 1";
$result = mysqli_query($conn, $sql);
$admin = mysqli_fetch_assoc($result);
$admin_name = $admin['username'] ?? 'Admin';
$profile_picture = $admin['profile_picture'] ?? 'uploads/default.jpg';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="css/styles2.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        .navbar {
            background-color: #343a40;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1050;
        }

        .navbar .navbar-brand, .navbar-nav .nav-link {
            color: white !important;
        }

        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        #content {
            flex: 1;
            padding: 20px;
            margin-top: 56px;
        }

        /* Ensure sidebar has a dark background on all pages */
.offcanvas {
    background-color: #343a40 !important;
    color: white;
}

/* Ensure sidebar links are always visible */
.offcanvas .nav-link {
    color: white !important;
}

.offcanvas .nav-link:hover {
    background: #495057 !important;
}

    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <button class="btn btn-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="fas fa-bars"></i>
        </button>
        
        <a class="navbar-brand ms-2" href="#">Admin Panel</a>
        
        <div class="collapse navbar-collapse d-none d-lg-block">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="manage_homepage.php">Manage Homepage</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_services.php">Manage Services</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_reviews.php">Manage Reviews</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_blog.php">Manage Blog</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_appointments.php">Manage Appointments</a></li>
                
              <!-- Profile Dropdown -->
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <img src="<?php echo htmlspecialchars($profile_picture); ?>" class="profile-img" alt="Admin Profile">
    </a>
    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
    </ul>
</li>

            </ul>
        </div>
    </div>
</nav>

<!-- Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Admin Panel</h5>
        <button type="button" class="btn-close text-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column">
            <li class="nav-item text-center">
               <img src="<?php echo htmlspecialchars($profile_picture); ?>" class="profile-img" alt="Admin Profile">
                <p><?php echo htmlspecialchars($admin_name); ?></p>
            </li>
            <li class="nav-item"><a class="nav-link text-white" href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="manage_homepage.php"><i class="fas fa-home"></i> Manage Homepage</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="manage_services.php"><i class="fas fa-cogs"></i> Manage Services</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="admin_reviews.php"><i class="fas fa-star"></i> Manage Reviews</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="admin_blog.php"><i class="fas fa-blog"></i> Manage Blog</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="manage_appointments.php"><i class="fas fa-calendar"></i> Manage Appointments</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
