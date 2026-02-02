<?php include 'includes/header.php'; ?>

<?php
if(!isset($_GET['id'])) {
    echo "<script>window.location.href='news_list.php';</script>";
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM news WHERE id=$id";
$result = $conn->query($sql);
if($result->num_rows == 0) {
    echo "News not found";
    exit();
}
$row = $result->fetch_assoc();

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $category_id = $_POST['category_id'];
    $is_breaking = isset($_POST['is_breaking']) ? 1 : 0;
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    $image_sql = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../uploads/";
        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $filename;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "uploads/" . $filename;
            $image_sql = ", image='$image_path'";
        }
    }

    $sql = "UPDATE news SET 
            title='$title', 
            content='$content', 
            category_id='$category_id',
            is_breaking='$is_breaking',
            is_featured='$is_featured'
            $image_sql
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $msg = "<div class='alert alert-success'>খবর আপডেট করা হয়েছে!</div>";
        // Refresh data
        $row = $conn->query("SELECT * FROM news WHERE id=$id")->fetch_assoc();
    } else {
        $msg = "<div class='alert alert-danger'>ত্রুটি: " . $conn->error . "</div>";
    }
}
?>

<div class="card">
    <div class="card-header">
        খবর সম্পাদনা করুন
    </div>
    <div class="card-body">
        <?php echo $msg; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">শিরোনাম</label>
                <input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ক্যাটাগরি</label>
                <select name="category_id" class="form-control" required>
                    <?php
                    $cats = $conn->query("SELECT * FROM categories");
                    while($c = $cats->fetch_assoc()){
                        $selected = ($c['id'] == $row['category_id']) ? "selected" : "";
                        echo "<option value='".$c['id']."' $selected>".$c['name']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">বিস্তারিত খবর</label>
                <textarea name="content" class="form-control" rows="10" required><?php echo $row['content']; ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">বর্তমান ছবি</label><br>
                <?php if($row['image']): ?>
                    <img src="../<?php echo $row['image']; ?>" width="150"><br>
                <?php endif; ?>
                <label class="form-label mt-2">নতুন ছবি আপলোড (ঐচ্ছিক)</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_breaking" id="breaking" <?php echo $row['is_breaking'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="breaking">ব্রেকিং নিউজ</label>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" name="is_featured" id="featured" <?php echo $row['is_featured'] ? 'checked' : ''; ?>>
                <label class="form-check-label" for="featured">ফিচারড নিউজ (Lead News)</label>
            </div>

            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
