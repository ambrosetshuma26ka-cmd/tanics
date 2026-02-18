<?php
include('includes/db_connection.php');

$id = $_GET['id'];
$query = "SELECT * FROM appointments WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$appointment = mysqli_fetch_assoc($result);
echo json_encode($appointment);
?>
