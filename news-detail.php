<?php include 'includes/header.php'; ?>

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = $conn->query("SELECT * FROM posts WHERE id = $id")->fetch_assoc();

if (!$post) {
    header("Location: 404.php");
    exit;
}
?>

<div class="news-detail">
    <img src="uploads/<?php echo $post['image']; ?>" alt="">
    <h1><?php echo $post['title']; ?></h1>
    <p class="news-date">Ngày đăng: <?php echo $post['created_at']; ?></p>
    <p><?php echo $post['content']; ?></p>
</div>

<?php include 'includes/footer.php'; ?>