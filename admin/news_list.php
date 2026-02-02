<?php include 'includes/header.php'; ?>

<?php
if(isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM news WHERE id=$id");
    echo "<script>window.location.href='news_list.php';</script>";
}
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>সকল খবর</span>
        <a href="news_add.php" class="btn btn-primary btn-sm">নতুন যোগ করুন</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ছবি</th>
                    <th>শিরোনাম</th>
                    <th>ক্যাটাগরি</th>
                    <th>তারিখ</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : 1;
                $limit = 10;
                $offset = ($page - 1) * $limit;

                $sql = "SELECT news.*, categories.name as cat_name FROM news 
                        LEFT JOIN categories ON news.category_id = categories.id 
                        ORDER BY news.id DESC LIMIT $offset, $limit";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $img = $row['image'] ? "../".$row['image'] : "https://via.placeholder.com/50";
                        echo "<tr>
                            <td>".$row['id']."</td>
                            <td><img src='$img' width='50'></td>
                            <td>". substr($row['title'], 0, 40) ."..</td>
                            <td>". $row['cat_name'] ."</td>
                            <td>". date('d M Y', strtotime($row['created_at'])) ."</td>
                            <td>
                                <a href='news_edit.php?id=".$row['id']."' class='btn btn-sm btn-info'>Edit</a>
                                <a href='news_list.php?delete_id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>কোনো খবর পাওয়া যায়নি</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <!-- Pagination logic could be added here -->
    </div>
</div>

<?php include 'includes/footer.php'; ?>
