<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include '../includes/db.php';
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Ajkaler Khobor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: #fff;
            position: fixed;
            width: 250px;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #495057;
            color: #fff;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-white mb-4">আজকালের খবর</h4>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt me-2"></i> ড্যাশবোর্ড
            </a>
        </li>
        <li>
            <a href="news_add.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'news_add.php' ? 'active' : ''; ?>">
                <i class="fas fa-plus-circle me-2"></i> খবর যোগ করুন
            </a>
        </li>
        <li>
            <a href="news_list.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'news_list.php' ? 'active' : ''; ?>">
                <i class="fas fa-list me-2"></i> সকল খবর
            </a>
        </li>
        <li>
            <a href="category_list.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'category_list.php' ? 'active' : ''; ?>">
                <i class="fas fa-tags me-2"></i> ক্যাটাগরি
            </a>
        </li>
        <li>
            <a href="epaper_list.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'epaper_list.php' || basename($_SERVER['PHP_SELF']) == 'epaper_add.php') ? 'active' : ''; ?>">
                <i class="fas fa-newspaper me-2"></i> ই-পেপার
            </a>
        </li>
        <li>
            <a href="video_list.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'video_list.php' || basename($_SERVER['PHP_SELF']) == 'video_add.php') ? 'active' : ''; ?>">
                <i class="fas fa-video me-2"></i> ভিডিও গ্যালারি
            </a>
        </li>
        <li>
            <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                <i class="fas fa-cogs me-2"></i> সেটিংস
            </a>
        </li>
        <li>
            <a href="logout.php" class="text-danger mt-3">
                <i class="fas fa-sign-out-alt me-2"></i> লগআউট
            </a>
        </li>
    </ul>
</div>

<div class="main-content">
    <nav class="navbar navbar-light bg-light mb-4 rounded shadow-sm">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">স্বাগতম, <?php echo $_SESSION['username']; ?></span>
            <a href="../index.php" target="_blank" class="btn btn-outline-primary btn-sm">সাইট ভিজিট করুন</a>
        </div>
    </nav>
