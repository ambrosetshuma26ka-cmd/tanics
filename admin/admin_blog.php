<?php
include 'includes/admin_check.php';
include 'includes/db_connection.php';
include 'includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['submit_blog'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $blog_image = $_FILES['blog_image']['name'];
        if ($blog_image) move_uploaded_file($_FILES['blog_image']['tmp_name'], "uploads/" . $blog_image);
        mysqli_query($conn, "INSERT INTO blogs (title, content, blog_image) VALUES ('$title', '$content', '$blog_image')");
        echo "<script>alert('Blog saved successfully!');</script>";
    }
    if (isset($_POST['submit_author'])) {
        $name = $_POST['author_name'];
        $surname = $_POST['author_surname'];
        $email = $_POST['author_email'];
        $phone = $_POST['author_phone'];
        $profile_picture = $_FILES['author_picture']['name'];
        if ($profile_picture) move_uploaded_file($_FILES['author_picture']['tmp_name'], "uploads/" . $profile_picture);
        mysqli_query($conn, "INSERT INTO authors (name, surname, email, phone, profile_picture) VALUES ('$name', '$surname', '$email', '$phone', '$profile_picture')");
        echo "<script>alert('Author saved successfully!');</script>";
    }
}

// Delete Blog
if (isset($_GET['delete_blog'])) {
    $id = $_GET['delete_blog'];
    mysqli_query($conn, "DELETE FROM blogs WHERE id=$id");
    echo "<script>alert('Blog deleted!'); window.location.href='admin_blog.php';</script>";
}

// Delete Author
if (isset($_GET['delete_author'])) {
    $id = $_GET['delete_author'];
    mysqli_query($conn, "DELETE FROM authors WHERE id=$id");
    echo "<script>alert('Author deleted!'); window.location.href='admin_blog.php';</script>";
}

// Edit Blog
if (isset($_GET['edit_blog'])) {
    $id = $_GET['edit_blog'];
    $blog = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM blogs WHERE id=$id"));
    echo "<script>
document.querySelector('[name=title]').value = '{$blog['title']}';
document.querySelector('#contentInput').value = '{$blog['content']}';
document.querySelector('#blogForm').action += '&update_blog=$id';
</script>";
}

// Update Blog
if (isset($_GET['update_blog'])) {
    $id = $_GET['update_blog'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    mysqli_query($conn, "UPDATE blogs SET title='$title', content='$content' WHERE id=$id");
    echo "<script>alert('Blog updated!'); window.location.href='admin_blog.php';</script>";
}

include 'includes/footer.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog & Authors</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Quill Editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .author-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4 text-center">Manage Blog & Authors</h1>

        <!-- Blog Form -->
        <form id="blogForm" method="POST" enctype="multipart/form-data">
            <h3>Blog Information</h3>
            <div class="mb-3">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Content:</label>
                <div id="content" style="height: 300px;"></div>
                <input type="hidden" name="content" id="contentInput">
            </div>
            <div class="mb-3">
                <label class="form-label">Blog Image:</label>
                <input type="file" name="blog_image" class="form-control" accept="image/*">
            </div>
            <button type="submit" name="submit_blog" class="btn btn-primary">Save Blog</button>
        </form>
        <hr>

        <!-- Blog List -->
        <h3>Blog Entries</h3>
        <ul class="list-group">
            <?php
            $blogs = mysqli_query($conn, "SELECT * FROM blogs");
            while ($blog = mysqli_fetch_assoc($blogs)) {
                echo "<li class='list-group-item'>
                        <strong>{$blog['title']}</strong>
                        <a href='?edit_blog={$blog['id']}' class='btn btn-sm btn-warning'>Edit</a>
                        <a href='?delete_blog={$blog['id']}' class='btn btn-sm btn-danger'>Delete</a>
                      </li>";
            }
            ?>
        </ul>

        <hr>
        <!-- Author Form -->
        <form id="authorForm" method="POST" enctype="multipart/form-data">
            <h3>Author Information</h3>
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="author_name" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Surname:</label>
                <input type="text" name="author_surname" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="author_email" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Phone:</label>
                <input type="text" name="author_phone" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Profile Picture:</label>
                <input type="file" name="author_picture" class="form-control" accept="image/*">
            </div>
            <button type="submit" name="submit_author" class="btn btn-success">Save Author</button>
        </form>

        <hr>

        <!-- Author List -->
        <h3>Authors</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $authors = mysqli_query($conn, "SELECT * FROM authors");
                while ($author = mysqli_fetch_assoc($authors)) {
                    echo "<tr>
                            <td>{$author['name']} {$author['surname']}</td>
                            <td><img src='uploads/{$author['profile_picture']}' alt='Profile Picture' class='author-img'></td>
                            <td>
                                <a href='?edit_author={$author['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='?delete_author={$author['id']}' class='btn btn-sm btn-danger'>Delete</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>

    </div>

    <script>
        var quill = new Quill('#content', { theme: 'snow' });
        document.querySelector('#blogForm').onsubmit = function() {
            document.querySelector('#contentInput').value = quill.root.innerHTML;
        };
    </script>
</body>
</html>
