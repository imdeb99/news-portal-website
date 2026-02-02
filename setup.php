<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS ajkalerkhobor_db";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

// Select Database
$conn->select_db("ajkalerkhobor_db");
$conn->set_charset("utf8mb4");

// Users Table (Admin)
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(50),
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'users' created successfully<br>";
} else {
    echo "Error creating table users: " . $conn->error . "<br>";
}

// Create default admin user if not exists
// Password: admin123 (hashed)
$password = password_hash("admin123", PASSWORD_DEFAULT);
$check_admin = "SELECT * FROM users WHERE username='admin'";
$result = $conn->query($check_admin);
if ($result->num_rows == 0) {
    $sql = "INSERT INTO users (username, password, email) VALUES ('admin', '$password', 'admin@example.com')";
    if ($conn->query($sql) === TRUE) {
        echo "Default admin user created (User: admin, Pass: admin123)<br>";
    }
}

// Categories Table
$sql = "CREATE TABLE IF NOT EXISTS categories (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    status INT(1) DEFAULT 1
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'categories' created successfully<br>";
}

// Insert Default Categories
$cats = ['জাতীয়', 'রাজনীতি', 'সারাদেশ', 'খেলাধুলা', 'বিনোদন', 'আন্তর্জাতিক', 'অর্থনীতি', 'মতামত', 'ভিডিও'];
foreach($cats as $cat) {
    $slug = str_replace(' ', '-', $cat); // Simple slug (not perfect for bangla but workable)
    $check = "SELECT * FROM categories WHERE name='$cat'";
    if ($conn->query($check)->num_rows == 0) {
        $conn->query("INSERT INTO categories (name, slug) VALUES ('$cat', '$slug')");
    }
}
echo "Default categories inserted<br>";

// News Table
$sql = "CREATE TABLE IF NOT EXISTS news (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    category_id INT(6),
    image VARCHAR(255),
    is_breaking INT(1) DEFAULT 0,
    is_featured INT(1) DEFAULT 0,
    views INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'news' created successfully<br>";
}

// Settings Table
$sql = "CREATE TABLE IF NOT EXISTS settings (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL,
    setting_value TEXT
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'settings' created successfully<br>";
}

// Insert Default Settings
$settings = [
    'site_title' => 'আজকালের খবর',
    'footer_text' => '© ২০২৬ আজকালের খবর | সর্বস্বত্ব সংরক্ষিত',
    'contact_email' => 'info@ajkalerkhobor.net',
    'contact_phone' => '+৮৮০ ১৭১১-০০০০০০'
];

foreach($settings as $key => $val) {
    $check = "SELECT * FROM settings WHERE setting_key='$key'";
    if ($conn->query($check)->num_rows == 0) {
        $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$val')");
    }
}

$conn->close();
echo "<h3>Setup Completed! Delete this file later.</h3>";
?>
