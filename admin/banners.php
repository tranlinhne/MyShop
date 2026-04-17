<?php
require_once 'common.php';

$message = '';
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM banners WHERE id=$delete_id");
    header("Location: banners.php");
    exit;
}

if (isset($_POST['save_banner'])) {
    $id = (int)($_POST['id'] ?? 0);
    $title = $conn->real_escape_string(trim($_POST['title']));
    $subtitle = $conn->real_escape_string(trim($_POST['subtitle']));
    $link = $conn->real_escape_string(trim($_POST['link']));
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $image_name = $_POST['old_image'] ?? '';

    if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
    }

    if ($title === '') {
        $message = 'Vui lòng nhập tiêu đề banner';
    } else {
        if ($id > 0) {
            $conn->query("
                UPDATE banners SET
                    title='$title',
                    subtitle='$subtitle',
                    image='$image_name',
                    link='$link',
                    is_active=$is_active
                WHERE id=$id
            ");
        } else {
            $conn->query("
                INSERT INTO banners (title, subtitle, image, link, is_active)
                VALUES ('$title', '$subtitle', '$image_name', '$link', $is_active)
            ");
        }
        header("Location: banners.php");
        exit;
    }
}

if ($edit_id > 0) {
    $edit_data = $conn->query("SELECT * FROM banners WHERE id=$edit_id")->fetch_assoc();
}

$banners = $conn->query("SELECT * FROM banners ORDER BY id DESC");

admin_header('Quản lý banner', 'banners');
?>

<div class="admin-grid-2">
    <div class="admin-box">
        <div class="admin-box-header">
            <h2><?php echo $edit_data ? 'Sửa banner' : 'Thêm banner'; ?></h2>
        </div>

        <?php if ($message): ?>
            <div class="admin-alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="admin-form-grid">
            <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? 0; ?>">
            <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($edit_data['image'] ?? ''); ?>">

            <div class="admin-form-group">
                <label>Tiêu đề</label>
                <input type="text" name="title" value="<?php echo htmlspecialchars($edit_data['title'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
                <label>Phụ đề</label>
                <input type="text" name="subtitle" value="<?php echo htmlspecialchars($edit_data['subtitle'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
                <label>Link</label>
                <input type="text" name="link" value="<?php echo htmlspecialchars($edit_data['link'] ?? 'products.php'); ?>">
            </div>

            <div class="admin-form-group">
                <label>Ảnh banner</label>
                <input type="file" name="image">
            </div>

            <div class="admin-form-group">
                <label><input type="checkbox" name="is_active" <?php if(($edit_data['is_active'] ?? 1) == 1) echo 'checked'; ?>> Hiển thị</label>
            </div>

            <button class="btn" type="submit" name="save_banner">Lưu banner</button>
        </form>
    </div>

    <div class="admin-box">
        <div class="admin-box-header">
            <h2>Danh sách banner</h2>
        </div>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tiêu đề</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
            <?php while($row = $banners->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td>
                        <?php if(!empty($row['image'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" style="width:100px;height:60px;object-fit:cover;border-radius:10px;">
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo $row['is_active'] ? 'Hiện' : 'Ẩn'; ?></td>
                    <td class="admin-action-cell">
                        <a class="btn" href="banners.php?edit=<?php echo $row['id']; ?>">Sửa</a>
                        <a class="btn btn-cancel" href="banners.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa banner này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php admin_footer(); ?>