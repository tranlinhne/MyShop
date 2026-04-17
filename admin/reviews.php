<?php
require_once 'common.php';

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM reviews WHERE id=$delete_id");
    header("Location: reviews.php");
    exit;
}

$reviews = $conn->query("
    SELECT reviews.*, users.full_name, products.name AS product_name
    FROM reviews
    LEFT JOIN users ON reviews.user_id = users.id
    LEFT JOIN products ON reviews.product_id = products.id
    ORDER BY reviews.id DESC
");

admin_header('Quản lý đánh giá', 'reviews');
?>

<div class="admin-box">
    <div class="admin-box-header">
        <h2>Danh sách đánh giá sản phẩm</h2>
    </div>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Người dùng</th>
            <th>Sản phẩm</th>
            <th>Số sao</th>
            <th>Bình luận</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
        </tr>
        <?php while($row = $reviews->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['full_name'] ?? 'Không rõ'); ?></td>
                <td><?php echo htmlspecialchars($row['product_name'] ?? 'Không rõ'); ?></td>
                <td><?php echo (int)$row['rating']; ?>/5</td>
                <td style="max-width:300px; white-space:normal;">
                    <?php echo nl2br(htmlspecialchars($row['comment'])); ?>
                </td>
                <td><?php echo $row['created_at']; ?></td>
                <td class="admin-action-cell">
                    <a class="btn btn-cancel" href="reviews.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa đánh giá này?')">Xóa</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php admin_footer(); ?>