<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ajkalerkhobor_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If database doesn't exist, we might be running this before setup
    // So we suppress error here or handle it gracefully in the app
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for Bengali support
$conn->set_charset("utf8mb4");
?>
