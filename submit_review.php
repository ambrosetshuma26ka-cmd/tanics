<?php
include 'includes/db_connection.php';
include 'mail-config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $rating = (int)$_POST['rating'];
    $review = htmlspecialchars($_POST['review']);

    $query = "INSERT INTO reviews (name, email, rating, review, created_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssis', $name, $email, $rating, $review);

    if ($stmt->execute()) {
        // Send notification email
        $subject = 'New Review Submitted';
        $message = "
        <h2>New Review Notification</h2>
        <p><strong>Name:</strong> $name</p>
        <p><strong>Rating:</strong> $rating/10</p>
        <p><strong>Review:</strong> $review</p>";
        sendEmail('KondwaniTshuma@gmail.com', $subject, $message);

        header('Location: reviews.php?success=1');
        exit;
    } else {
        echo 'Error submitting review.';
    }
}
?>
