<?php
include 'config/db.php';

$message = "";

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['register'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($full_name == "" || $email == "" || $password == "" || $confirm_password == "") {
        $message = "Vui lòng nhập đầy đủ thông tin";
    } elseif ($password != $confirm_password) {
        $message = "Mật khẩu nhập lại không khớp";
    } else {
        $email_safe = $conn->real_escape_string($email);
        $full_name_safe = $conn->real_escape_string($full_name);

        $check = $conn->query("SELECT id FROM users WHERE email = '$email_safe' LIMIT 1");

        if ($check && $check->num_rows > 0) {
            $message = "Email đã tồn tại";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (full_name, email, password, role, created_at)
                    VALUES ('$full_name_safe', '$email_safe', '$hashed_password', 'user', NOW())";

            if ($conn->query($sql)) {
               echo "<script>alert('Đăng ký thành công'); window.location='login.php';</script>";
                exit;
            } else {
                $message = "Đăng ký thất bại";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="form-box">
    <h2>Đăng ký</h2>

    <?php if ($message != ""): ?>
        <p style="color:red; margin-bottom:15px;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="full_name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Nhập lại mật khẩu</label>
            <input type="password" name="confirm_password" required>
        </div>

        <button class="btn" type="submit" name="register">Đăng ký</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>