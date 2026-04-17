<?php
require_once 'common.php';

$total_products = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'] ?? 0;
$total_orders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role='user'")->fetch_assoc()['total'] ?? 0;
$total_revenue = $conn->query("SELECT SUM(total_amount) AS total FROM orders WHERE status IN ('confirmed','shipping','completed')")->fetch_assoc()['total'] ?? 0;
$pending_orders = $conn->query("SELECT COUNT(*) AS total FROM orders WHERE status='pending'")->fetch_assoc()['total'] ?? 0;
$latest_orders = $conn->query("SELECT * FROM orders ORDER BY id DESC LIMIT 8");

admin_header('Dashboard quản trị', 'dashboard');
?>

<div class="dashboard-cards">
    <div class="dashboard-card">
        <h3>Tổng sản phẩm</h3>
        <p><?php echo $total_products; ?></p>
    </div>
    <div class="dashboard-card">
        <h3>Tổng đơn hàng</h3>
        <p><?php echo $total_orders; ?></p>
    </div>
    <div class="dashboard-card">
        <h3>Tổng khách hàng</h3>
        <p><?php echo $total_users; ?></p>
    </div>
    <div class="dashboard-card">
        <h3>Doanh thu tạm tính</h3>
        <p><?php echo number_format($total_revenue, 0, ',', '.'); ?>đ</p>
    </div>
</div>

<div class="dashboard-cards" style="grid-template-columns: repeat(2, 1fr);">
    <div class="dashboard-card">
        <h3>Đơn chờ xác nhận</h3>
        <p><?php echo $pending_orders; ?></p>
    </div>
    <div class="dashboard-card">
        <h3>Truy cập nhanh</h3>
        <div class="admin-quick-links">
            <a class="btn" href="products.php">Sản phẩm</a>
            <a class="btn" href="orders.php">Đơn hàng</a>
            <a class="btn" href="categories.php">Danh mục</a>
            <a class="btn" href="revenue.php">Doanh thu</a>
        </div>
    </div>
</div>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Đơn hàng mới nhất</h2>
    </div>

    <table class="table">
        <tr>
            <th>Mã đơn</th>
            <th>Người nhận</th>
            <th>Tổng tiền</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
        </tr>
        <?php while($row = $latest_orders->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo number_format($row['total_amount'], 0, ',', '.'); ?>đ</td>
                <td>
                    <span class="status status-<?php echo $row['status']; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td><?php echo $row['created_at']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php admin_footer(); ?>