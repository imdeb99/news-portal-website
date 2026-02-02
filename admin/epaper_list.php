<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ই-পেপার তালিকা</h1>
    <a href="epaper_add.php" class="btn btn-primary"><i class="fas fa-plus"></i> নতুন ই-পেপার যোগ করুন</a>
</div>

<?php
// Delete Action
if (isset($_GET['delete_date'])) {
    $date = $_GET['delete_date'];
    
    // Get image paths to delete files
    $sql = "SELECT image_path FROM epaper_pages WHERE publish_date = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while($row = $result->fetch_assoc()) {
        if(file_exists("../" . $row['image_path'])) {
            unlink("../" . $row['image_path']);
        }
    }
    
    // Delete from DB
    $del_sql = "DELETE FROM epaper_pages WHERE publish_date = ?";
    $del_stmt = $conn->prepare($del_sql);
    $del_stmt->bind_param("s", $date);
    
    if ($del_stmt->execute()) {
        echo "<div class='alert alert-success'>ই-পেপার মুছে ফেলা হয়েছে।</div>";
    } else {
        echo "<div class='alert alert-danger'>ত্রুটি: " . $conn->error . "</div>";
    }
}
?>

<div class="card">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>তারিখ</th>
                    <th>মোট পৃষ্ঠা</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT publish_date, COUNT(*) as total_pages FROM epaper_pages GROUP BY publish_date ORDER BY publish_date DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>". date('d M Y', strtotime($row['publish_date'])) ."</td>
                            <td>". $row['total_pages'] ."</td>
                            <td>
                                <a href='../epaper.php?date=".$row['publish_date']."' target='_blank' class='btn btn-sm btn-info'><i class='fas fa-eye'></i> দেখুন</a>
                                <a href='epaper_list.php?delete_date=".$row['publish_date']."' class='btn btn-sm btn-danger' onclick='return confirm(\"আপনি কি নিশ্চিত?\")'><i class='fas fa-trash'></i> মুছে ফেলুন</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='text-center'>কোনো ই-পেপার পাওয়া যায়নি</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>