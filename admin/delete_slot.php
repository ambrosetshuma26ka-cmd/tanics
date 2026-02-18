<?php
include('includes/db_connection.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete_query = "DELETE FROM slots WHERE id = '$id'";
    if ($conn->query($delete_query)) {
        echo "Slot deleted successfully.";
    } else {
        echo "Error deleting slot.";
    }
}
?>
