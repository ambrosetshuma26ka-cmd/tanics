<?php
include('includes/db_connection.php');

if (!isset($_GET['type']) || !isset($_GET['id'])) {
    die("Invalid request.");
}

$type = $_GET['type'];
$id = intval($_GET['id']); // Ensure ID is an integer

// Determine the table
switch ($type) {
    case 'homepage_content':
        $table = 'homepage_content';
        break;
    case 'video':
        $table = 'video';
        break;
    case 'project':
        $table = 'projects';
        break;
    case 'client':
        $table = 'clients';
        break;
    default:
        die("Invalid type.");
}

// Delete the entry
$sql = "DELETE FROM $table WHERE id=$id";
if (mysqli_query($conn, $sql)) {
    header("Location: manage_homepage.php?tab=$type&success=deleted");
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}

?>
