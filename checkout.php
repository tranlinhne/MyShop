<?php include 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$sqlCart = "SELECT cart.*, products.name, products.price
            FROM cart
            JOIN products ON cart.product_id = products.id
            WHERE cart.user_id = $user_id";

$cartResult = $conn->query($sqlCart);

$total = 0;
$discount = isset($_SESSION['discount_amount']) ? $_SESSION['discount_amount'] : 0;
$cartItems = [];

while ($item = $cartResult->fetch_assoc()) {
    $cartItems[] = $item;
    $total += $item['price'] * $item['quantity'];
}

$final_total = $total - $discount;
if ($final_total < 0) $final_total = 0;

if (count($cartItems) == 0) {
    echo "<p>Giỏ hàng trống. <a href='products.php'>Quay lại mua hàng</a></p>";
    include 'includes/footer.php';
    exit;
}

if (isset($_POST['place_order'])) {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    foreach ($cartItems as $item) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];

        $product_check = $conn->query("SELECT stock FROM products WHERE id = $product_id");
        $product_data = $product_check->fetch_assoc();

        if ($product_data['stock'] < $quantity) {
            echo "<script>alert('Có sản phẩm trong giỏ vượt quá tồn kho'); window.location='cart.php';</script>";
            exit;
        }
    }

    $conn->query("INSERT INTO orders(user_id, full_name, phone, address, total_amount)
                  VALUES($user_id, '$full_name', '$phone', '$address', $final_total)");

    $order_id = $conn->insert_id;

    foreach ($cartItems as $item) {
        $product_id = $item['product_id'];
        $price = $item['price'];
        $quantity = $item['quantity'];

        $conn->query("INSERT INTO order_items(order_id, product_id, price, quantity)
                      VALUES($order_id, $product_id, $price, $quantity)");

        $conn->query("UPDATE products SET stock = stock - $quantity WHERE id = $product_id");
    }

    $conn->query("DELETE FROM cart WHERE user_id = $user_id");
    unset($_SESSION['coupon_code'], $_SESSION['discount_amount']);

    echo "<script>alert('Đặt hàng thành công'); window.location='orders.php';</script>";
    exit;
}
?>

<div class="form-box">
    <h2>Thanh toán</h2>
    <p style="margin-bottom:10px;"><strong>Tổng tiền:</strong> <?php echo number_format($total, 0, ',', '.'); ?>đ</p>
    <p style="margin-bottom:10px;"><strong>Giảm giá:</strong> - <?php echo number_format($discount, 0, ',', '.'); ?>đ</p>
    <p style="margin-bottom:15px;"><strong>Cần thanh toán:</strong> <?php echo number_format($final_total, 0, ',', '.'); ?>đ</p>

    <form method="POST">
        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="full_name" required>
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <input type="text" name="phone" required>
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <textarea name="address" required></textarea>
        </div>

        <button class="btn" type="submit" name="place_order">Đặt hàng</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>