<?php include 'includes/header.php'; ?>

<?php
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $category_id = $_POST['category_id'];
    $is_breaking = isset($_POST['is_breaking']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    // Slug creation (simple)
    $slug = strtolower(str_replace(' ', '-', $title));
    $slug = preg_replace('/[^A-Za-z0-9\-]/', '', $slug); // Only basic chars for now, might need better logic for Bangla
    // Fallback for Bangla slug if empty (using timestamp)
    if(empty($slug)) $slug = time();

    // Image Upload
    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = "uploads/" . $filename;
        }
    }

    $sql = "INSERT INTO news (title, slug, content, category_id, image, is_breaking, is_featured) 
            VALUES ('$title', '$slug', '$content', '$category_id', '$image', '$is_breaking', '$is_featured')";

    if ($conn->query($sql) === TRUE) {
        $msg = "<div class='alert alert-success'>খবর সফলভাবে যোগ করা হয়েছে!</div>";
    } else {
        $msg = "<div class='alert alert-danger'>ত্রুটি: " . $conn->error . "</div>";
    }
}
?>

<div class="card">
    <div class="card-header">
        নতুন খবর যোগ করুন
    </div>
    <div class="card-body">
        <?php echo $msg; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">শিরোনাম</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ক্যাটাগরি</label>
                <select name="category_id" class="form-control" required>
                    <option value="">বাছাই করুন</option>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories");
                    while($c = $cats->fetch_assoc()){
                        echo "<option value='".$c['id']."'>".$c['name']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">বিস্তারিত খবর</label>
                <textarea name="content" class="form-control" rows="10" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">ছবি</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_breaking" id="breaking">
                <label class="form-check-label" for="breaking">ব্রেকিং নিউজ</label>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_featured" id="featured">
                <label class="form-check-label" for="featured">ফিচারড নিউজ (Lead News)</label>
            </div>

            <button type="submit" class="btn btn-primary">সাবমিট</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
