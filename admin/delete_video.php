<?php
include 'includes/db_connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Get the video filename
    $query = "SELECT video FROM videos WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Delete the video file
        $videoPath = "uploads/" . $row['video'];
        if (file_exists($videoPath)) {
            unlink($videoPath);
        }

        // Delete from database
        $deleteQuery = "DELETE FROM videos WHERE id = $id";
        if (mysqli_query($conn, $deleteQuery)) {
            header("Location: manage_homepage.php?success=Video deleted");
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    }
}
?>
