<?php include 'includes/header.php'; ?>

<?php
$posts = $conn->query("SELECT * FROM posts ORDER BY id DESC");
?>

<h2 class="section-title">Tin công nghệ</h2>

<div class="news-grid">
    <?php while($post = $posts->fetch_assoc()): ?>
        <div class="news-card">
            <img src="uploads/<?php echo $post['image']; ?>" alt="">
            <h3><?php echo $post['title']; ?></h3>
            <p><?php echo $post['short_description']; ?></p>
            <a class="btn" href="news-detail.php?id=<?php echo $post['id']; ?>">Xem bài viết</a>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>