<?php
include('includes/db_connection.php');

$query = "SELECT id, slot_date, slot_time, status FROM slots WHERE slot_date >= CURDATE()";
$result = $conn->query($query);
$events = [];

while ($row = $result->fetch_assoc()) {
    $events[] = [
        'id' => $row['id'],
        'title' => $row['status'],
        'start' => $row['slot_date'] . 'T' . $row['slot_time'],
        'extendedProps' => $row
    ];
}

echo json_encode($events);
?>
