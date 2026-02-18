<?php
include 'includes/db_connection.php';

if (isset($_GET['id'])) {
    $stmt = $conn->prepare("DELETE FROM projects WHERE id=?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
}

header("Location: manage_homepage.php");
exit();
?>
