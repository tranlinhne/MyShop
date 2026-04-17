<?php
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

function admin_header($title = 'Admin', $active = 'dashboard') {
    $siteName = 'Admin Panel';
    ?>
    <!DOCTYPE html>
    <html lang="vi">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $title; ?></title>
        <link rel="stylesheet" href="/myshop/assets/css/style.css">
    </head>
    <body>
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <h2><?php echo $siteName; ?></h2>
         <a class="<?php echo $active === 'dashboard' ? 'active' : ''; ?>" href="index.php">Dashboard</a>
<a class="<?php echo $active === 'products' ? 'active' : ''; ?>" href="products.php">Quản lý sản phẩm</a>
<a class="<?php echo $active === 'categories' ? 'active' : ''; ?>" href="categories.php">Quản lý danh mục</a>
<a class="<?php echo $active === 'orders' ? 'active' : ''; ?>" href="orders.php">Quản lý đơn hàng</a>
<a class="<?php echo $active === 'users' ? 'active' : ''; ?>" href="users.php">Quản lý người dùng</a>
<a class="<?php echo $active === 'posts' ? 'active' : ''; ?>" href="posts.php">Quản lý bài viết</a>
<a class="<?php echo $active === 'reviews' ? 'active' : ''; ?>" href="reviews.php">Quản lý đánh giá</a>
<a class="<?php echo $active === 'contacts' ? 'active' : ''; ?>" href="contacts.php">Quản lý liên hệ</a>
<a class="<?php echo $active === 'revenue' ? 'active' : ''; ?>" href="revenue.php">Báo cáo doanh thu</a>
<a class="<?php echo $active === 'settings' ? 'active' : ''; ?>" href="settings.php">Cài đặt hệ thống</a>
<a class="<?php echo $active === 'banners' ? 'active' : ''; ?>" href="banners.php">Quản lý banner</a>
<a class="<?php echo $active === 'coupons' ? 'active' : ''; ?>" href="coupons.php">Quản lý mã giảm giá</a>
<a href="../index.php">Về trang chủ</a>
<a href="../logout.php">Đăng xuất</a>
        </aside>

        <main class="admin-content">
            <div class="admin-topbar">
                <h1><?php echo $title; ?></h1>
                <div class="admin-user-chip">
                    Xin chào, <?php echo htmlspecialchars($_SESSION['user']['full_name'] ?? 'Admin'); ?>
                </div>
            </div>
    <?php
}

function admin_footer() {
    ?>
        </main>
    </div>
    </body>
    </html>
    <?php
}
?>