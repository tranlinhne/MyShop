<?php
require_once 'common.php';

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status='$status' WHERE id=$order_id");
    header("Location: orders.php");
    exit;
}

$status_filter = trim($_GET['status'] ?? '');
$keyword = trim($_GET['keyword'] ?? '');

$where = " WHERE 1=1 ";
if ($status_filter !== '') {
    $status_safe = $conn->real_escape_string($status_filter);
    $where .= " AND status='$status_safe'";
}
if ($keyword !== '') {
    $keyword_safe = $conn->real_escape_string($keyword);
    $where .= " AND (full_name LIKE '%$keyword_safe%' OR phone LIKE '%$keyword_safe%' OR id LIKE '%$keyword_safe%')";
}

$orders = $conn->query("SELECT * FROM orders $where ORDER BY id DESC");

admin_header('Quản lý đơn hàng', 'orders');
?>

<div class="admin-box" style="margin-bottom:20px;">
    <div class="admin-box-header">
        <h2>Lọc đơn hàng</h2>
    </div>

    <form method="GET" class="admin-filter-row admin-filter-row-wrap">
        <input type="text" name="keyword" placeholder="Mã đơn, tên khách, SĐT..." value="<?php echo htmlspecialchars($keyword); ?>">

        <select name="status">
            <option value="">Tất cả trạng thái</option>
            <option value="pending" <?php if($status_filter==='pending') echo 'selected'; ?>>pending</option>
            <option value="confirmed" <?php if($status_filter==='confirmed') echo 'selected'; ?>>confirmed</option>
            <option value="shipping" <?php if($status_filter==='shipping') echo 'selected'; ?>>shipping</option>
            <option value="completed" <?php if($status_filter==='completed') echo 'selected'; ?>>completed</option>
            <option value="cancelled" <?php if($status_filter==='cancelled') echo 'selected'; ?>>cancelled</option>
        </select>

        <button class="btn" type="submit">Lọc</button>
        <a class="btn btn-secondary" href="orders.php">Làm mới</a>
    </form>
</div>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Danh sách đơn hàng</h2>
    </div>

    <table class="table">
        <tr>
            <th>Mã đơn</th>
            <th>Người nhận</th>
            <th>SĐT</th>
            <th>Tổng tiền</th>
            <th>Địa chỉ</th>
            <th>Trạng thái</th>
            <th>Ngày tạo</th>
            <th>Chi tiết</th>
            <th>Cập nhật</th>
        </tr>
        <?php while($row = $orders->fetch_assoc()): ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo number_format($row['total_amount'], 0, ',', '.'); ?>đ</td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td><span class="status status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                <td><?php echo $row['created_at']; ?></td>
                <td>
                    <a class="btn" href="order-detail.php?id=<?php echo $row['id']; ?>">Xem</a>
                </td>
                <td>
                    <form method="POST" class="admin-inline-form">
                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                        <select name="status">
                            <option value="pending" <?php if($row['status']==='pending') echo 'selected'; ?>>pending</option>
                            <option value="confirmed" <?php if($row['status']==='confirmed') echo 'selected'; ?>>confirmed</option>
                            <option value="shipping" <?php if($row['status']==='shipping') echo 'selected'; ?>>shipping</option>
                            <option value="completed" <?php if($row['status']==='completed') echo 'selected'; ?>>completed</option>
                            <option value="cancelled" <?php if($row['status']==='cancelled') echo 'selected'; ?>>cancelled</option>
                        </select>
                        <button class="btn" name="update_status" type="submit">Lưu</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php admin_footer(); ?>