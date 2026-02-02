<?php include 'includes/header.php'; ?>

<?php
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    // Update Views
    $conn->query("UPDATE news SET views = views + 1 WHERE id=$id");
    
    $sql = "SELECT news.*, categories.name as cat_name FROM news 
            LEFT JOIN categories ON news.category_id = categories.id 
            WHERE news.id=$id";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0) {
        $news = $result->fetch_assoc();
    } else {
        echo "<div class='container'><h3>খবরটি পাওয়া যায়নি</h3></div>";
        include 'includes/footer.php';
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<div class="container">
    <div class="main-content">
        <div class="content-area" style="background: #fff; padding: 20px; border: 1px solid #ddd;">
            <h1><?php echo $news['title']; ?></h1>
            <div class="text-muted mb-3">
                <small>ক্যাটাগরি: <?php echo $news['cat_name']; ?> | প্রকাশ: <?php echo date('d M Y', strtotime($news['created_at'])); ?></small>
            </div>
            
            <?php if($news['image']): ?>
                <img src="<?php echo $news['image']; ?>" style="width: 100%; max-height: 500px; object-fit: cover; margin-bottom: 20px;">
            <?php endif; ?>
            
            <div class="news-content" style="font-size: 18px; line-height: 1.8;">
                <?php echo nl2br($news['content']); ?>
            </div>
        </div>
        
        <div class="sidebar">
            <div class="sidebar-widget">
                <h3 class="section-title">আরও খবর</h3>
                <?php 
                $related = $conn->query("SELECT * FROM news WHERE category_id=".$news['category_id']." AND id != $id LIMIT 5");
                while($r = $related->fetch_assoc()):
                    $img = $r['image'] ? $r['image'] : "https://via.placeholder.com/100x80";
                ?>
                <div class="side-news-item">
                    <img src="<?php echo $img; ?>" alt="Thumb">
                    <div>
                        <a href="news.php?id=<?php echo $r['id']; ?>"><h4><?php echo $r['title']; ?></h4></a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
