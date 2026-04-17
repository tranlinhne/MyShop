<?php include 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$message = "";

$user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_result->fetch_assoc();

if (isset($_POST['update_account'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if ($full_name == "") {
        $message = "Họ tên không được để trống";
    } else {
        $full_name_safe = $conn->real_escape_string($full_name);
        $phone_safe = $conn->real_escape_string($phone);
        $address_safe = $conn->real_escape_string($address);

        $conn->query("UPDATE users SET full_name='$full_name_safe', phone='$phone_safe', address='$address_safe' WHERE id=$user_id");

        $updated = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
        $_SESSION['user'] = $updated;
        $user = $updated;

        $message = "Cập nhật tài khoản thành công";
    }
}
?>

<div class="form-box">
    <h2>Thông tin tài khoản</h2>

    <?php if ($message != ""): ?>
        <p style="color:green; margin-bottom:15px;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <textarea name="address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
        </div>

        <button class="btn" type="submit" name="update_account">Lưu thay đổi</button>
        <a class="btn" href="change-password.php" style="margin-left:10px;">Đổi mật khẩu</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>