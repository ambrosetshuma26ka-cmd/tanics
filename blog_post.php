<?php
include 'includes/db_connection.php';
include 'includes/header.php';

// Fetch the blog post by ID
if (isset($_GET['id'])) {
    $postId = $_GET['id'];
    $sql = "SELECT * FROM blogs WHERE id = $postId";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $post = mysqli_fetch_assoc($result);
    } else {
        echo "<p>Blog post not found.</p>";
        exit;
    }
} else {
    echo "<p>No blog post specified.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post['title']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <style>
        .blog-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .blog-content {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-top: 20px;
        }
        .author-info {
            font-size: 1rem;
            color: #555;
            margin-top: 10px;
        }
        .author-info p {
            margin-bottom: 5px;
        }
        
    .blog-image {
        width: 40%; /* Makes the image take up less space */
        height: auto;
        float: left; /* Allows the text to wrap around the image */
        margin-right: 20px; /* Adds space between the image and text */
        margin-bottom: 20px; /* Ensures space below the image */
    }

        .blog-container {
            margin-top: 50px;
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
		
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<div class="container my-5 blog-container">
    <div class="row">
        <div class="col-md-12">
            <!-- Blog Post Title -->
            <h1 class="blog-title"><?php echo $post['title']; ?></h1>

            <!-- Author Information -->
            <div class="author-info">
                <p><strong>Author:</strong> <?php echo $post['author_name']; ?></p>
                <p><strong>Email:</strong> <?php echo $post['author_email']; ?></p>
            </div>

            <!-- Blog Image -->
            <img src="admin/uploads/<?php echo $post['blog_image']; ?>" class="blog-image" alt="Blog Image">

            <!-- Blog Content -->
            <div class="blog-content">
                <?php echo nl2br($post['content']); ?>
            </div>

            <!-- Back to All Blogs Button -->
            <a href="blog.php" class="btn btn-primary mt-4">Back to All Blogs</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
