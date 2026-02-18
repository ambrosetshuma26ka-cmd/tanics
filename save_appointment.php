<?php
include('includes/db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_email = $_POST['email'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    // Check if user has already booked an appointment on the same day
    $stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE email = ? AND appointment_date = ?");
    $stmt->bind_param("ss", $user_email, $appointment_date);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        die("You have already booked an appointment on this date.");
    }

    // Insert appointment
    $stmt = $conn->prepare("INSERT INTO appointments (user_name, email, meeting_type, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?, 'Booked')");
    $stmt->bind_param("sssss", $_POST['user_name'], $user_email, $_POST['meeting_type'], $appointment_date, $appointment_time);

    if ($stmt->execute()) {
        echo "Appointment booked successfully!";
    } else {
        echo "Error booking appointment.";
    }
}

header("Location: appointment_page.php");
exit;
?>
