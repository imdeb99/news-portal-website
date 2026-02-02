<?php
include 'includes/db.php';

// Fetch Settings
$site_settings = [];
$s_res = $conn->query("SELECT * FROM settings");
while($row = $s_res->fetch_assoc()) {
    $site_settings[$row['setting_key']] = $row['setting_value'];
}

date_default_timezone_set('Asia/Dhaka');
function en2bn($number) {
    $bn_digits = array('০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯');
    $en_digits = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9');
    return str_replace($en_digits, $bn_digits, $number);
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($site_settings['site_title']) ? $site_settings['site_title'] : 'আজকালের খবর'; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<!-- Sidebar Navigation -->
<div class="mobile-overlay" onclick="toggleSidebar()"></div>
<div class="mobile-sidebar" id="mobileSidebar">
    <div class="mobile-sidebar-header">
        <h3>মেনু</h3>
        <div class="close-sidebar" onclick="toggleSidebar()"><i class="fas fa-times"></i></div>
    </div>
    <ul class="mobile-nav-links">
        <li><a href="index.php">প্রচ্ছদ</a></li>
        <li><a href="news.php?type=latest">সর্বশেষ</a></li>
        <?php
        // Fetch all categories for sidebar
        $all_cats = $conn->query("SELECT * FROM categories WHERE status=1");
        while($ac = $all_cats->fetch_assoc()) {
            echo "<li><a href='category.php?id=".$ac['id']."'>".$ac['name']."</a></li>";
        }
        ?>
        <li><a href="epaper.php">ই-পেপার</a></li>
    </ul>
</div>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="left-tools">
            <span style="cursor: pointer;" onclick="toggleSidebar()">
                <i class="fas fa-bars me-2"></i> মেনু
            </span> &nbsp; | &nbsp; 
            <span style="cursor: pointer;" onclick="toggleSearch()">
                <i class="fas fa-search"></i>
            </span>
            <div id="search-box" style="display: none; position: absolute; top: 40px; left: 15px; background: #fff; padding: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 1001; border: 1px solid #ddd; border-radius: 4px;">
                <form action="search.php" method="GET" class="d-flex">
                    <input type="text" name="q" placeholder="খবর খুঁজুন..." style="padding: 5px; border: 1px solid #ccc; border-radius: 3px; outline: none;">
                    <button type="submit" style="padding: 5px 10px; background: #d32f2f; color: #fff; border: none; border-radius: 3px; margin-left: 5px; cursor: pointer;">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="date-display">
            <?php echo en2bn(date('l, d F Y')); ?>
        </div>
        <div class="social-icons">
            <button class="theme-toggle" onclick="toggleTheme()" title="Dark/Light Mode">
                <i class="fas fa-moon"></i>
            </button>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            <a href="epaper.php" class="btn-epaper" style="margin-left:10px; padding: 2px 8px; background: #fff; color: #333; text-decoration: none; border-radius: 3px; font-size: 13px; font-weight: bold;">ই-পেপার</a>
        </div>
    </div>
</div>

<!-- Logo Area -->
<div class="logo-area">
    <div class="container">
        <div class="logo">
            <a href="index.php">
                <h1><?php echo isset($site_settings['site_title']) ? $site_settings['site_title'] : 'আজকালের খবর'; ?></h1>
            </a>
        </div>
    </div>
</div>

<!-- Navigation -->
<nav class="main-nav">
    <div class="container">
        <ul>
            <li><a href="index.php">প্রচ্ছদ</a></li>
            <li><a href="#" style="color:red;"><i class="fas fa-circle" style="font-size: 8px; vertical-align: middle;"></i> সর্বশেষ</a></li>
            <?php
            $cats = $conn->query("SELECT * FROM categories WHERE status=1 LIMIT 9");
            while($c = $cats->fetch_assoc()) {
                echo "<li><a href='category.php?id=".$c['id']."'>".$c['name']."</a></li>";
            }
            ?>
            <li><a href="videos.php">ভিডিও</a></li>
            <li><a href="#"><i class="fas fa-bars"></i> সব</a></li>
        </ul>
    </div>
</nav>

<div class="container">
    <!-- Breaking/Ticker -->
    <div class="breaking-section">
        <div class="ticker-label">সর্বশেষ</div>
        <div class="ticker-content">
            <marquee onmouseover="this.stop();" onmouseout="this.start();" scrollamount="4">
                <?php
                $breaking = $conn->query("SELECT title FROM news WHERE is_breaking=1 ORDER BY id DESC LIMIT 5");
                if($breaking->num_rows > 0) {
                    while($b = $breaking->fetch_assoc()) {
                        echo "<span style='margin-right: 30px;'>⏺ " . $b['title'] . "</span>";
                    }
                } else {
                    echo "আজকের তাজা খবর...";
                }
                ?>
            </marquee>
        </div>
    </div>

    <!-- Trending Tags -->
    <div class="trending-tags">
        <span class="trending-label">ট্রেন্ডিং:</span>
        <a href="#" class="tag-item">ফিলিস্তিন</a>
        <a href="#" class="tag-item">দ্রব্যমূল্য</a>
        <a href="#" class="tag-item">মুদ্রাস্ফীতি</a>
        <a href="#" class="tag-item">ডেঙ্গু</a>
        <a href="#" class="tag-item">আবহাওয়া</a>
    </div>
</div>
