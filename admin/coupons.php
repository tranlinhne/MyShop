<?php
require_once 'common.php';

$message = '';
$edit_id = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit_data = null;

if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM coupons WHERE id=$delete_id");
    header("Location: coupons.php");
    exit;
}

if (isset($_POST['save_coupon'])) {
    $id = (int)($_POST['id'] ?? 0);
    $code = strtoupper(trim($_POST['code']));
    $discount_percent = (int)$_POST['discount_percent'];
    $min_order_value = (float)$_POST['min_order_value'];
    $status = isset($_POST['status']) ? 1 : 0;

    $code_safe = $conn->real_escape_string($code);

    if ($code === '') {
        $message = 'Vui lòng nhập mã giảm giá';
    } else {
        if ($id > 0) {
            $conn->query("
                UPDATE coupons SET
                    code='$code_safe',
                    discount_percent=$discount_percent,
                    min_order_value=$min_order_value,
                    status=$status
                WHERE id=$id
            ");
        } else {
            $conn->query("
                INSERT INTO coupons (code, discount_percent, min_order_value, status)
                VALUES ('$code_safe', $discount_percent, $min_order_value, $status)
            ");
        }
        header("Location: coupons.php");
        exit;
    }
}

if ($edit_id > 0) {
    $edit_data = $conn->query("SELECT * FROM coupons WHERE id=$edit_id")->fetch_assoc();
}

$coupons = $conn->query("SELECT * FROM coupons ORDER BY id DESC");

admin_header('Quản lý mã giảm giá', 'coupons');
?>

<div class="admin-grid-2">
    <div class="admin-box">
        <div class="admin-box-header">
            <h2><?php echo $edit_data ? 'Sửa mã giảm giá' : 'Thêm mã giảm giá'; ?></h2>
        </div>

        <?php if ($message): ?>
            <div class="admin-alert"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" class="admin-form-grid">
            <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? 0; ?>">

            <div class="admin-form-group">
                <label>Mã giảm giá</label>
                <input type="text" name="code" value="<?php echo htmlspecialchars($edit_data['code'] ?? ''); ?>">
            </div>

            <div class="admin-form-group">
                <label>Phần trăm giảm</label>
                <input type="number" name="discount_percent" value="<?php echo $edit_data['discount_percent'] ?? 0; ?>">
            </div>

            <div class="admin-form-group">
                <label>Đơn tối thiểu</label>
                <input type="number" step="0.01" name="min_order_value" value="<?php echo $edit_data['min_order_value'] ?? 0; ?>">
            </div>

            <div class="admin-form-group">
                <label><input type="checkbox" name="status" <?php if(($edit_data['status'] ?? 1) == 1) echo 'checked'; ?>> Kích hoạt</label>
            </div>

            <button class="btn" type="submit" name="save_coupon">Lưu mã</button>
        </form>
    </div>

    <div class="admin-box">
        <div class="admin-box-header">
            <h2>Danh sách mã giảm giá</h2>
        </div>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Mã</th>
                <th>Giảm</th>
                <th>Đơn tối thiểu</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
            <?php while($row = $coupons->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars($row['code']); ?></strong></td>
                    <td><?php echo $row['discount_percent']; ?>%</td>
                    <td><?php echo number_format($row['min_order_value'], 0, ',', '.'); ?>đ</td>
                    <td><?php echo $row['status'] ? 'Hoạt động' : 'Tắt'; ?></td>
                    <td class="admin-action-cell">
                        <a class="btn" href="coupons.php?edit=<?php echo $row['id']; ?>">Sửa</a>
                        <a class="btn btn-cancel" href="coupons.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Xóa mã này?')">Xóa</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<?php admin_footer(); ?>