<?php
include('includes/db_connection.php');
include('mail-config.php'); // Import PHPMailer config

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['zoom_link'])) {
    $appointmentId = intval($_POST['id']);
    $zoomLink = $_POST['zoom_link'];

    // Fetch appointment details
    $query = "SELECT user_name, email, meeting_type, meeting_location, appointment_date, appointment_time FROM appointments WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $appointmentId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $appointment = $result->fetch_assoc();
        $userName = $appointment['user_name'];
        $email = $appointment['email'];
        $date = $appointment['appointment_date'];
        $time = $appointment['appointment_time'];
        $meetingType = $appointment['meeting_type'];
        $location = !empty($appointment['meeting_location']) ? $appointment['meeting_location'] : 'Zoom';

        // Update Zoom link and meeting location in the database
        $updateQuery = "UPDATE appointments SET zoom_link = ?, meeting_location = ? WHERE id = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("ssi", $zoomLink, $location, $appointmentId);
        $updateStmt->execute();

        // Prepare email content
        $emailData = [
            'date' => $date,
            'time' => $time,
            'type' => $meetingType,
            'location' => $location,
            'zoom_link' => $zoomLink
        ];

        // Send email
        sendEmail($email, "Your Appointment Details", $emailData);

        echo "Zoom link sent successfully!";
    } else {
        echo "Appointment not found.";
    }
} else {
    echo "Invalid request.";
}
?>
