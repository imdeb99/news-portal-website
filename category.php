<?php include 'includes/header.php'; ?>

<?php
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $cat_res = $conn->query("SELECT * FROM categories WHERE id=$id");
    if($cat_res->num_rows > 0) {
        $category = $cat_res->fetch_assoc();
    } else {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<div class="container">
    <div class="section-title" style="margin-top: 20px;">
        <h2><?php echo $category['name']; ?></h2>
    </div>
    
    <div class="news-grid" style="margin-top: 20px;">
        <?php 
        $sql = "SELECT * FROM news WHERE category_id=$id ORDER BY id DESC";
        $result = $conn->query($sql);
        
        if($result->num_rows > 0) {
            while($news = $result->fetch_assoc()):
                $img = $news['image'] ? $news['image'] : "https://via.placeholder.com/400x250";
        ?>
        <div class="news-card">
            <a href="news.php?id=<?php echo $news['id']; ?>">
                <img src="<?php echo $img; ?>" alt="News">
                <h3><?php echo $news['title']; ?></h3>
            </a>
        </div>
        <?php 
            endwhile; 
        } else {
            echo "<p>এই ক্যাটাগরিতে কোনো খবর নেই।</p>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
