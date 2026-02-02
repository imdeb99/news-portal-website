<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">নতুন ভিডিও যোগ করুন</h1>
    <a href="video_list.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> ফিরে যান</a>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $video_url = $conn->real_escape_string($_POST['video_url']);
    
    // Extract YouTube ID
    $video_id = '';
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video_url, $matches)) {
        $video_id = $matches[1];
    }
    
    // Generate Thumbnail
    $thumbnail = "https://img.youtube.com/vi/$video_id/mqdefault.jpg";
    
    if ($video_id) {
        $embed_url = "https://www.youtube.com/embed/" . $video_id;
        
        $sql = "INSERT INTO videos (title, video_url, thumbnail) VALUES ('$title', '$embed_url', '$thumbnail')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<div class='alert alert-success'>ভিডিও সফলভাবে যোগ করা হয়েছে।</div>";
        } else {
            echo "<div class='alert alert-danger'>ত্রুটি: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>সঠিক ইউটিউব লিংক প্রদান করুন।</div>";
    }
}
?>

<div class="card">
    <div class="card-body">
        <form action="" method="POST">
            <div class="mb-3">
                <label for="title" class="form-label">ভিডিও শিরোনাম</label>
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            
            <div class="mb-3">
                <label for="video_url" class="form-label">ইউটিউব ভিডিও লিংক</label>
                <input type="url" class="form-control" id="video_url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required>
                <div class="form-text">ইউটিউব ভিডিওর সম্পূর্ণ লিংকটি দিন। থাম্বনেইল স্বয়ংক্রিয়ভাবে জেনারেট হবে।</div>
            </div>
            
            <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>