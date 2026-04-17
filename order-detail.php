<?php
include 'config/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user']['id'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$order = $conn->query("SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id")->fetch_assoc();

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

include 'includes/header.php';
?>

<h2 class="section-title">Chi tiết đơn hàng #<?php echo $order['id']; ?></h2>

<div class="admin-box" style="margin-bottom:20px;">
    <div style="display:grid; grid-template-columns:repeat(2,1fr); gap:20px;">
        <div>
            <p><strong>Người nhận:</strong> <?php echo htmlspecialchars($order['full_name']); ?></p>
            <p style="margin-top:10px;"><strong>Số điện thoại:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
            <p style="margin-top:10px;"><strong>Địa chỉ:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
        </div>
        <div>
            <p><strong>Trạng thái:</strong>
                <span class="status status-<?php echo $order['status']; ?>">
                    <?php echo $order['status']; ?>
                </span>
            </p>
            <p style="margin-top:10px;"><strong>Ngày tạo:</strong> <?php echo $order['created_at']; ?></p>
            <p style="margin-top:10px;"><strong>Tổng tiền:</strong> <?php echo number_format($order['total_amount'], 0, ',', '.'); ?>đ</p>
        </div>
    </div>
</div>

<div class="admin-box">
    <h3 style="margin-bottom:15px;">Sản phẩm trong đơn</h3>

    <table class="table">
        <tr>
            <th>Ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>

        <?php while($item = $items->fetch_assoc()): ?>
            <tr>
                <td><img src="uploads/<?php echo $item['image']; ?>" width="80"></td>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td><?php echo number_format($item['price'], 0, ',', '.'); ?>đ</td>
                <td><?php echo $item['quantity']; ?></td>
                <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>đ</td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<div style="margin-top:20px;">
    <a class="btn" href="orders.php">Quay lại đơn hàng</a>
</div>

<?php include 'includes/footer.php'; ?>