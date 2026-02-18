<?php
include('includes/db_connection.php');

// Prevent header issues by starting output buffering
ob_start();

include('includes/header.php'); // Ensure no whitespace before <?php in this file

// Fetch homepage content
$content_query = "SELECT * FROM homepage_content";
$result_content = mysqli_query($conn, $content_query);

// Fetch video content
$video_query = "SELECT * FROM video";
$result_video = mysqli_query($conn, $video_query);

// Fetch projects
$projects_query = "SELECT * FROM projects";
$result_projects = mysqli_query($conn, $projects_query);

// Fetch clients for dropdown in Projects tab
$client_query = "SELECT * FROM clients";
$result_clients = mysqli_query($conn, $client_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_content'])) {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);

        // Handle Image Upload
        $image_path = '';
        if (!empty($_FILES['image']['name'])) {
            $image_path = 'uploads/' . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
        }

        $sql = "INSERT INTO homepage_content (title, description, image_path) VALUES ('$title', '$description', '$image_path')";
        if (mysqli_query($conn, $sql)) {
            ob_end_clean(); // Clear buffer before redirect
            header("Location: manage_homepage.php?success=content");
            exit();
        }
    }

    if (isset($_POST['add_video'])) {
        $video_title = mysqli_real_escape_string($conn, $_POST['title']);

        // Handle Video Upload
        $video_path = '';
        if (!empty($_FILES['video']['name'])) {
            $video_path = 'uploads/' . basename($_FILES['video']['name']);
            move_uploaded_file($_FILES['video']['tmp_name'], $video_path);
            $video_path = mysqli_real_escape_string($conn, $video_path);
        }

        $sql = "INSERT INTO video (title, video) VALUES ('$video_title', '$video_path')";
        if (mysqli_query($conn, $sql)) {
            ob_end_clean();
            header("Location: manage_homepage.php?success=video");
            exit();
        }
    }

    if (isset($_POST['add_project'])) {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $budget = mysqli_real_escape_string($conn, $_POST['budget']);
        $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
        $end_date = mysqli_real_escape_string($conn, $_POST['end_date']);
        $client_id = mysqli_real_escape_string($conn, $_POST['client_id']);

        $sql = "INSERT INTO projects (title, budget, start_date, end_date, client_id) VALUES ('$title', '$budget', '$start_date', '$end_date', '$client_id')";
        if (mysqli_query($conn, $sql)) {
            ob_end_clean();
            header("Location: manage_homepage.php?success=project");
            exit();
        }
    }

    if (isset($_POST['add_client'])) {
        $client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
        $client_email = mysqli_real_escape_string($conn, $_POST['client_email']);
        $client_phone = mysqli_real_escape_string($conn, $_POST['client_phone']);

        $sql = "INSERT INTO clients (name, email, phone) VALUES ('$client_name', '$client_email', '$client_phone')";
        if (mysqli_query($conn, $sql)) {
            ob_end_clean();
            header("Location: manage_homepage.php?success=client");
            exit();
        }
    }
}

// Prevent further output issues
ob_end_flush();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Homepage</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2>Manage Homepage Content</h2>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?= $success_message ?></div>
    <?php endif; ?>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="homepage-content-tab" data-bs-toggle="tab" href="#homepage-content" role="tab">Homepage Content</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="video-tab" data-bs-toggle="tab" href="#video" role="tab">Video</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="projects-tab" data-bs-toggle="tab" href="#projects" role="tab">Projects</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="clients-tab" data-bs-toggle="tab" href="#clients" role="tab">Clients</a>
        </li>
    </ul>

    <!-- JavaScript to Retain Active Tab -->
   <script>
    document.addEventListener("DOMContentLoaded", function () {
        let activeTab = localStorage.getItem("activeTab");
        
        if (activeTab) {
            let tabElement = document.querySelector(`#myTab a[href="${activeTab}"]`);
            let contentElement = document.querySelector(activeTab);
            
            if (tabElement && contentElement) {
                document.querySelector("#myTab .active")?.classList.remove("active");
                document.querySelector(".tab-content .show")?.classList.remove("show", "active");

                tabElement.classList.add("active");
                contentElement.classList.add("show", "active");
            }
        }

        document.querySelectorAll("#myTab a").forEach(tab => {
            tab.addEventListener("click", function () {
                localStorage.setItem("activeTab", this.getAttribute("href"));
            });
        });
    });
