<?php include 'includes/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">ভিডিও তালিকা</h1>
    <a href="video_add.php" class="btn btn-primary"><i class="fas fa-plus"></i> নতুন ভিডিও যোগ করুন</a>
</div>

<?php
// Delete Action
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $del_sql = "DELETE FROM videos WHERE id = ?";
    $stmt = $conn->prepare($del_sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo "<div class='alert alert-success'>ভিডিও মুছে ফেলা হয়েছে।</div>";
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
                    <th>থাম্বনেইল</th>
                    <th>শিরোনাম</th>
                    <th>লিংক</th>
                    <th>তারিখ</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM videos ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td><img src='".$row['thumbnail']."' width='100' alt='Thumb'></td>
                            <td>". $row['title'] ."</td>
                            <td><a href='".$row['video_url']."' target='_blank'>Link</a></td>
                            <td>". date('d M Y', strtotime($row['created_at'])) ."</td>
                            <td>
                                <a href='video_list.php?delete_id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"আপনি কি নিশ্চিত?\")'><i class='fas fa-trash'></i> মুছে ফেলুন</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>কোনো ভিডিও পাওয়া যায়নি</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>