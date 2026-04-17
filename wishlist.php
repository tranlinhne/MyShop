<?php
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user']['id'];

if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    $conn->query("DELETE FROM wishlists WHERE user_id = $user_id AND product_id = $product_id");
    header("Location: wishlist.php");
    exit;
}

$result = $conn->query("
    SELECT products.*
    FROM wishlists
    JOIN products ON wishlists.product_id = products.id
    WHERE wishlists.user_id = $user_id
    ORDER BY wishlists.id DESC
");

include 'includes/header.php';
?>

<h2 class="section-title">Sản phẩm yêu thích</h2>

<div class="product-grid">
<?php if($result && $result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="product-card">
            <div class="card-badges">
                <span class="badge-sale">Yêu thích</span>
            </div>

            <div class="product-image-wrap">
                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
            </div>

            <div class="product-name"><?php echo $row['name']; ?></div>

            <div class="product-meta">
                <?php if($row['stock'] > 0): ?>
                    <span class="in-stock">Còn hàng</span>
                <?php else: ?>
                    <span class="out-label">Hết hàng</span>
                <?php endif; ?>
            </div>

            <div class="product-price-block">
                <span class="price"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</span>
                <span class="old-price"><?php echo number_format($row['old_price'], 0, ',', '.'); ?>đ</span>
            </div>

            <div class="product-card-actions">
                <a class="btn card-btn" href="product-detail.php?id=<?php echo $row['id']; ?>">Xem chi tiết</a>
                <a class="btn btn-cancel card-btn" href="wishlist.php?remove=<?php echo $row['id']; ?>" onclick="return confirm('Xóa khỏi yêu thích?')">Xóa</a>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <div class="products-empty">Bạn chưa có sản phẩm yêu thích nào.</div>
<?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>