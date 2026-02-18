<?php
include('includes/db_connection.php');

if (isset($_POST['date'])) {
    $selectedDate = $_POST['date'];

    // Fetch only available slots for the selected date
    $query = "SELECT slot_time FROM slots WHERE slot_date = ? AND status = 'Available'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $selectedDate);
    $stmt->execute();
    $result = $stmt->get_result();

    $slots = [];
    while ($row = $result->fetch_assoc()) {
        $slots[] = $row['slot_time'];
    }

    if (empty($slots)) {
        echo "<option value=''>No slots available</option>";
    } else {
        foreach ($slots as $slot) {
            echo "<option value='$slot'>$slot</option>";
        }
    }
}
?>