</script>

    <!-- Tab Content -->
    <div class="tab-content mt-3" id="myTabContent">
        <!-- Homepage Content Tab -->
        <div class="tab-pane fade show active" id="homepage-content">
            <h3>Manage Homepage Content</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" class="form-control mb-2" placeholder="Title" required>
                <textarea name="description" class="form-control mb-2" placeholder="Description" required></textarea>
                <input type="file" name="image" class="form-control mb-2" required>
                <button type="submit" name="add_content" class="btn btn-primary">Add Content</button>
            </form>

            <table class="table table-bordered">
                <thead>
                    <tr><th>Title</th><th>Description</th><th>Image</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result_content)): ?>
                    <tr>
                        <td><?= $row['title'] ?></td>
                        <td><?= $row['description'] ?></td>
                        <td><img src="<?= $row['image_path'] ?>" width="100"></td>
                        <td>
                            <a href="edit.php?type=homepage_content&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?type=homepage_content&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Video Tab -->
        <div class="tab-pane fade" id="video">
            <h3>Manage Videos</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" class="form-control mb-2" placeholder="Video Title" required>
                <input type="file" name="video" class="form-control mb-2" required>
                <button type="submit" name="add_video" class="btn btn-primary">Add Video</button>
            </form>

            <table class="table table-bordered">
                <thead>
                    <tr><th>Title</th><th>Video</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result_video)): ?>
                    <tr>
                        <td><?= $row['title'] ?></td>
                        <td><a href="<?= $row['video'] ?>" target="_blank">View Video</a></td>
                        <td>
                            <a href="edit.php?type=video&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?type=video&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Projects Tab -->
        <div class="tab-pane fade" id="projects">
            <h3>Manage Projects</h3>
            <form method="POST">
                <input type="text" name="title" class="form-control mb-2" placeholder="Project Title" required>
                <input type="number" name="budget" class="form-control mb-2" placeholder="Budget" required>
                <input type="date" name="start_date" class="form-control mb-2" required>
                <input type="date" name="end_date" class="form-control mb-2" required>
                <select name="client_id" class="form-control mb-2" required>
                    <option value="">Select Client</option>
                    <?php while ($client = mysqli_fetch_assoc($result_clients)): ?>
                        <option value="<?= $client['id'] ?>"><?= htmlspecialchars($client['name']) ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" name="add_project" class="btn btn-primary">Add Project</button>
            </form>

            <table class="table table-bordered">
                <thead>
                    <tr><th>Title</th><th>Budget</th><th>Start Date</th><th>End Date</th><th>Client</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php while ($project = mysqli_fetch_assoc($result_projects)): ?>
                    <tr>
                        <td><?= $project['title'] ?></td>
                        <td><?= $project['budget'] ?></td>
                        <td><?= $project['start_date'] ?></td>
                        <td><?= $project['end_date'] ?></td>
                        <td><?= $project['client_id'] ?></td>
                        <td>
                            <a href="edit.php?type=project&id=<?= $project['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="delete.php?type=project&id=<?= $project['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

     <!-- Tab Content -->
    
        
        <!-- Clients Tab -->
       <div class="tab-pane fade" id="clients">

            <h3>Manage Clients</h3>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?= $success_message ?></div>
            <?php endif; ?>
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger"><?= $error_message ?></div>
            <?php endif; ?>

            <!-- Add New Client Form -->
            <form method="POST" class="mb-4">
                <input type="text" name="client_name" class="form-control mb-2" placeholder="Client Name" required>
                <input type="email" name="client_email" class="form-control mb-2" placeholder="Client Email">
                <input type="tel" name="client_phone" class="form-control mb-2" placeholder="Client Phone">
                <button type="submit" name="add_client" class="btn btn-primary">Add Client</button>
            </form>

            <!-- Link to Clients Management Page -->
            <a href="clients.php" class="btn btn-primary">Manage Clients</a>
        </div>

    </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Footer Inclusion -->
<?php include 'includes/footer.php'; ?>
</body>
</html>
