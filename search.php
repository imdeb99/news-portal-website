<?php include 'includes/header.php'; ?>

<div class="container main-content-wrapper">
    <div class="left-content" style="width: 100%;">
        
        <?php
        $search_query = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
        
        if($search_query) {
            echo '<h2 class="section-title mb-4">অনুসন্ধান ফলাফল: "' . htmlspecialchars($search_query) . '"</h2>';
            
            // Search in title and content
            $sql = "SELECT news.*, categories.name as cat_name FROM news 
                    LEFT JOIN categories ON news.category_id = categories.id 
                    WHERE news.title LIKE '%$search_query%' OR news.content LIKE '%$search_query%' 
                    ORDER BY news.id DESC";
            
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                echo '<div class="news-grid-3-col">';
                while($news = $result->fetch_assoc()):
                    $img = $news['image'] ? $news['image'] : "https://via.placeholder.com/400x250";
                ?>
                <div class="grid-news-card">
                    <a href="news.php?id=<?php echo $news['id']; ?>">
                        <img src="<?php echo $img; ?>" alt="<?php echo $news['title']; ?>">
                        <h3><?php echo $news['title']; ?></h3>
                    </a>
                    <div class="meta-info">
                        <span class="badge bg-danger text-white p-1" style="font-size: 12px;"><?php echo $news['cat_name']; ?></span>
                        <span class="text-muted ms-2" style="font-size: 12px;"><i class="far fa-clock"></i> <?php echo date('d M Y', strtotime($news['created_at'])); ?></span>
                    </div>
                </div>
                <?php 
                endwhile;
                echo '</div>';
            } else {
                echo '<div class="alert alert-warning">আপনার অনুসন্ধানের সাথে কোনো খবর পাওয়া যায়নি।</div>';
            }
        } else {
            echo '<div class="alert alert-info">অনুগ্রহ করে কিছু লিখে অনুসন্ধান করুন।</div>';
        }
        ?>
        
    </div>
</div>

<?php include 'includes/footer.php'; ?>