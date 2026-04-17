<?php
include 'config/db.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $conn->query("SELECT * FROM products WHERE id = $product_id")->fetch_assoc();

if (!$product) {
    header("Location: products.php");
    exit;
}

if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    $check = $conn->query("SELECT * FROM cart WHERE user_id=$user_id AND product_id=$product_id");

    if ($check && $check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $new_qty = $row['quantity'] + $quantity;
        $conn->query("UPDATE cart SET quantity=$new_qty WHERE user_id=$user_id AND product_id=$product_id");
    } else {
        $conn->query("INSERT INTO cart(user_id, product_id, quantity) VALUES($user_id, $product_id, $quantity)");
    }

    header("Location: cart.php");
    exit;
}

if (isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }

    $user_id = (int)$_SESSION['user']['id'];
    $rating = max(1, min(5, (int)$_POST['rating']));
    $comment = $conn->real_escape_string(trim($_POST['comment']));

    $conn->query("
        INSERT INTO reviews (user_id, product_id, rating, comment)
        VALUES ($user_id, $product_id, $rating, '$comment')
    ");

    header("Location: product-detail.php?id=" . $product_id);
    exit;
}

$product_images = $conn->query("SELECT * FROM product_images WHERE product_id=$product_id ORDER BY id DESC");
$reviews = $conn->query("
    SELECT reviews.*, users.full_name
    FROM reviews
    LEFT JOIN users ON reviews.user_id = users.id
    WHERE reviews.product_id=$product_id
    ORDER BY reviews.id DESC
");
$related = $conn->query("
    SELECT * FROM products
    WHERE category_id = {$product['category_id']} AND id != {$product['id']}
    ORDER BY id DESC
    LIMIT 4
");

include 'includes/header.php';
?>

<div class="page-wrap">
    <div class="detail-layout-v2">
        <div class="detail-image-box-v2 pretty-box">
            <div class="detail-main-image-v2">
                <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <?php if($product_images && $product_images->num_rows > 0): ?>
                <div class="thumb-gallery" style="margin-top:15px;">
                    <?php while($img = $product_images->fetch_assoc()): ?>
                        <div class="thumb-item">
                            <img src="uploads/<?php echo htmlspecialchars($img['image']); ?>">
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="detail-info-v2">
            <div class="pretty-box detail-info-box-v2">
                <div class="card-badges" style="margin-bottom:14px;">
                    <span class="badge-sale">Giảm giá</span>
                    <?php if($product['category_id'] == 1 || $product['category_id'] == 2): ?>
                        <span class="badge-installment">Trả góp 0%</span>
                    <?php endif; ?>
                </div>

                <h1 class="detail-title-v2"><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="detail-stock-v2">
                    <?php if($product['stock'] > 0): ?>
                        <span class="in-stock">Còn hàng</span>
                    <?php else: ?>
                        <span class="out-label">Hết hàng</span>
                    <?php endif; ?>
                </div>

                <div class="detail-price-v2">
                    <span class="price"><?php echo number_format($product['price'], 0, ',', '.'); ?>đ</span>
                    <span class="old-price"><?php echo number_format($product['old_price'], 0, ',', '.'); ?>đ</span>
                </div>

                <div class="detail-highlight-v2">
                    <div>Ưu đãi: Giảm thêm khi thanh toán online</div>
                    <div>Hỗ trợ trả góp 0%</div>
                    <div>Bảo hành chính hãng</div>
                </div>

                <div class="detail-meta-v2">
                    <p><strong>Mô tả ngắn:</strong> <?php echo htmlspecialchars($product['short_description']); ?></p>
                    <p><strong>Mô tả chi tiết:</strong> <?php echo htmlspecialchars($product['description']); ?></p>
                    <p><strong>Tồn kho:</strong> <?php echo (int)$product['stock']; ?></p>
                </div>

                <?php if($product['stock'] > 0): ?>
                    <form method="POST" class="detail-cart-form-v2">
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo (int)$product['stock']; ?>">
                        <button class="btn" type="submit" name="add_to_cart">Thêm vào giỏ</button>
                    </form>
                <?php else: ?>
                    <button class="btn out-of-stock" type="button">Hết hàng</button>
                <?php endif; ?>
            </div>

            <div class="pretty-box detail-policy-v2">
                <h3>Cam kết tại MyShop</h3>
                <ul>
                    <li>Hàng chính hãng, nguồn gốc rõ ràng</li>
                    <li>Giao nhanh toàn quốc</li>
                    <li>Hỗ trợ đổi trả theo chính sách</li>
                    <li>Hỗ trợ sinh viên và ưu đãi thành viên</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="pretty-box review-box" style="margin-bottom:24px;">
        <h2 style="margin-bottom:15px;">Đánh giá sản phẩm</h2>

        <?php if(isset($_SESSION['user'])): ?>
            <form method="POST" class="admin-form-grid">
                <div class="admin-form-group">
                    <label>Số sao</label>
                    <select name="rating">
                        <option value="5">5 sao</option>
                        <option value="4">4 sao</option>
                        <option value="3">3 sao</option>
                        <option value="2">2 sao</option>
                        <option value="1">1 sao</option>
                    </select>
                </div>
                <div class="admin-form-group">
                    <label>Bình luận</label>
                    <textarea name="comment"></textarea>
                </div>
                <button class="btn" type="submit" name="submit_review">Gửi đánh giá</button>
            </form>
        <?php else: ?>
            <p>Bạn cần đăng nhập để gửi đánh giá.</p>
        <?php endif; ?>

        <div style="margin-top:20px;">
            <?php while($review = $reviews->fetch_assoc()): ?>
                <div class="review-item">
                    <div class="review-stars"><?php echo str_repeat('★', (int)$review['rating']); ?></div>
                    <strong><?php echo htmlspecialchars($review['full_name'] ?? 'Người dùng'); ?></strong>
                    <p><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <h2 class="section-title">Sản phẩm liên quan</h2>
    <?php if($related && $related->num_rows > 0): ?>
        <div class="product-grid">
            <?php while($row = $related->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="card-badges">
                        <span class="badge-sale">Liên quan</span>
                    </div>

                    <div class="product-image-wrap">
                        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    </div>

                    <div class="product-name"><?php echo htmlspecialchars($row['name']); ?></div>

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
                        <a class="btn btn-compare card-btn" href="compare.php?id1=<?php echo $row['id']; ?>">So sánh</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>