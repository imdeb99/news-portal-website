<?php include 'includes/header.php'; ?>

<?php
// Handle Add Category
if (isset($_POST['add_category'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $slug = strtolower(str_replace(' ', '-', $name)); // Simple slug
    
    $sql = "INSERT INTO categories (name, slug) VALUES ('$name', '$slug')";
    if ($conn->query($sql)) {
        echo "<div class='alert alert-success'>ক্যাটাগরি যোগ হয়েছে</div>";
    } else {
        echo "<div class='alert alert-danger'>ত্রুটি: " . $conn->error . "</div>";
    }
}

// Handle Delete
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM categories WHERE id=$id");
    echo "<script>window.location.href='category_list.php';</script>";
}
?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">নতুন ক্যাটাগরি</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label>নাম</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button type="submit" name="add_category" class="btn btn-primary">যোগ করুন</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">সকল ক্যাটাগরি</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>নাম</th>
                            <th>স্লাগ</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>".$row['id']."</td>
                                <td>".$row['name']."</td>
                                <td>".$row['slug']."</td>
                                <td>
                                    <a href='category_list.php?delete_id=".$row['id']."' class='btn btn-sm btn-danger' onclick='return confirm(\"মুছে ফেলতে চান?\")'>Delete</a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
