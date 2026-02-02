<?php include 'includes/header.php'; ?>

<div class="container main-content-wrapper" style="display: block;">
    
    <?php
    // Get Video ID to play or latest
    $play_id = isset($_GET['id']) ? $_GET['id'] : null;
    $main_video = null;

    if ($play_id) {
        $sql = "SELECT * FROM videos WHERE id = $play_id";
    } else {
        $sql = "SELECT * FROM videos ORDER BY id DESC LIMIT 1";
    }
    
    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        $main_video = $res->fetch_assoc();
    }
    ?>

    <!-- Main Player Section -->
    <?php if ($main_video): ?>
    <div class="main-video-section mb-4">
        <div class="ratio ratio-16x9">
            <iframe src="<?php echo $main_video['video_url']; ?>?autoplay=1" title="YouTube video" allowfullscreen></iframe>
        </div>
        <h2 class="mt-3" style="color: var(--text-color); font-weight: bold;"><?php echo $main_video['title']; ?></h2>
        <div class="text-muted"><i class="far fa-clock"></i> <?php echo date('d M Y, h:i A', strtotime($main_video['created_at'])); ?></div>
    </div>
    <?php else: ?>
        <div class="alert alert-info">কোনো ভিডিও পাওয়া যায়নি।</div>
    <?php endif; ?>

    <!-- Video Grid -->
    <div class="video-grid-section">
        <h3 class="section-title mb-3" style="border-bottom: 2px solid var(--primary-color); padding-bottom: 5px;">আরও ভিডিও</h3>
        <div class="news-grid-3-col">
            <?php
            // Fetch videos excluding current main one
            $exclude_id = $main_video ? $main_video['id'] : 0;
            $v_sql = "SELECT * FROM videos WHERE id != $exclude_id ORDER BY id DESC LIMIT 12";
            $v_res = $conn->query($v_sql);
            
            while($v = $v_res->fetch_assoc()):
            ?>
            <div class="grid-news-card video-card">
                <a href="videos.php?id=<?php echo $v['id']; ?>" style="position: relative; display: block;">
                    <img src="<?php echo $v['thumbnail']; ?>" alt="<?php echo $v['title']; ?>" style="width: 100%; height: 180px; object-fit: cover;">
                    <div class="play-icon-overlay" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: #fff; font-size: 40px; text-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                        <i class="fas fa-play-circle"></i>
                    </div>
                </a>
                <h3 class="mt-2"><a href="videos.php?id=<?php echo $v['id']; ?>"><?php echo $v['title']; ?></a></h3>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>