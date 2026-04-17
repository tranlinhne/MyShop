<?php
require_once 'common.php';

$message = '';
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id = $delete_id");
    header("Location: categories.php");
    exit;
}

if (isset($_POST['save_category'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $name_safe = $conn->real_escape_string($name);
    $desc_safe = $conn->real_escape_string($description);
    $id = (int)($_POST['id'] ?? 0);

    if ($name === '') {
        $message = 'Vui lòng nhập tên danh mục';
    } else {
        if ($id > 0) {
            $conn->query("UPDATE categories SET name='$name_safe', description='$desc_safe' WHERE id=$id");
        } else {
            $conn->query("INSERT INTO categories (name, description) VALUES ('$name_safe', '$desc_safe')");
        }
        header("Location: categories.php");
        exit;
    }
}

if ($edit_id > 0) {
    $edit_data = $conn->query("SELECT * FROM categories WHERE id = $edit_id")->fetch_assoc();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC");

admin_header('Quản lý danh mục', 'categories');
?>

<div class="admin-grid-2">
    <div class="admin-box">
        <div class="admin-box-header">
            <h2><?php echo $edit_data ? 'Sửa danh mục' : 'Thêm danh mục'; ?></h2>
        </div>

        <?php if ($message): ?>
            <div class="admin-alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" class="admin-form-grid">
            <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? 0; ?>">

            <div class="admin-form-group">
                <label>Tên danh mục</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($edit_data['name'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
                <label>Mô tả</label>
                <textarea name="description"><?php echo htmlspecialchars($edit_data['description'] ?? ''); ?></textarea>
            </div>

            <button class="btn" type="submit" name="save_category">Lưu danh mục</button>
        </form>
    </div>

    <div class="admin-box">
        <div class="admin-box-header">
            <h2>Danh sách danh mục</h2>
        </div>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Mô tả</th>
                <th>Hành động</th>
            </tr>
            <?php while($row = $categories->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td class="admin-action-cell">
                        <a class="btn" href="categories.php?edit=<?php echo $row['id']; ?>">Sửa</a>
                        <a class="btn btn-cancel" href="categories.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa danh mục này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php admin_footer(); ?>