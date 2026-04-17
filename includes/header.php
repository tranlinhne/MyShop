<?php include __DIR__ . '/../config/db.php'; ?>

<?php
$cart_count = 0;

if (isset($_SESSION['user'])) {
    $user_id = $_SESSION['user']['id'];
    $cart_query = $conn->query("SELECT SUM(quantity) AS total_items FROM cart WHERE user_id = $user_id");
    $cart_data = $cart_query->fetch_assoc();
    $cart_count = $cart_data['total_items'] ? $cart_data['total_items'] : 0;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop</title>
    <link rel="stylesheet" href="/myshop/assets/css/style.css">
</head>
<body>

<header class="cp-header">
    <div class="cp-top-strip">
        <div class="container cp-top-strip-inner">
            <span>Sản phẩm chính hãng</span>
            <span>Giao nhanh - Miễn phí đơn từ 300K</span>
            <span>Hỗ trợ sinh viên</span>
            <span>Hotline: 0123 456 789</span>
        </div>
    </div>

    <div class="cp-main-header">
        <div class="container cp-main-header-inner">
            <div class="cp-logo">
                <a href="/myshop/index.php">My<span>Shop</span></a>
            </div>

            <div class="cp-category-dropdown" id="categoryDropdown">
                <button type="button" class="cp-category-btn" id="categoryToggle">Danh mục</button>

                <div class="cp-category-overlay" id="categoryOverlay"></div>

                <div class="cp-category-menu-wrap" id="categoryMenuWrap">
                    <div class="cp-category-menu" id="categoryMenu">
                        <div class="cp-category-item has-submenu">
                            <a href="/myshop/products.php?category=1">📱 Điện thoại, Tablet <span>›</span></a>
                            <div class="cp-submenu">
                                <a href="/myshop/products.php?category=1">iPhone</a>
                                <a href="/myshop/products.php?category=1">Samsung</a>
                                <a href="/myshop/products.php?category=1">Xiaomi</a>
                                <a href="/myshop/products.php?category=1">OPPO</a>
                            </div>
                        </div>

                        <div class="cp-category-item has-submenu">
                            <a href="/myshop/products.php?category=2">💻 Laptop <span>›</span></a>
                            <div class="cp-submenu">
                                <a href="/myshop/products.php?category=2">MacBook</a>
                                <a href="/myshop/products.php?category=2">ASUS</a>
                                <a href="/myshop/products.php?category=2">Dell</a>
                                <a href="/myshop/products.php?category=2">Acer</a>
                            </div>
                        </div>

                        <div class="cp-category-item has-submenu">
                            <a href="/myshop/products.php?category=3">🎧 Âm thanh, Mic <span>›</span></a>
                            <div class="cp-submenu">
                                <a href="/myshop/products.php?category=3">Tai nghe Bluetooth</a>
                                <a href="/myshop/products.php?category=3">Tai nghe chụp tai</a>
                                <a href="/myshop/products.php?category=3">Loa</a>
                                <a href="/myshop/products.php?category=3">Micro</a>
                            </div>
                        </div>

                        <div class="cp-category-item has-submenu">
                            <a href="/myshop/products.php?category=4">🔌 Phụ kiện <span>›</span></a>
                            <div class="cp-submenu">
                                <a href="/myshop/products.php?category=4">Sạc</a>
                                <a href="/myshop/products.php?category=4">Cáp</a>
                                <a href="/myshop/products.php?category=4">Pin dự phòng</a>
                                <a href="/myshop/products.php?category=4">Ốp lưng</a>
                            </div>
                        </div>

                        <div class="cp-category-item">
                            <a href="/myshop/products.php">⌚ Đồng hồ, Camera <span>›</span></a>
                        </div>

                        <div class="cp-category-item">
                            <a href="/myshop/products.php">🖥️ PC, Màn hình, Máy in <span>›</span></a>
                        </div>

                        <div class="cp-category-item">
                            <a href="/myshop/products.php">📺 Tivi, Điện máy <span>›</span></a>
                        </div>

                        <div class="cp-category-item">
                            <a href="/myshop/products.php">♻️ Thu cũ đổi mới <span>›</span></a>
                        </div>

                        <div class="cp-category-item">
                            <a href="/myshop/products.php">🏷️ Khuyến mãi <span>›</span></a>
                        </div>

                        <div class="cp-category-item">
                            <a href="/myshop/news.php">📰 Tin công nghệ <span>›</span></a>
                        </div>
                    </div>
                </div>
            </div>

            <form class="cp-search" action="/myshop/products.php" method="GET">
                <input type="text" name="keyword" placeholder="Bạn muốn mua gì hôm nay?" value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                <button type="submit">Tìm</button>
            </form>

            <div class="cp-header-actions">
                <a href="/myshop/cart.php">Giỏ hàng (<?php echo $cart_count; ?>)</a>
                <?php if(isset($_SESSION['user'])): ?>
                    <a href="/myshop/account.php">Tài khoản</a>
                <?php else: ?>
                    <a href="/myshop/login.php">Đăng nhập</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="cp-nav">
        <div class="container cp-nav-inner">
            <a href="/myshop/index.php">Trang chủ</a>
            <a href="/myshop/products.php">Sản phẩm</a>
            <a href="/myshop/news.php">Tin tức</a>
            <a href="/myshop/about.php">Giới thiệu</a>
            <a href="/myshop/contact.php">Liên hệ</a>
            <a href="/myshop/compare.php">So sánh</a>
            <a href="/myshop/wishlist.php">Yêu thích</a>
            <a href="/myshop/orders.php">Đơn hàng</a>
            <?php if(isset($_SESSION['user'])): ?>
                <a href="/myshop/logout.php">Đăng xuất</a>
            <?php else: ?>
                <a href="/myshop/register.php">Đăng ký</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="main-content">
    <div class="container">