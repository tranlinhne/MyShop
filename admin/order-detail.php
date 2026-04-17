<?php
require_once 'common.php';

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$order = $conn->query("SELECT * FROM orders WHERE id=$order_id")->fetch_assoc();

if (!$order) {
    header("Location: orders.php");
    exit;
}

$items = $conn->query("
    SELECT order_items.*, products.name, products.image
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = $order_id
    ORDER BY order_items.id DESC
");

admin_header('Chi tiết đơn hàng #' . $order_id, 'orders');
?>

<div class="admin-box" style="margin-bottom:20px;">
    <div class="admin-box-header">
        <h2>Thông tin đơn hàng</h2>
    </div>

    <div class="admin-grid-2">
        <div>
            <p><strong>Người nhận:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
            <p><strong>SĐT:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
            <p><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
        </div>
        <div>
            <p><strong>Trạng thái:</strong> <span class="status status-<?php echo $order['status']; ?>"><?php echo $order['status']; ?></span></p>
            <p><strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>đ</p>
            <p><strong>Ngày tạo:</strong> <?php echo $order['created_at']; ?></p>
        </div>
    </div>
</div>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Sản phẩm trong đơn</h2>
    </div>

    <table class="table">
        <tr>
            <th>Ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
        <?php while($row = $items->fetch_assoc()): ?>
            <tr>
                <td>
                    <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" style="width:70px;height:70px;object-fit:cover;border-radius:10px;">
                </td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo number_format($row['price'] * $row['quantity'], 0, ',', '.'); ?>đ</td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php admin_footer(); ?>