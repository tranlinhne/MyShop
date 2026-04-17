<?php include 'includes/header.php'; ?>

<?php
$featuredPhones = $conn->query("SELECT * FROM products WHERE category_id = 1 ORDER BY id DESC LIMIT 4");
$featuredLaptops = $conn->query("SELECT * FROM products WHERE category_id = 2 ORDER BY id DESC LIMIT 4");
$featuredAudio = $conn->query("SELECT * FROM products WHERE category_id IN (3,4) ORDER BY id DESC LIMIT 4");
$latestPosts = $conn->query("SELECT * FROM posts ORDER BY id DESC LIMIT 3");
?>

<div class="cp-home-layout">
    <aside class="cp-left-menu fixed-home-menu cp-left-menu-advanced">
        <div class="cp-left-item has-mega">
            <a href="products.php?category=1">
                <span class="cp-item-left"><span class="cp-item-icon">📱</span>Điện thoại, Tablet</span>
                <span>›</span>
            </a>
            <div class="cp-left-submenu">
                <a href="products.php?category=1">iPhone</a>
                <a href="products.php?category=1">Samsung</a>
                <a href="products.php?category=1">Xiaomi</a>
                <a href="products.php?category=1">OPPO</a>
            </div>
        </div>

        <div class="cp-left-item has-mega">
            <a href="products.php?category=2">
                <span class="cp-item-left"><span class="cp-item-icon">💻</span>Laptop</span>
                <span>›</span>
            </a>
            <div class="cp-left-submenu">
                <a href="products.php?category=2">MacBook</a>
                <a href="products.php?category=2">ASUS</a>
                <a href="products.php?category=2">Dell</a>
                <a href="products.php?category=2">Acer</a>
            </div>
        </div>

        <div class="cp-left-item has-mega">
            <a href="products.php?category=3">
                <span class="cp-item-left"><span class="cp-item-icon">🎧</span>Âm thanh, Mic thu âm</span>
                <span>›</span>
            </a>
            <div class="cp-left-submenu">
                <a href="products.php?category=3">Tai nghe Bluetooth</a>
                <a href="products.php?category=3">Tai nghe chụp tai</a>
                <a href="products.php?category=3">Loa</a>
                <a href="products.php?category=3">Micro</a>
            </div>
        </div>

        <div class="cp-left-item has-mega">
            <a href="products.php?category=4">
                <span class="cp-item-left"><span class="cp-item-icon">🔌</span>Phụ kiện</span>
                <span>›</span>
            </a>
            <div class="cp-left-submenu">
                <a href="products.php?category=4">Sạc nhanh</a>
                <a href="products.php?category=4">Cáp sạc</a>
                <a href="products.php?category=4">Pin dự phòng</a>
                <a href="products.php?category=4">Ốp lưng</a>
            </div>
        </div>

        <div class="cp-left-item">
            <a href="products.php">
                <span class="cp-item-left"><span class="cp-item-icon">⌚</span>Đồng hồ, Camera</span>
                <span>›</span>
            </a>
        </div>

        <div class="cp-left-item">
            <a href="products.php">
                <span class="cp-item-left"><span class="cp-item-icon">🏠</span>Đồ gia dụng, Làm đẹp</span>
                <span>›</span>
            </a>
        </div>

        <div class="cp-left-item">
            <a href="products.php">
                <span class="cp-item-left"><span class="cp-item-icon">🖥️</span>PC, Màn hình, Máy in</span>
                <span>›</span>
            </a>
        </div>

        <div class="cp-left-item">
            <a href="products.php">
                <span class="cp-item-left"><span class="cp-item-icon">📺</span>Tivi, Điện máy</span>
                <span>›</span>
            </a>
        </div>

        <div class="cp-left-item">
            <a href="products.php">
                <span class="cp-item-left"><span class="cp-item-icon">♻️</span>Thu cũ đổi mới</span>
                <span>›</span>
            </a>
        </div>

        <div class="cp-left-item">
            <a href="products.php">
                <span class="cp-item-left"><span class="cp-item-icon">🏷️</span>Khuyến mãi</span>
                <span>›</span>
            </a>
        </div>

        <div class="cp-left-item">
            <a href="news.php">
                <span class="cp-item-left"><span class="cp-item-icon">📰</span>Tin công nghệ</span>
                <span>›</span>
            </a>
        </div>
    </aside>

    <section class="cp-center-banner">
        <div class="cp-banner-tabs">
            <span>MacBook mới</span>
            <span>Galaxy mới</span>
            <span>iPhone ưu đãi</span>
            <span>OPPO nổi bật</span>
        </div>

        <div class="cp-big-banner">
            <div class="cp-big-banner-text">
                <h1>Mua sắm công nghệ tại MyShop</h1>
                <p>Giá tốt mỗi ngày - giao diện hiện đại - trải nghiệm mua sắm theo phong cách chuỗi bán lẻ.</p>
                <div class="cp-banner-buttons">
                    <a class="btn" href="products.php">Mua ngay</a>
                    <a class="btn cp-white-btn" href="news.php">Xem tin tức</a>
                </div>
            </div>

            <div class="cp-big-banner-image">
                <img src="uploads/iphone15.jpg" alt="Banner sản phẩm">
            </div>
        </div>

        <div class="cp-small-banners">
            <div class="cp-small-banner">Flash Sale cuối tuần</div>
            <div class="cp-small-banner">Ưu đãi laptop sinh viên</div>
            <div class="cp-small-banner">Trả góp 0%</div>
        </div>
    </section>

    <aside class="cp-right-box">
        <div class="cp-member-box cp-right-card-strong">
            <div class="cp-right-head">
                <div class="cp-avatar-circle">🐱</div>
                <div>
                    <h3>Chào mừng bạn đến với MyShop</h3>
                    <p>Nhập hội thành viên để không bỏ lỡ các ưu đãi hấp dẫn.</p>
                </div>
            </div>

            <div class="cp-member-actions">
                <a href="login.php">Đăng nhập</a>
                <a href="register.php">Đăng ký</a>
            </div>

            <div class="cp-member-link">
                <a href="products.php">🎁 Xem ưu đãi thành viên <span>›</span></a>
            </div>
        </div>

        <div class="cp-right-card">
            <div class="cp-right-title">Ưu đãi cho giáo dục</div>
            <a href="products.php">🎓 Đăng ký nhận ưu đãi</a>
            <a href="products.php?category=2">💻 Deal hot học sinh sinh viên</a>
            <a href="products.php?category=2">📘 Laptop ưu đãi khủng</a>
        </div>

        <div class="cp-right-card">
            <div class="cp-right-title">Thu cũ lên đời giá hời</div>
            <a href="products.php?category=1">📱 iPhone trợ giá đến 3 triệu</a>
            <a href="products.php?category=1">📱 Samsung trợ giá đến 4 triệu</a>
            <a href="products.php?category=4">🔋 Trợ giá phụ kiện lên đời</a>
        </div>

        <div class="cp-right-card">
            <div class="cp-right-title">Khách hàng doanh nghiệp</div>
            <a href="contact.php">🏢 Đăng ký S-Business</a>
            <a href="contact.php">✅ Chính sách ưu đãi</a>
            <a href="contact.php">🤝 Liên hệ hợp tác</a>
        </div>

        <div class="cp-right-banner">
            <div class="cp-right-banner-inner">
                <span>HÀNG MỚI MỞ BÁN</span>
                <strong>GIẢM ĐẾN 50%</strong>
            </div>
        </div>
    </aside>
