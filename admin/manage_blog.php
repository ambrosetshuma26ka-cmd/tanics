<?php
include 'includes/db_connection.php';
include 'includes/header.php';

// Initialize variables for edit mode
$title = '';
$content = '';
$author_name = '';
$author_email = '';
$author_picture = '';
$blog_image = '';
$edit_mode = false;

// Edit Mode
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit_mode = true;

    $result = mysqli_query($conn, "SELECT * FROM blogs WHERE id=$id");
    $blog = mysqli_fetch_assoc($result);

    if ($blog) {
        $title = $blog['title'];
        $content = $blog['content'];
        $author_name = $blog['author_name'];
        $author_email = $blog['author_email'];
        $author_picture = $blog['author_picture'];
        $blog_image = $blog['blog_image'];
    }
}

// Handle Add/Edit Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $author_name = mysqli_real_escape_string($conn, $_POST['author_name']);
    $author_email = mysqli_real_escape_string($conn, $_POST['author_email']);
    $author_picture = $_FILES['author_picture']['name'] ?? '';
    $blog_image = $_FILES['blog_image']['name'] ?? '';

    // Handle file uploads
    if (!empty($author_picture)) {
        $author_picture_path = "uploads/" . basename($author_picture);
        if (!move_uploaded_file($_FILES['author_picture']['tmp_name'], $author_picture_path)) {
            $author_picture = ''; // Reset on upload failure
        }
    }

    if (!empty($blog_image)) {
        $blog_image_path = "uploads/" . basename($blog_image);
        if (!move_uploaded_file($_FILES['blog_image']['tmp_name'], $blog_image_path)) {
            $blog_image = ''; // Reset on upload failure
        }
    }

    // Update blog (edit mode)
    if (!empty($_POST['blog_id'])) {
        $id = $_POST['blog_id'];
        $update_sql = "UPDATE blogs SET 
            title='$title',
            content='$content',
            author_name='$author_name',
            author_email='$author_email'";

        if (!empty($author_picture)) {
            $update_sql .= ", author_picture='$author_picture'";
        }

        if (!empty($blog_image)) {
            $update_sql .= ", blog_image='$blog_image'";
        }

        $update_sql .= " WHERE id=$id";

        if (mysqli_query($conn, $update_sql)) {
            echo "<script>alert('Blog updated successfully!'); window.location='manage_blog.php';</script>";
        } else {
            echo "<script>alert('Error updating blog: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        // Add new blog
        $insert_sql = "INSERT INTO blogs (title, content, author_name, author_email, author_picture, blog_image) 
            VALUES ('$title', '$content', '$author_name', '$author_email', '$author_picture', '$blog_image')";

        if (mysqli_query($conn, $insert_sql)) {
            echo "<script>alert('Blog added successfully!'); window.location='manage_blog.php';</script>";
        } else {
            echo "<script>alert('Error adding blog: " . mysqli_error($conn) . "');</script>";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM blogs WHERE id=$id")) {
        echo "<script>alert('Blog deleted successfully!'); window.location='manage_blog.php';</script>";
    } else {
        echo "<script>alert('Error deleting blog: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3><?php echo $edit_mode ? 'Edit Blog' : 'Add Blog'; ?></h3>
        </div>
        <div class="card-body">
            <form action="manage_blog.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="blog_id" value="<?php echo $edit_mode ? $_GET['edit'] : ''; ?>">
                <div class="mb-3">
                    <label for="title" class="form-label">Blog Title</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?php echo $title; ?>" placeholder="Enter blog title" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Blog Content</label>
                    <textarea name="content" id="content" rows="10" class="form-control" placeholder="Write your blog content here..." required><?php echo $content; ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="author_name" class="form-label">Author Name</label>
                    <input type="text" name="author_name" id="author_name" class="form-control" value="<?php echo $author_name; ?>" placeholder="Enter author name" required>
                </div>
                <div class="mb-3">
                    <label for="author_email" class="form-label">Author Email</label>
                    <input type="email" name="author_email" id="author_email" class="form-control" value="<?php echo $author_email; ?>" placeholder="Enter author email" required>
                </div>
                <div class="mb-3">
                    <label for="author_picture" class="form-label">Author Picture</label>
                    <input type="file" name="author_picture" id="author_picture" class="form-control" accept="image/*">
                    <?php if ($edit_mode && $author_picture): ?>
                        <img src="uploads/<?php echo $author_picture; ?>" alt="Author Picture" class="img-thumbnail mt-2" width="100">
                    <?php endif; ?>
                </div>
                <div class="mb-3">
                    <label for="blog_image" class="form-label">Blog Image</label>
                    <input type="file" name="blog_image" id="blog_image" class="form-control" accept="image/*">
                    <?php if ($edit_mode && $blog_image): ?>
                        <img src="uploads/<?php echo $blog_image; ?>" alt="Blog Image" class="img-thumbnail mt-2" width="100">
                    <?php endif; ?>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary"><?php echo $edit_mode ? 'Update Blog' : 'Save Blog'; ?></button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-5">
        <div class="card-header bg-secondary text-white">
            <h3>Existing Blogs</h3>
        </div>
        <div class="card-body">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM blogs ORDER BY created_at DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='card mb-3'>";
                echo "<div class='card-body'>";
                echo "<h5>" . $row['title'] . "</h5>";
                echo "<p>By " . $row['author_name'] . " (" . $row['author_email'] . ")</p>";
                echo "<div class='d-flex justify-content-end'>";
                echo "<a href='manage_blog.php?edit=" . $row['id'] . "' class='btn btn-warning me-2'>Edit</a>";
                echo "<a href='manage_blog.php?delete=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"Are you sure?\");'>Delete</a>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php';
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
