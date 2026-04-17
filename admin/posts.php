<?php
require_once 'common.php';

$message = '';
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM posts WHERE id=$delete_id");
    header("Location: posts.php");
    exit;
}

if (isset($_POST['save_post'])) {
    $id = (int)($_POST['id'] ?? 0);
    $title = $conn->real_escape_string(trim($_POST['title']));
    $short_description = $conn->real_escape_string(trim($_POST['short_description']));
    $content = $conn->real_escape_string(trim($_POST['content']));
    $image_name = $_POST['old_image'] ?? '';

    if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image_name);
    }

    if ($title === '') {
        $message = 'Vui lòng nhập tiêu đề';
    } else {
        if ($id > 0) {
            $conn->query("
                UPDATE posts SET
                    title='$title',
                    short_description='$short_description',
                    content='$content',
                    image='$image_name'
                WHERE id=$id
            ");
        } else {
            $conn->query("
                INSERT INTO posts (title, short_description, content, image, created_at)
                VALUES ('$title', '$short_description', '$content', '$image_name', NOW())
            ");
        }
        header("Location: posts.php");
        exit;
    }
}

if ($edit_id > 0) {
    $edit_data = $conn->query("SELECT * FROM posts WHERE id=$edit_id")->fetch_assoc();
}

$posts = $conn->query("SELECT * FROM posts ORDER BY id DESC");

admin_header('Quản lý bài viết', 'posts');
?>

<div class="admin-box" style="margin-bottom:20px;">
    <div class="admin-box-header">
        <h2><?php echo $edit_data ? 'Sửa bài viết' : 'Thêm bài viết'; ?></h2>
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
            <label>Mô tả ngắn</label>
            <textarea name="short_description"><?php echo htmlspecialchars($edit_data['short_description'] ?? ''); ?></textarea>
        </div>

        <div class="admin-form-group">
            <label>Nội dung</label>
            <textarea name="content"><?php echo htmlspecialchars($edit_data['content'] ?? ''); ?></textarea>
        </div>

        <div class="admin-form-group">
            <label>Ảnh bài viết</label>
            <input type="file" name="image">
        </div>

        <button class="btn" type="submit" name="save_post">Lưu bài viết</button>
    </form>
</div>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Danh sách bài viết</h2>
    </div>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Ảnh</th>
            <th>Tiêu đề</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = $posts->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td>
                    <?php if(!empty($row['image'])): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($row['image']); ?>" style="width:70px;height:70px;object-fit:cover;border-radius:10px;">
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo $row['created_at']; ?></td>
                <td class="admin-action-cell">
                    <a class="btn" href="posts.php?edit=<?php echo $row['id']; ?>">Sửa</a>
                    <a class="btn btn-cancel" href="posts.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa bài viết này?')">Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php admin_footer(); ?>