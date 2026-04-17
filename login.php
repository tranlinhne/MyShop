<?php
include 'config/db.php';

$message = "";

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email === "" || $password === "") {
        $message = "Vui lòng nhập đầy đủ thông tin";
    } else {
        $email_safe = $conn->real_escape_string($email);
        $sql = "SELECT * FROM users WHERE email = '$email_safe' LIMIT 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            $is_valid = false;

            if (password_verify($password, $user['password'])) {
                $is_valid = true;
            } elseif (md5($password) === $user['password']) {
                $is_valid = true;
            }

            if ($is_valid) {
                $_SESSION['user'] = $user;

                if ($user['role'] === 'admin') {
                    header("Location: admin/index.php");
                } else {
                    header("Location: index.php");
                }
                exit;
            } else {
                $message = "Sai email hoặc mật khẩu";
            }
        } else {
            $message = "Sai email hoặc mật khẩu";
        }
    }
}

include 'includes/header.php';
?>

<div class="form-box">
    <h2>Đăng nhập</h2>

    <?php if ($message != ""): ?>
        <p style="color:red; margin-bottom:15px;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Mật khẩu</label>
            <input type="password" name="password" required>
        </div>

        <button class="btn" type="submit" name="login">Đăng nhập</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>