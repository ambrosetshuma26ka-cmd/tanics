<?php
include 'includes/db_connection.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';

if ($email) {
    $stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
    $stmt->bind_param("s", $email);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false]);
}
?>
