<?php
require_once 'common.php';

$product_id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

$product = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();
if (!$product) {
    header("Location: products.php");
    exit;
}

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM product_images WHERE id=$delete_id AND product_id=$product_id");
    header("Location: product-images.php?product_id=" . $product_id);
    exit;
}

if (isset($_POST['save_image']) && isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
    $image_name = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
    $conn->query("INSERT INTO product_images (product_id, image) VALUES ($product_id, '$image_name')");
    header("Location: product-images.php?product_id=" . $product_id);
    exit;
}

$images = $conn->query("SELECT * FROM product_images WHERE product_id=$product_id ORDER BY id DESC");

admin_header('Ảnh phụ sản phẩm', 'products');
?>

<div class="admin-box" style="margin-bottom:20px;">
    <div class="admin-box-header">
        <h2>Ảnh phụ của: <?php echo htmlspecialchars($product['name']); ?></h2>
    </div>

    <form method="POST" enctype="multipart/form-data" class="admin-form-grid">
        <div class="admin-form-group">
            <label>Chọn ảnh</label>
            <input type="file" name="image" required>
        </div>
        <button class="btn" type="submit" name="save_image">Thêm ảnh</button>
    </form>
</div>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Danh sách ảnh phụ</h2>
    </div>

    <div class="admin-gallery-grid">
        <?php while($row = $images->fetch_assoc()): ?>
            <div class="admin-gallery-item">
                <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>">
                <a class="btn btn-cancel" href="product-images.php?product_id=<?php echo $product_id; ?>&delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa ảnh này?')">Xóa</a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php admin_footer(); ?>