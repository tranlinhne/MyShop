<?php
require_once 'common.php';

if (isset($_POST['save_user'])) {
    $id = (int)($_POST['id'] ?? 0);
    $full_name = $conn->real_escape_string(trim($_POST['full_name']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $role = $conn->real_escape_string(trim($_POST['role']));
    $password = trim($_POST['password']);

    if ($id > 0) {
        if ($password !== '') {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET full_name='$full_name', email='$email', role='$role', password='$hashed' WHERE id=$id");
        } else {
            $conn->query("UPDATE users SET full_name='$full_name', email='$email', role='$role' WHERE id=$id");
        }
    }

    header("Location: users.php");
    exit;
}

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    if ($delete_id !== (int)$_SESSION['user']['id']) {
        $conn->query("DELETE FROM users WHERE id=$delete_id");
    }
    header("Location: users.php");
    exit;
}

$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;
if ($edit_id > 0) {
    $edit_data = $conn->query("SELECT * FROM users WHERE id=$edit_id")->fetch_assoc();
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");

admin_header('Quản lý người dùng', 'users');
?>

<div class="admin-grid-2">
    <div class="admin-box">
        <div class="admin-box-header">
            <h2><?php echo $edit_data ? 'Sửa người dùng' : 'Danh sách người dùng'; ?></h2>
        </div>

        <?php if ($edit_data): ?>
            <form method="POST" class="admin-form-grid">
                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">

                <div class="admin-form-group">
                    <label>Họ tên</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($edit_data['full_name']); ?>">
                </div>

                <div class="admin-form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($edit_data['email']); ?>">
                </div>

                <div class="admin-form-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="user" <?php if($edit_data['role']=='user') echo 'selected'; ?>>user</option>
                        <option value="admin" <?php if($edit_data['role']=='admin') echo 'selected'; ?>>admin</option>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label>Mật khẩu mới (để trống nếu không đổi)</label>
                    <input type="password" name="password">
                </div>

                <button class="btn" type="submit" name="save_user">Lưu người dùng</button>
            </form>
        <?php else: ?>
            <p>Chọn 1 người dùng ở bảng bên phải để sửa.</p>
        <?php endif; ?>
    </div>

    <div class="admin-box">
        <div class="admin-box-header">
            <h2>Tất cả người dùng</h2>
        </div>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Role</th>
                <th>Ngày tạo</th>
                <th>Hành động</th>
            </tr>
            <?php while($row = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo $row['role']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td class="admin-action-cell">
                        <a class="btn" href="users.php?edit=<?php echo $row['id']; ?>">Sửa</a>
                        <a class="btn btn-cancel" href="users.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa người dùng này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php admin_footer(); ?>