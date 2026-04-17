<?php
include 'config/db.php';

$message = '';

if (isset($_POST['send_contact'])) {
    $full_name = $conn->real_escape_string(trim($_POST['full_name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $subject = $conn->real_escape_string(trim($_POST['subject']));
    $content = $conn->real_escape_string(trim($_POST['message']));

    if ($full_name === '' || $email === '' || $content === '') {
        $message = 'Vui lòng nhập đầy đủ thông tin';
    } else {
        $conn->query("
            INSERT INTO contacts (full_name, email, subject, message)
            VALUES ('$full_name', '$email', '$subject', '$content')
        ");
        $message = 'Gửi liên hệ thành công';
    }
}

include 'includes/header.php';
?>

<div class="page-wrap">
    <h2 class="section-title">Liên hệ với MyShop</h2>

    <div class="form-box">
        <?php if($message): ?>
            <p style="margin-bottom:15px; color:#d70018; font-weight:700;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="full_name">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email">
            </div>

            <div class="form-group">
                <label>Chủ đề</label>
                <input type="text" name="subject">
            </div>

            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="message"></textarea>
            </div>

            <button class="btn" type="submit" name="send_contact">Gửi liên hệ</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>