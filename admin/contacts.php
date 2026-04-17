<?php
require_once 'common.php';

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM contacts WHERE id = $delete_id");
    header("Location: contacts.php");
    exit;
}

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$where = '';

if ($keyword !== '') {
    $keyword_safe = $conn->real_escape_string($keyword);
    $where = "WHERE full_name LIKE '%$keyword_safe%' 
              OR email LIKE '%$keyword_safe%' 
              OR subject LIKE '%$keyword_safe%' 
              OR message LIKE '%$keyword_safe%'";
}

$contacts = $conn->query("
    SELECT * 
    FROM contacts
    $where
    ORDER BY id DESC
");

admin_header('Quản lý liên hệ', 'contacts');
?>

<div class="admin-box" style="margin-bottom:20px;">
    <div class="admin-box-header">
        <h2>Tìm kiếm liên hệ</h2>
    </div>

    <form method="GET" class="admin-filter-row">
        <input type="text" name="keyword" placeholder="Nhập tên, email, chủ đề..." value="<?php echo htmlspecialchars($keyword); ?>">
        <button class="btn" type="submit">Tìm</button>
        <a class="btn btn-secondary" href="contacts.php">Làm mới</a>
    </form>
</div>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Danh sách liên hệ khách gửi</h2>
    </div>

    <?php if ($contacts && $contacts->num_rows > 0): ?>
        <table class="table">
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Chủ đề</th>
                <th>Nội dung</th>
                <th>Ngày gửi</th>
                <th>Hành động</th>
            </tr>

            <?php while($row = $contacts->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td class="admin-message-cell">
                        <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                    </td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td class="admin-action-cell">
                        <a class="btn btn-cancel" href="contacts.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa liên hệ này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <div class="admin-empty-state">Chưa có liên hệ nào.</div>
    <?php endif; ?>
</div>

<?php admin_footer(); ?>