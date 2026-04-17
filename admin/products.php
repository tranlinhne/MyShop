<?php
require_once 'common.php';

$message = '';
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE id = $delete_id");
    header("Location: products.php");
    exit;
}

if (isset($_POST['save_product'])) {
    $id = (int)($_POST['id'] ?? 0);
    $name = $conn->real_escape_string(trim($_POST['name']));
    $category_id = (int)$_POST['category_id'];
    $price = (float)$_POST['price'];
    $old_price = (float)$_POST['old_price'];
    $stock = (int)$_POST['stock'];
    $short_description = $conn->real_escape_string(trim($_POST['short_description']));
    $description = $conn->real_escape_string(trim($_POST['description']));
    $image_name = $_POST['old_image'] ?? '';

    if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
    }

    if ($name === '' || $category_id <= 0) {
        $message = 'Vui lòng nhập đủ thông tin sản phẩm';
    } else {
        if ($id > 0) {
            $conn->query("
                UPDATE products SET
                    name='$name',
                    category_id=$category_id,
                    price=$price,
                    old_price=$old_price,
                    stock=$stock,
                    short_description='$short_description',
                    description='$description',
                    image='$image_name'
                WHERE id=$id
            ");
        } else {
            $conn->query("
                INSERT INTO products (name, category_id, price, old_price, stock, short_description, description, image)
                VALUES ('$name', $category_id, $price, $old_price, $stock, '$short_description', '$description', '$image_name')
            ");
        }
        header("Location: products.php");
        exit;
    }
}

if ($edit_id > 0) {
    $edit_data = $conn->query("SELECT * FROM products WHERE id = $edit_id")->fetch_assoc();
}

$keyword = trim($_GET['keyword'] ?? '');
$category_filter = (int)($_GET['category_id'] ?? 0);

$where = " WHERE 1=1 ";
if ($keyword !== '') {
    $keyword_safe = $conn->real_escape_string($keyword);
    $where .= " AND products.name LIKE '%$keyword_safe%'";
}
if ($category_filter > 0) {
    $where .= " AND products.category_id = $category_filter";
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$products = $conn->query("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    $where
    ORDER BY products.id DESC
");

admin_header('Quản lý sản phẩm', 'products');
?>

<div class="admin-box" style="margin-bottom:20px;">
    <div class="admin-box-header">
        <h2>Tìm kiếm sản phẩm</h2>
    </div>

    <form method="GET" class="admin-filter-row admin-filter-row-wrap">
        <input type="text" name="keyword" placeholder="Nhập tên sản phẩm..." value="<?php echo htmlspecialchars($keyword); ?>">

        <select name="category_id">
            <option value="0">Tất cả danh mục</option>
            <?php
            $categories_filter = $conn->query("SELECT * FROM categories ORDER BY name ASC");
            while($cat = $categories_filter->fetch_assoc()):
            ?>
                <option value="<?php echo $cat['id']; ?>" <?php if($category_filter == $cat['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button class="btn" type="submit">Lọc</button>
        <a class="btn btn-secondary" href="products.php">Làm mới</a>
    </form>
</div>

<div class="admin-box" style="margin-bottom:20px;">
    <div class="admin-box-header">
        <h2><?php echo $edit_data ? 'Sửa sản phẩm' : 'Thêm sản phẩm'; ?></h2>
    </div>

    <?php if ($message): ?>
        <div class="admin-alert"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="admin-form-grid admin-form-grid-2">
        <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? 0; ?>">
        <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($edit_data['image'] ?? ''); ?>">

        <div class="admin-form-group">
            <label>Tên sản phẩm</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($edit_data['name'] ?? ''); ?>">
        </div>

        <div class="admin-form-group">
            <label>Danh mục</label>
            <select name="category_id">
                <option value="0">Chọn danh mục</option>
                <?php
                $categories_for_form = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                while($cat = $categories_for_form->fetch_assoc()):
                ?>
                    <option value="<?php echo $cat['id']; ?>" <?php if (($edit_data['category_id'] ?? 0) == $cat['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="admin-form-group">
            <label>Giá mới</label>
            <input type="number" name="price" step="0.01" value="<?php echo $edit_data['price'] ?? 0; ?>">
        </div>

        <div class="admin-form-group">
            <label>Giá cũ</label>
            <input type="number" name="old_price" step="0.01" value="<?php echo $edit_data['old_price'] ?? 0; ?>">
        </div>

        <div class="admin-form-group">
            <label>Tồn kho</label>
            <input type="number" name="stock" value="<?php echo $edit_data['stock'] ?? 0; ?>">
        </div>

        <div class="admin-form-group">
            <label>Ảnh sản phẩm</label>
            <input type="file" name="image">
        </div>

        <div class="admin-form-group admin-span-2">
            <label>Mô tả ngắn</label>
            <textarea name="short_description"><?php echo htmlspecialchars($edit_data['short_description'] ?? ''); ?></textarea>
        </div>

        <div class="admin-form-group admin-span-2">
            <label>Mô tả chi tiết</label>
            <textarea name="description"><?php echo htmlspecialchars($edit_data['description'] ?? ''); ?></textarea>
        </div>

        <div class="admin-span-2">
            <button class="btn" type="submit" name="save_product">Lưu sản phẩm</button>
        </div>
    </form>
</div>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Danh sách sản phẩm</h2>
    </div>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Ảnh</th>
            <th>Tên</th>
            <th>Danh mục</th>
            <th>Giá</th>
            <th>Tồn</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = $products->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if (!empty($row['image'])): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" style="width:70px;height:70px;object-fit:cover;border-radius:10px;">
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                <td><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</td>
                <td><?php echo $row['stock']; ?></td>
                <td class="admin-action-cell">
                    <a class="btn" href="products.php?edit=<?php echo $row['id']; ?>">Sửa</a>
                    <a class="btn" href="product-images.php?product_id=<?php echo $row['id']; ?>">Ảnh phụ</a>
                    <a class="btn btn-cancel" href="products.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php admin_footer(); ?>