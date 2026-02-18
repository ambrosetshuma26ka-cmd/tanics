<?php
include('includes/db_connection.php');

$query = "SELECT * FROM appointments WHERE appointment_date >= CURDATE() AND status = 'Booked'";
$result = mysqli_query($conn, $query);
$appointments = [];

while ($row = mysqli_fetch_assoc($result)) {
    $appointments[] = $row;
}

echo json_encode($appointments);
?>
