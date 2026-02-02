<?php
require_once 'includes/db.php';

$sql = "CREATE TABLE IF NOT EXISTS videos (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    video_type VARCHAR(20) DEFAULT 'youtube',
    video_url TEXT NOT NULL,
    thumbnail VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'videos' created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}
?>