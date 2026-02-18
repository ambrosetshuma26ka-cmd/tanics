<?php
$servername = "localhost"; 
$username = "tanicsco_tanics";
$password = "Mabhonzo@1910"; 
$dbname = "tanicsco_tanics"; 

//connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Checking 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>