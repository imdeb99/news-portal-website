<?php
require_once 'includes/db.php';

$sql = "CREATE TABLE IF NOT EXISTS epaper_pages (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    publish_date DATE NOT NULL,
    page_number INT(11) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'epaper_pages' created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}
?>