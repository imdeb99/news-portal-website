<?php include 'includes/header.php'; ?>

<?php
// Get requested date or latest date
$date = isset($_GET['date']) ? $_GET['date'] : null;

if (!$date) {
    $sql_latest = "SELECT MAX(publish_date) as latest_date FROM epaper_pages";
    $res_latest = $conn->query($sql_latest);
    $row_latest = $res_latest->fetch_assoc();
    $date = $row_latest['latest_date'];
}

// Fetch pages for the date
$pages = [];
if ($date) {
    $sql = "SELECT * FROM epaper_pages WHERE publish_date = ? ORDER BY page_number ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        $pages[] = $row;
    }
}
?>

<style>
    .epaper-container {
        background: #f4f4f4;
        padding: 20px 0;
        min-height: 80vh;
    }
    .epaper-controls {
        background: #fff;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .main-page-view {
        text-align: center;
        margin-bottom: 20px;
    }
    .main-page-view img {
        max-width: 100%;
        height: auto;
        border: 1px solid #ddd;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .thumbnails-container {
        background: #333;
        padding: 15px;
        border-radius: 5px;
        overflow-x: auto;
        white-space: nowrap;
    }
    .thumb-item {
        display: inline-block;
        margin-right: 10px;
        cursor: pointer;
        position: relative;
    }
    .thumb-item img {
        height: 150px;
        border: 3px solid transparent;
        transition: all 0.3s;
    }
    .thumb-item img:hover, .thumb-item.active img {
        border-color: #dc3545;
        opacity: 1;
    }
    .thumb-number {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: rgba(0,0,0,0.7);
        color: #fff;
        padding: 2px 6px;
        font-size: 12px;
        border-radius: 3px;
    }
</style>

<div class="epaper-container">
    <div class="container">
        
        <!-- Controls & Date Selection -->
        <div class="epaper-controls d-flex justify-content-between align-items-center">
            <h2 class="m-0"><i class="fas fa-newspaper text-danger"></i> ই-পেপার</h2>
            <form action="" method="GET" class="d-flex align-items-center">
                <label class="me-2 fw-bold">তারিখ:</label>
                <input type="date" name="date" class="form-control me-2" value="<?php echo $date; ?>" onchange="this.form.submit()">
            </form>
        </div>

        <?php if (!empty($pages)): ?>
            
            <!-- Main Viewer -->
            <div class="main-page-view">
                <img id="mainImage" src="<?php echo $pages[0]['image_path']; ?>" alt="Page 1">
            </div>

            <!-- Thumbnails -->
            <div class="thumbnails-container">
                <?php foreach($pages as $index => $page): ?>
                <div class="thumb-item <?php echo $index === 0 ? 'active' : ''; ?>" onclick="changePage(this, '<?php echo $page['image_path']; ?>')">
                    <img src="<?php echo $page['image_path']; ?>" alt="Page <?php echo $page['page_number']; ?>">
                    <span class="thumb-number">পৃষ্ঠা <?php echo $page['page_number']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <div class="alert alert-warning text-center">
                <h4>এই তারিখের কোনো ই-পেপার পাওয়া যায়নি।</h4>
                <p>অনুগ্রহ করে অন্য তারিখ নির্বাচন করুন।</p>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
function changePage(element, imagePath) {
    // Update main image
    document.getElementById('mainImage').src = imagePath;
    
    // Update active class
    var thumbs = document.getElementsByClassName('thumb-item');
    for (var i = 0; i < thumbs.length; i++) {
        thumbs[i].classList.remove('active');
    }
    element.classList.add('active');
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?php include 'includes/footer.php'; ?>