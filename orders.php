<?php
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user']['id'];

if (isset($_GET['cancel'])) {
    $order_id = (int)$_GET['cancel'];
    $conn->query("UPDATE orders SET status='cancelled' WHERE id = $order_id AND user_id = $user_id AND status='pending'");
    header("Location: orders.php");
    exit;
}

$result = $conn->query("
    SELECT * 
    FROM orders
    WHERE user_id = $user_id
    ORDER BY id DESC
");

include 'includes/header.php';
?>

<div class="page-wrap">
    <h2 class="section-title">Đơn hàng của tôi</h2>

    <?php if($result && $result->num_rows > 0): ?>
        <div class="pretty-box orders-box-v2">
            <table class="table orders-table-v2">
                <tr>
                    <th>Mã đơn</th>
                    <th>Người nhận</th>
                    <th>SĐT</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Hành động</th>
                </tr>

                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                        <td><?php echo number_format($row['total_amount'], 0, ',', '.'); ?>đ</td>
                        <td>
                            <span class="status status-<?php echo $row['status']; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td class="orders-action-cell">
                            <a class="btn" href="order-detail.php?id=<?php echo $row['id']; ?>">Chi tiết</a>
                            <?php if($row['status'] == 'pending'): ?>
                                <a class="btn btn-cancel" href="orders.php?cancel=<?php echo $row['id']; ?>" onclick="return confirm('Bạn chắc chắn muốn hủy đơn?')">Hủy đơn</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php else: ?>
        <div class="products-empty">Bạn chưa có đơn hàng nào.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>