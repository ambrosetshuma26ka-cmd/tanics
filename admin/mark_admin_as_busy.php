<?php
include('includes/db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $busy_date = $_POST['busy_date'];
    $admin_id = 1; // Set a default admin ID

    // Check if the date is already marked as busy
    $check_query = "SELECT * FROM admin_schedule WHERE busy_date = '$busy_date'";
    $result = $conn->query($check_query);
    
    if ($result->num_rows == 0) {
        $insert_query = "INSERT INTO admin_schedule (admin_id, busy_date) VALUES ('$admin_id', '$busy_date')";
        $conn->query($insert_query);

        // Remove all slots for that day
        $delete_slots = "DELETE FROM slots WHERE slot_date = '$busy_date'";
        $conn->query($delete_slots);

        echo "Date marked as busy.";
    } else {
        echo "This date is already marked as busy.";
    }
}
?>