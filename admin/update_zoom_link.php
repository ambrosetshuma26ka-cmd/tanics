<?php
include('includes/db_connection.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentId = $_POST['appointment_id'];
    $zoomLink = $_POST['zoom_link'];

    $query = "UPDATE appointments SET zoom_link = '$zoomLink' WHERE id = $appointmentId";
    if (mysqli_query($conn, $query)) {
        echo "Zoom link updated successfully!";
    } else {
        echo "Error updating Zoom link.";
    }
}
?>
