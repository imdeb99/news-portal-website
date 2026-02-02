<?php include 'includes/header.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach($_POST as $key => $value) {
        $key = $conn->real_escape_string($key);
        $value = $conn->real_escape_string($value);
        
        // Check if exists
        $check = $conn->query("SELECT * FROM settings WHERE setting_key='$key'");
        if($check->num_rows > 0) {
            $conn->query("UPDATE settings SET setting_value='$value' WHERE setting_key='$key'");
        } else {
            $conn->query("INSERT INTO settings (setting_key, setting_value) VALUES ('$key', '$value')");
        }
    }
    echo "<div class='alert alert-success'>সেটিংস আপডেট হয়েছে</div>";
}

// Fetch current settings
$settings = [];
$result = $conn->query("SELECT * FROM settings");
while($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div class="card">
    <div class="card-header">সাইট সেটিংস</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>সাইটের নাম (Title)</label>
                <input type="text" name="site_title" class="form-control" value="<?php echo isset($settings['site_title']) ? $settings['site_title'] : ''; ?>">
            </div>
            <div class="mb-3">
                <label>ফুটার টেক্সট</label>
                <input type="text" name="footer_text" class="form-control" value="<?php echo isset($settings['footer_text']) ? $settings['footer_text'] : ''; ?>">
            </div>
            <div class="mb-3">
                <label>যোগাযোগ ইমেইল</label>
                <input type="email" name="contact_email" class="form-control" value="<?php echo isset($settings['contact_email']) ? $settings['contact_email'] : ''; ?>">
            </div>
            <div class="mb-3">
                <label>যোগাযোগ ফোন</label>
                <input type="text" name="contact_phone" class="form-control" value="<?php echo isset($settings['contact_phone']) ? $settings['contact_phone'] : ''; ?>">
            </div>
            <button type="submit" class="btn btn-primary">সেভ করুন</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
