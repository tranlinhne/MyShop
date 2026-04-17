<?php
include '../config/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$message = "";
$categories = $conn->query("SELECT * FROM categories");

if (isset($_POST['add_product'])) {
    $category_id = (int)$_POST['category_id'];
    $name = $conn->real_escape_string(trim($_POST['name']));
    $price = (float)$_POST['price'];
    $old_price = $_POST['old_price'] !== '' ? (float)$_POST['old_price'] : 'NULL';
    $short_description = $conn->real_escape_string(trim($_POST['short_description']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $stock = (int)$_POST['stock'];

    $image_name = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    if ($image_name == "") {
        $message = "Vui lòng chọn ảnh";
    } else {
        $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            $message = "Chỉ chấp nhận file jpg, jpeg, png, webp";
        } else {
            $new_image = time() . '_' . rand(1000,9999) . '.' . $ext;
            move_uploaded_file($tmp, "../uploads/" . $new_image);

            $sql = "INSERT INTO products(category_id, name, price, old_price, image, short_description, description, stock)
                    VALUES($category_id, '$name', $price, $old_price, '$new_image', '$short_description', '$description', $stock)";

            if ($conn->query($sql)) {
                header("Location: products.php");
                exit;
            } else {
                $message = "Thêm sản phẩm thất bại";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm</title>
    <link rel="stylesheet" href="/myshop/assets/css/style.css">
</head>
<body>
<div class="admin-layout">
    <aside class="admin-sidebar">
        <h2>Admin Panel</h2>
        <a href="index.php">Dashboard</a>
        <a href="products.php">Quản lý sản phẩm</a>
        <a href="orders.php">Quản lý đơn hàng</a>
        <a href="../index.php">Về trang chủ</a>
        <a href="../logout.php">Đăng xuất</a>
    </aside>

    <main class="admin-content">
        <div class="form-box" style="width:100%; max-width:700px;">
            <h2>Thêm sản phẩm</h2>

            <?php if($message != ""): ?>
                <p style="color:red; margin-bottom:15px;"><?php echo $message; ?></p>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Danh mục</label>
                    <select name="category_id">
                        <?php while($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Giá mới</label>
                    <input type="number" name="price" required>
                </div>

                <div class="form-group">
                    <label>Giá cũ</label>
                    <input type="number" name="old_price">
                </div>

                <div class="form-group">
                    <label>Ảnh sản phẩm</label>
                    <input type="file" name="image" required>
                </div>

                <div class="form-group">
                    <label>Mô tả ngắn</label>
                    <textarea name="short_description"></textarea>
                </div>

                <div class="form-group">
                    <label>Mô tả chi tiết</label>
                    <textarea name="description"></textarea>
                </div>

                <div class="form-group">
                    <label>Tồn kho</label>
                    <input type="number" name="stock" required>
                </div>

                <button class="btn" type="submit" name="add_product">Thêm sản phẩm</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>