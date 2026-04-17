<?php include 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$message = "";
$message_color = "red";

$user_result = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_result->fetch_assoc();

if (isset($_POST['change_password'])) {
    $old_password = trim($_POST['old_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    $old_valid = false;

    if (password_verify($old_password, $user['password'])) {
        $old_valid = true;
    } elseif (md5($old_password) === $user['password']) {
        $old_valid = true;
    }

    if (!$old_valid) {
        $message = "Mật khẩu cũ không đúng";
    } elseif (strlen($new_password) < 6) {
        $message = "Mật khẩu mới phải từ 6 ký tự trở lên";
    } elseif ($new_password != $confirm_password) {
        $message = "Nhập lại mật khẩu mới không khớp";
    } else {
        $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $conn->query("UPDATE users SET password='$new_password_hash' WHERE id=$user_id");
        $message = "Đổi mật khẩu thành công";
        $message_color = "green";
    }
}
?>

<div class="form-box">
    <h2>Đổi mật khẩu</h2>

    <?php if ($message != ""): ?>
        <p style="color:<?php echo $message_color; ?>; margin-bottom:15px;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Mật khẩu cũ</label>
            <input type="password" name="old_password" required>
        </div>

        <div class="form-group">
            <label>Mật khẩu mới</label>
            <input type="password" name="new_password" required>
        </div>

        <div class="form-group">
            <label>Nhập lại mật khẩu mới</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button class="btn" type="submit" name="change_password">Đổi mật khẩu</button>
        <a class="btn" href="account.php" style="margin-left:10px;">Quay lại tài khoản</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>