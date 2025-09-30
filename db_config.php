<?php
// Database connection settings
$servername = "localhost";   // Default for XAMPP
$username   = "root";        // Default for XAMPP
$password   = "";            // Empty password by default
$database   = "techskills_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
