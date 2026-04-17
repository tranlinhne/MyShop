<?php
require_once 'common.php';

$setting = $conn->query("SELECT * FROM settings ORDER BY id ASC LIMIT 1")->fetch_assoc();

if (!$setting) {
    $conn->query("INSERT INTO settings (site_name, hotline, email, address, logo) VALUES ('MyShop','','','','')");
    $setting = $conn->query("SELECT * FROM settings ORDER BY id ASC LIMIT 1")->fetch_assoc();
}

if (isset($_POST['save_settings'])) {
    $site_name = $conn->real_escape_string(trim($_POST['site_name']));
    $hotline = $conn->real_escape_string(trim($_POST['hotline']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $address = $conn->real_escape_string(trim($_POST['address']));
    $logo = $_POST['old_logo'] ?? '';

    if (isset($_FILES['logo']) && !empty($_FILES['logo']['name'])) {
        $logo = time() . '_' . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], "../uploads/" . $logo);
    }

    $conn->query("
        UPDATE settings SET
            site_name='$site_name',
            hotline='$hotline',
            email='$email',
            address='$address',
            logo='$logo'
        WHERE id={$setting['id']}
    ");

    header("Location: settings.php");
    exit;
}

admin_header('Cài đặt hệ thống', 'settings');
?>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Thông tin website</h2>
    </div>

    <form method="POST" enctype="multipart/form-data" class="admin-form-grid">
        <input type="hidden" name="old_logo" value="<?php echo htmlspecialchars($setting['logo']); ?>">

        <div class="admin-form-group">
            <label>Tên website</label>
            <input type="text" name="site_name" value="<?php echo htmlspecialchars($setting['site_name']); ?>">
        </div>

        <div class="admin-form-group">
            <label>Hotline</label>
            <input type="text" name="hotline" value="<?php echo htmlspecialchars($setting['hotline']); ?>">
        </div>

        <div class="admin-form-group">
            <label>Email</label>
            <input type="text" name="email" value="<?php echo htmlspecialchars($setting['email']); ?>">
        </div>

        <div class="admin-form-group">
            <label>Địa chỉ</label>
            <textarea name="address"><?php echo htmlspecialchars($setting['address']); ?></textarea>
        </div>

        <div class="admin-form-group">
            <label>Logo</label>
            <input type="file" name="logo">
        </div>

        <?php if (!empty($setting['logo'])): ?>
            <div class="admin-form-group">
                <label>Logo hiện tại</label>
                <img src="../uploads/<?php echo htmlspecialchars($setting['logo']); ?>" style="width:120px;height:120px;object-fit:contain;border-radius:12px;background:#f8f8f8;padding:10px;">
            </div>
        <?php endif; ?>

        <button class="btn" type="submit" name="save_settings">Lưu cài đặt</button>
    </form>
</div>

<?php admin_footer(); ?>