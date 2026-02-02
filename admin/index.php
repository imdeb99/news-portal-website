<?php include 'includes/header.php'; ?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">মোট খবর</h5>
                <?php
                $sql = "SELECT count(*) as total FROM news";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                echo "<h2 class='card-text'>" . $row['total'] . "</h2>";
                ?>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">ক্যাটাগরি</h5>
                <?php
                $sql = "SELECT count(*) as total FROM categories";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                echo "<h2 class='card-text'>" . $row['total'] . "</h2>";
                ?>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">মোট ভিউ</h5>
                <?php
                $sql = "SELECT sum(views) as total FROM news";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                echo "<h2 class='card-text'>" . ($row['total'] ? $row['total'] : 0) . "</h2>";
                ?>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        সাম্প্রতিক খবর
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>শিরোনাম</th>
                    <th>ক্যাটাগরি</th>
                    <th>তারিখ</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT news.*, categories.name as cat_name FROM news 
                        LEFT JOIN categories ON news.category_id = categories.id 
                        ORDER BY news.id DESC LIMIT 5";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>". substr($row['title'], 0, 50) ."..</td>
                            <td>". $row['cat_name'] ."</td>
                            <td>". date('d M Y', strtotime($row['created_at'])) ."</td>
                            <td>
                                <a href='news_edit.php?id=".$row['id']."' class='btn btn-sm btn-info'>Edit</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>কোনো খবর পাওয়া যায়নি</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
