<?php
$servername = "localhost"; 
$username = "root";
$password = ""; 
$dbname = "tanics"; 

//connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Checking 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>