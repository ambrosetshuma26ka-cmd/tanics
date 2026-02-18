<?php
include('includes/db_connection.php');
include('mailer.php'); // Include the mailer

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $meetingType = $_POST['meeting_type'];
    $appointmentDate = $_POST['appointment_date'];
    $appointmentTime = $_POST['appointment_time'];
    $location = ($meetingType == 'Face-to-Face') ? trim($_POST['location']) : null;

    // Check if the slot is already booked
    $checkSlot = $conn->prepare("SELECT id FROM appointments WHERE appointment_date = ? AND appointment_time = ? AND status = 'Booked'");
    $checkSlot->bind_param("ss", $appointmentDate, $appointmentTime);
    $checkSlot->execute();
    $checkSlot->store_result();

    if ($checkSlot->num_rows > 0) {
        echo "<script>alert('This slot is already booked. Please choose another time.'); window.location.href='appointments.php';</script>";
        exit();
    }

    // Insert the appointment into the database
    $stmt = $conn->prepare("INSERT INTO appointments (user_name, email, meeting_type, meeting_location, appointment_date, appointment_time, status) 
                            VALUES (?, ?, ?, ?, ?, ?, 'Booked')");
    $stmt->bind_param("ssssss", $name, $email, $meetingType, $location, $appointmentDate, $appointmentTime);

    if ($stmt->execute()) {
        // Send email notification to admin
        $adminEmail = "KondwaniTshuma@gmail.com";
        $subject = "New Appointment Booked - $appointmentDate";
        sendEmail($adminEmail, $subject, $name, $email, $meetingType, $appointmentDate, $appointmentTime, $location);

        echo "<script>alert('Appointment booked successfully. An email has been sent to the admin.'); window.location.href='appointments.php';</script>";
    } else {
        echo "<script>alert('Failed to book the appointment. Please try again.'); window.location.href='appointments.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
