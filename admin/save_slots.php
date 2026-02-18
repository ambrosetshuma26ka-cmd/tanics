<?php
include('includes/db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $slot_date = $_POST['slot_date'];
    $slot_time = $_POST['slot_time'];

    // Check if date is a Saturday
    if (date('N', strtotime($slot_date)) == 6) {
        die("Saturdays are not allowed.");
    }

    // Check if already marked as busy
    $check_busy = $conn->prepare("SELECT * FROM admin_schedule WHERE busy_date = ?");
    $check_busy->bind_param("s", $slot_date);
    $check_busy->execute();
    if ($check_busy->get_result()->num_rows > 0) {
        die("This date is marked as busy.");
    }

    // Insert new slot
    $stmt = $conn->prepare("INSERT INTO slots (slot_date, slot_time) VALUES (?, ?)");
    $stmt->bind_param("ss", $slot_date, $slot_time);
    if ($stmt->execute()) {
        echo "Slot added successfully.";
    } else {
        echo "Error adding slot.";
    }
}

header("Location: manage_appointments.php");
exit;
?>
