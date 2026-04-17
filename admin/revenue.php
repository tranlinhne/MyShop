<?php
require_once 'common.php';

$summary = $conn->query("
    SELECT 
        COUNT(*) AS total_orders,
        SUM(CASE WHEN status IN ('confirmed','shipping','completed') THEN total_amount ELSE 0 END) AS revenue,
        SUM(CASE WHEN status='completed' THEN total_amount ELSE 0 END) AS completed_revenue
    FROM orders
")->fetch_assoc();

$top_products = $conn->query("
    SELECT products.name, SUM(order_items.quantity) AS total_qty, SUM(order_items.price * order_items.quantity) AS total_sales
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    GROUP BY order_items.product_id
    ORDER BY total_qty DESC
    LIMIT 10
");

$monthly = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month_label, SUM(total_amount) AS total
    FROM orders
    WHERE status IN ('confirmed','shipping','completed')
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month_label DESC
    LIMIT 12
");

admin_header('Báo cáo doanh thu', 'revenue');
?>

<div class="dashboard-cards">
    <div class="dashboard-card">
        <h3>Tổng đơn hàng</h3>
        <p><?php echo $summary['total_orders'] ?? 0; ?></p>
    </div>
    <div class="dashboard-card">
        <h3>Doanh thu tạm tính</h3>
        <p><?php echo number_format($summary['revenue'] ?? 0, 0, ',', '.'); ?>đ</p>
    </div>
    <div class="dashboard-card">
        <h3>Doanh thu hoàn tất</h3>
        <p><?php echo number_format($summary['completed_revenue'] ?? 0, 0, ',', '.'); ?>đ</p>
    </div>
    <div class="dashboard-card">
        <h3>Báo cáo</h3>
        <p>12 tháng</p>
    </div>
</div>

<div class="admin-grid-2">
    <div class="admin-box">
        <div class="admin-box-header">
            <h2>Top sản phẩm bán chạy</h2>
        </div>
        <table class="table">
            <tr>
                <th>Sản phẩm</th>
                <th>Số lượng bán</th>
                <th>Doanh thu</th>
            </tr>
            <?php while($row = $top_products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo $row['total_qty']; ?></td>
                    <td><?php echo number_format($row['total_sales'], 0, ',', '.'); ?>đ</td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="admin-box">
        <div class="admin-box-header">
            <h2>Doanh thu theo tháng</h2>
        </div>
        <table class="table">
            <tr>
                <th>Tháng</th>
                <th>Doanh thu</th>
            </tr>
            <?php while($row = $monthly->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['month_label']; ?></td>
                    <td><?php echo number_format($row['total'], 0, ',', '.'); ?>đ</td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php admin_footer(); ?>