<?php
include('includes/db_connection.php');

// Fetch busy dates (admin unavailable)
$busy_dates = [];
$busy_query = "SELECT busy_date FROM admin_schedule WHERE busy_date >= CURDATE()";
$busy_result = $conn->query($busy_query);
while ($row = $busy_result->fetch_assoc()) {
    $busy_dates[] = $row['busy_date'];
}

// Fetch fully booked dates (no slots available)
$booked_dates = [];
$slots_query = "SELECT slot_date, COUNT(*) AS total_slots, 
               SUM(CASE WHEN status = 'Booked' THEN 1 ELSE 0 END) AS booked_slots 
               FROM slots WHERE slot_date >= CURDATE() GROUP BY slot_date";
$slots_result = $conn->query($slots_query);
while ($row = $slots_result->fetch_assoc()) {
    if ($row['total_slots'] == $row['booked_slots']) {
        $booked_dates[] = $row['slot_date']; // Fully booked date
    }
}

// Return JSON response
echo json_encode([
    "busy" => $busy_dates,
    "booked" => $booked_dates
]);

$conn->close();
?>
