<?php
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = (int)$_GET['id'];
$message = "";

$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");

if (!$product) {
    die("Sản phẩm không tồn tại");
}

if (isset($_POST['update_product'])) {
    $category_id = (int)$_POST['category_id'];
    $name = $conn->real_escape_string(trim($_POST['name']));
    $price = (float)$_POST['price'];
    $old_price = $_POST['old_price'] !== '' ? (float)$_POST['old_price'] : 'NULL';
    $short_description = $conn->real_escape_string(trim($_POST['short_description']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $stock = (int)$_POST['stock'];

    $sql_image = "";

    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            $message = "Chỉ chấp nhận file jpg, jpeg, png, webp";
        } else {
            $new_image = time() . '_' . rand(1000,9999) . '.' . $ext;
            move_uploaded_file($tmp, "../uploads/" . $new_image);

            $old_image_path = "../uploads/" . $product['image'];
            if (!empty($product['image']) && file_exists($old_image_path)) {
                unlink($old_image_path);
            }

            $sql_image = ", image = '$new_image'";
        }
    }

    if ($message == "") {
        $sql = "UPDATE products SET
                category_id = $category_id,
                name = '$name',
                price = $price,
                old_price = $old_price,
                short_description = '$short_description',
                description = '$description',
                stock = $stock
                $sql_image
                WHERE id = $id";

        if ($conn->query($sql)) {
            header("Location: products.php");
            exit;
        } else {
            $message = "Cập nhật thất bại";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="/myshop/assets/css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Admin Panel</h2>
        <a href="index.php">Dashboard</a>
        <a href="products.php">Quản lý sản phẩm</a>
        <a href="orders.php">Quản lý đơn hàng</a>
        <a href="revenue.php">Báo cáo doanh thu</a>
        <a href="../index.php">Về trang chủ</a>
        <a href="../logout.php">Đăng xuất</a>
    </aside>

    <main class="admin-content">
        <div class="form-box" style="width:100%; max-width:700px;">
            <h2>Sửa sản phẩm</h2>

            <?php if($message != ""): ?>
                <p style="color:red; margin-bottom:15px;"><?php echo $message; ?></p>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Danh mục</label>
                    <select name="category_id">
                        <?php while($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php if($cat['id'] == $product['category_id']) echo 'selected'; ?>>
                                <?php echo $cat['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Giá mới</label>
                    <input type="number" name="price" value="<?php echo $product['price']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Giá cũ</label>
                    <input type="number" name="old_price" value="<?php echo $product['old_price']; ?>">
                </div>

                <div class="form-group">
                    <label>Ảnh hiện tại</label><br>
                    <img src="../uploads/<?php echo $product['image']; ?>" width="120">
                </div>

                <div class="form-group">
                    <label>Đổi ảnh mới</label>
                    <input type="file" name="image">
                </div>

                <div class="form-group">
                    <label>Mô tả ngắn</label>
                    <textarea name="short_description"><?php echo htmlspecialchars($product['short_description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Mô tả chi tiết</label>
                    <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Tồn kho</label>
                    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
                </div>

                <button class="btn" type="submit" name="update_product">Cập nhật sản phẩm</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>