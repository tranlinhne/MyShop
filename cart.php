<?php include 'includes/header.php'; ?>

<?php
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$message = "";

if (isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    $product_check = $conn->query("SELECT stock FROM products WHERE id = $product_id");
    $product_data = $product_check->fetch_assoc();
    $stock = $product_data['stock'];

    $check = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");

    $current_qty = 0;
    if ($check->num_rows > 0) {
        $cart_row = $check->fetch_assoc();
        $current_qty = $cart_row['quantity'];
    }

    if ($stock <= 0) {
        echo "<script>alert('Sản phẩm đã hết hàng'); window.location='products.php';</script>";
        exit;
    }

    if (($current_qty + $quantity) > $stock) {
        echo "<script>alert('Số lượng vượt quá tồn kho'); window.location='product-detail.php?id=$product_id';</script>";
        exit;
    }

    if ($current_qty > 0) {
        $conn->query("UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id");
    } else {
        $conn->query("INSERT INTO cart(user_id, product_id, quantity) VALUES($user_id, $product_id, $quantity)");
    }

    echo "<script>alert('Đã thêm vào giỏ hàng'); window.location='cart.php';</script>";
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM cart WHERE id = $id AND user_id = $user_id");
    header("Location: cart.php");
    exit;
}

$total = 0;
$discount = 0;
$final_total = 0;

$sql = "SELECT cart.*, products.name, products.price, products.image
        FROM cart
        JOIN products ON cart.product_id = products.id
        WHERE cart.user_id = $user_id";

$result = $conn->query($sql);

$cart_rows = [];
while ($row = $result->fetch_assoc()) {
    $cart_rows[] = $row;
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
}

if (isset($_POST['apply_coupon'])) {
    $coupon_code = strtoupper(trim($_POST['coupon_code']));
    $coupon_code_safe = $conn->real_escape_string($coupon_code);

    $coupon = $conn->query("SELECT * FROM coupons WHERE code = '$coupon_code_safe' AND status = 1")->fetch_assoc();

    if ($coupon) {
        if ($total >= $coupon['min_order_value']) {
            $discount = ($total * $coupon['discount_percent']) / 100;
            $_SESSION['coupon_code'] = $coupon['code'];
            $_SESSION['discount_amount'] = $discount;
            $message = "Áp dụng mã giảm giá thành công";
        } else {
            $message = "Đơn hàng chưa đủ giá trị tối thiểu để áp dụng mã";
            unset($_SESSION['coupon_code'], $_SESSION['discount_amount']);
        }
    } else {
        $message = "Mã giảm giá không hợp lệ";
        unset($_SESSION['coupon_code'], $_SESSION['discount_amount']);
    }
}

if (isset($_SESSION['discount_amount'])) {
    $discount = $_SESSION['discount_amount'];
}

$final_total = $total - $discount;
if ($final_total < 0) $final_total = 0;
?>

<h2 class="section-title">Giỏ hàng</h2>

<?php if($message != ""): ?>
    <p style="color:green; margin-bottom:15px;"><?php echo $message; ?></p>
<?php endif; ?>

<table class="table">
    <tr>
        <th>Ảnh</th>
        <th>Tên sản phẩm</th>
        <th>Giá</th>
        <th>Số lượng</th>
        <th>Thành tiền</th>
        <th>Hành động</th>
    </tr>

<?php foreach ($cart_rows as $row): 
    $subtotal = $row['price'] * $row['quantity'];
?>
    <tr>
        <td><img src="uploads/<?php echo $row['image']; ?>" width="80"></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</td>
        <td><?php echo $row['quantity']; ?></td>
        <td><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</td>
        <td><a href="cart.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a></td>
    </tr>
<?php endforeach; ?>

    <tr>
        <td colspan="4"><strong>Tổng cộng</strong></td>
        <td colspan="2"><strong><?php echo number_format($total, 0, ',', '.'); ?>đ</strong></td>
    </tr>
    <tr>
        <td colspan="4"><strong>Giảm giá</strong></td>
        <td colspan="2"><strong>- <?php echo number_format($discount, 0, ',', '.'); ?>đ</strong></td>
    </tr>
    <tr>
        <td colspan="4"><strong>Thanh toán</strong></td>
        <td colspan="2"><strong><?php echo number_format($final_total, 0, ',', '.'); ?>đ</strong></td>
    </tr>
</table>

<div class="form-box" style="width:100%; max-width:500px; margin-left:0;">
    <h2>Áp dụng mã giảm giá</h2>
    <form method="POST">
        <div class="form-group">
            <label>Mã giảm giá</label>
            <input type="text" name="coupon_code" placeholder="Ví dụ: SALE10">
        </div>
        <button class="btn" type="submit" name="apply_coupon">Áp dụng</button>
    </form>
</div>

<?php if ($total > 0): ?>
    <a class="btn" href="checkout.php">Tiến hành thanh toán</a>
<?php else: ?>
    <p style="margin-top:20px;">Giỏ hàng đang trống.</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>