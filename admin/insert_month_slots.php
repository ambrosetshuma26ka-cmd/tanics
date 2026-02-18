<?php
include('includes/db_connection.php');

$today = date('Y-m-d');
$last_date = date('Y-m-t', strtotime('+1 month'));

// Get busy dates
$busy_query = "SELECT busy_date FROM admin_schedule WHERE busy_date >= '$today'";
$busy_result = $conn->query($busy_query);
$busy_dates = [];
while ($row = $busy_result->fetch_assoc()) {
    $busy_dates[] = $row['busy_date'];
}

// Time slots
$time_slots = ['08:00:00', '12:00:00', '15:00:00'];

// Insert slots for the next month
for ($date = strtotime($today); $date <= strtotime($last_date); $date = strtotime("+1 day", $date)) {
    $slot_date = date('Y-m-d', $date);

    // Skip Saturdays
    if (date('N', $date) == 6) continue;

    // Skip busy dates
    if (in_array($slot_date, $busy_dates)) continue;

    foreach ($time_slots as $time) {
        $query = "INSERT INTO slots (slot_date, slot_time, status) VALUES ('$slot_date', '$time', 'Available')";
        $conn->query($query);
    }
}

echo "Slots for the next month inserted successfully.";
?>
