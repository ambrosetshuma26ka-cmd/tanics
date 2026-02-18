<?php
include 'includes/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $project_id = $_POST['project_id'];
    $title = $_POST['title'];
    $budget = $_POST['budget'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $client_id = $_POST['client_id'];

    if ($project_id) {
        $stmt = $conn->prepare("UPDATE projects SET title=?, budget=?, start_date=?, end_date=?, client_id=? WHERE id=?");
        $stmt->bind_param("sdssii", $title, $budget, $start_date, $end_date, $client_id, $project_id);
    } else {
        $stmt = $conn->prepare("INSERT INTO projects (title, budget, start_date, end_date, client_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdssi", $title, $budget, $start_date, $end_date, $client_id);
    }

    $stmt->execute();
    header("Location: manage_homepage.php");
    exit();
}
?>
