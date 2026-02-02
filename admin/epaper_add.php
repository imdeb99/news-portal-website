<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">নতুন ই-পেপার যোগ করুন</h1>
    <a href="epaper_list.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> ফিরে যান</a>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $publish_date = $_POST['publish_date'];
    $uploaded_files = $_FILES['pages'];
    
    // Check if date already exists
    $check_sql = "SELECT id FROM epaper_pages WHERE publish_date = '$publish_date'";
    $check_res = $conn->query($check_sql);
    
    if ($check_res->num_rows > 0) {
        echo "<div class='alert alert-warning'>এই তারিখের ই-পেপার ইতিমধ্যে আপলোড করা হয়েছে। অনুগ্রহ করে আগেরটি মুছে নতুন করে আপলোড করুন।</div>";
    } else {
        $success_count = 0;
        $error_count = 0;
        
        $total_files = count($uploaded_files['name']);
        
        for ($i = 0; $i < $total_files; $i++) {
            $file_name = $uploaded_files['name'][$i];
            $file_tmp = $uploaded_files['tmp_name'][$i];
            $file_error = $uploaded_files['error'][$i];
            
            if ($file_error === 0) {
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed = array('jpg', 'jpeg', 'png');
                
                if (in_array($file_ext, $allowed)) {
                    // Generate unique name: date_page.jpg
                    // Note: We are trusting the upload order as page order. 
                    // To be more precise, user should name files 1.jpg, 2.jpg etc.
                    // Or we can just use the loop index + 1 as page number.
                    $page_number = $i + 1;
                    $new_file_name = "epaper_" . $publish_date . "_p" . $page_number . "." . $file_ext;
                    $upload_dest = "../uploads/epaper/" . $new_file_name;
                    $db_path = "uploads/epaper/" . $new_file_name;
                    
                    if (move_uploaded_file($file_tmp, $upload_dest)) {
                        $sql = "INSERT INTO epaper_pages (publish_date, page_number, image_path) VALUES (?, ?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("sis", $publish_date, $page_number, $db_path);
                        
                        if ($stmt->execute()) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    } else {
                        $error_count++;
                    }
                } else {
                    $error_count++; // Invalid file type
                }
            }
        }
        
        if ($success_count > 0) {
            echo "<div class='alert alert-success'>$success_count টি পৃষ্ঠা সফলভাবে আপলোড করা হয়েছে।</div>";
        }
        if ($error_count > 0) {
            echo "<div class='alert alert-danger'>$error_count টি পৃষ্ঠা আপলোড করা যায়নি।</div>";
        }
    }
}
?>

<div class="card">
    <div class="card-body">
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="publish_date" class="form-label">প্রকাশের তারিখ</label>
                <input type="date" class="form-control" id="publish_date" name="publish_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="pages" class="form-label">ই-পেপারের পৃষ্ঠা (একাধিক ছবি সিলেক্ট করুন)</label>
                <input type="file" class="form-control" id="pages" name="pages[]" multiple required accept="image/*">
                <div class="form-text">ধারাবাহিকভাবে পৃষ্ঠাগুলো সিলেক্ট করুন (যেমন: Page 1, Page 2...)। শুধুমাত্র JPG, JPEG, PNG ফরম্যাট গ্রহণযোগ্য।</div>
            </div>
            
            <button type="submit" class="btn btn-primary">আপলোড করুন</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>