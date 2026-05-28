<?php
$servername = "localhost";
$username = "root"; // Change if using different username
$password = ""; // Change if password is set
$database = "travel_agency";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
