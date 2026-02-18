<?php
include 'includes/db_connection.php';
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blogs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
    <style>
        .carousel-item img {
    width: 100%;
    height: 600px; /* Increase the height for a more spacious view */
    object-fit: cover; /* Ensures the image fully covers the container */
    object-position: center; /* Centers the image */
}

        .author-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }

        .author-details {
            margin-top: 15px;
        }

        .card img {
            object-fit: cover;
            height: 200px; /* Adjust the image height */
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<div class="container my-5">
    <div class="row">
        <!-- Author Section -->
        <div class="col-md-3">
            <h3>Author</h3>
            <?php
            $sql = "SELECT * FROM authors ORDER BY id DESC LIMIT 1"; // Get the most recent author
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                $author = mysqli_fetch_assoc($result);
                echo "<img src='admin/uploads/" . $author['picture'] . "' alt='Author Picture' class='author-img'>";
                echo "<div class='author-details'>";
                echo "<h4>" . $author['name'] . " " . $author['surname'] . "</h4>";
                echo "<p>Email: " . $author['email'] . "</p>";
                echo "<p>Phone: " . $author['phone'] . "</p>";
                echo "</div>";
            } else {
                echo "<p>No author found.</p>";
            }
            ?>
        </div>

        <!-- Blog Section -->
        <div class="col-md-9">
            <h3>Recent Blogs</h3>
            <div id="carouselBlogs" class="carousel slide mb-5" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                    $sql = "SELECT * FROM blogs ORDER BY created_at DESC LIMIT 3";
                    $result = mysqli_query($conn, $sql);
                    $isActive = true;

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<div class='carousel-item " . ($isActive ? 'active' : '') . "'>";
                        echo "<img src='admin/uploads/" . $row['blog_image'] . "' class='d-block w-100' alt='Blog Image'>";
                        echo "<div class='carousel-caption d-none d-md-block'>";
                        echo "<h5>" . $row['title'] . "</h5>";
                        echo "</div>";
                        echo "</div>";
                        $isActive = false;
                    }
                    ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselBlogs" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselBlogs" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>

            <h3>All Blogs</h3>
            <div class="row">
                <?php
                $sql = "SELECT * FROM blogs ORDER BY created_at DESC";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='col-md-4'>";
                    echo "<div class='card mb-3'>";
                    echo "<img src='admin/uploads/" . $row['blog_image'] . "' class='card-img-top' alt='Blog Image'>";
                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>" . $row['title'] . "</h5>";
                    echo "<p class='card-text'>Published on " . date('F j, Y', strtotime($row['created_at'])) . "</p>";
                    echo "<a href='blog_post.php?id=" . $row['id'] . "' class='btn btn-primary'>Read More</a>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Smooth transition for the carousel
    var carousel = new bootstrap.Carousel(document.getElementById('carouselBlogs'), {
        interval: 5000,  // Change every 5 seconds
        ride: 'carousel'  // Automatically cycle through items
    });
</script>

</body>
</html>