</div>

<div class="cp-bottom-promo">
    <span>Say Hi! S-Student</span>
    <span>Trả góp 0%</span>
    <a href="products.php">Xem chi tiết</a>
</div>

<h2 class="section-title">Điện thoại nổi bật</h2>
<div class="product-grid">
<?php while($row = $featuredPhones->fetch_assoc()): ?>
    <div class="product-card">
        <div class="card-badges">
            <span class="badge-sale">Giảm giá</span>
            <span class="badge-installment">Trả góp 0%</span>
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
            <span class="price"><?php echo number_format($row['price'],0,',','.'); ?>đ</span>
            <span class="old-price"><?php echo number_format($row['old_price'],0,',','.'); ?>đ</span>
        </div>

        <a class="btn full-btn" href="product-detail.php?id=<?php echo $row['id']; ?>">Xem chi tiết</a>
    </div>
<?php endwhile; ?>
</div>

<h2 class="section-title">Laptop bán chạy</h2>
<div class="product-grid">
<?php while($row = $featuredLaptops->fetch_assoc()): ?>
    <div class="product-card">
        <div class="card-badges">
            <span class="badge-sale">Hot</span>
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
            <span class="price"><?php echo number_format($row['price'],0,',','.'); ?>đ</span>
            <span class="old-price"><?php echo number_format($row['old_price'],0,',','.'); ?>đ</span>
        </div>

        <a class="btn full-btn" href="product-detail.php?id=<?php echo $row['id']; ?>">Xem chi tiết</a>
    </div>
<?php endwhile; ?>
</div>

<h2 class="section-title">Âm thanh - Phụ kiện</h2>
<div class="product-grid">
<?php while($row = $featuredAudio->fetch_assoc()): ?>
    <div class="product-card">
        <div class="card-badges">
            <span class="badge-sale">Ưu đãi</span>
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
            <span class="price"><?php echo number_format($row['price'],0,',','.'); ?>đ</span>
            <span class="old-price"><?php echo number_format($row['old_price'],0,',','.'); ?>đ</span>
        </div>

        <a class="btn full-btn" href="product-detail.php?id=<?php echo $row['id']; ?>">Xem chi tiết</a>
    </div>
<?php endwhile; ?>
</div>

<h2 class="section-title">Tin công nghệ mới</h2>
<div class="news-grid">
<?php while($post = $latestPosts->fetch_assoc()): ?>
    <div class="news-card">
        <img src="uploads/<?php echo $post['image']; ?>" alt="">
        <h3><?php echo $post['title']; ?></h3>
        <p><?php echo $post['short_description']; ?></p>
        <a class="btn" href="news-detail.php?id=<?php echo $post['id']; ?>">Xem bài viết</a>
    </div>
<?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>