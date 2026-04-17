<?php
include 'config/db.php';

$id1 = isset($_GET['id1']) ? (int)$_GET['id1'] : 0;
$id2 = isset($_GET['id2']) ? (int)$_GET['id2'] : 0;

$product1 = $id1 > 0 ? $conn->query("SELECT * FROM products WHERE id = $id1")->fetch_assoc() : null;
$product2 = $id2 > 0 ? $conn->query("SELECT * FROM products WHERE id = $id2")->fetch_assoc() : null;

include 'includes/header.php';
?>

<div class="compare-page">
    <h2 class="section-title">So sánh sản phẩm</h2>

    <div class="compare-filter-box">
        <form method="GET">
            <div class="compare-filter-grid">
                <div class="compare-filter-item">
                    <label>Sản phẩm 1</label>
                    <select name="id1">
                        <option value="0">Chọn sản phẩm</option>
                        <?php
                        $allProducts1 = $conn->query("SELECT id, name FROM products ORDER BY name ASC");
                        while($p = $allProducts1->fetch_assoc()):
                        ?>
                            <option value="<?php echo $p['id']; ?>" <?php if($id1 == $p['id']) echo 'selected'; ?>>
                                <?php echo $p['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="compare-filter-item">
                    <label>Sản phẩm 2</label>
                    <select name="id2">
                        <option value="0">Chọn sản phẩm</option>
                        <?php
                        $allProducts2 = $conn->query("SELECT id, name FROM products ORDER BY name ASC");
                        while($p = $allProducts2->fetch_assoc()):
                        ?>
                            <option value="<?php echo $p['id']; ?>" <?php if($id2 == $p['id']) echo 'selected'; ?>>
                                <?php echo $p['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="compare-filter-item compare-filter-btn">
                    <button class="btn" type="submit">So sánh</button>
                </div>
            </div>
        </form>
    </div>

    <?php if($product1 && $product2): ?>
        <div class="compare-result-box">
            <table class="table compare-table">
                <tr>
                    <th>Tiêu chí</th>
                    <th><?php echo $product1['name']; ?></th>
                    <th><?php echo $product2['name']; ?></th>
                </tr>

                <tr>
                    <td>Ảnh</td>
                    <td>
                        <div class="compare-image-wrap">
                            <img src="uploads/<?php echo $product1['image']; ?>" alt="<?php echo htmlspecialchars($product1['name']); ?>">
                        </div>
                    </td>
                    <td>
                        <div class="compare-image-wrap">
                            <img src="uploads/<?php echo $product2['image']; ?>" alt="<?php echo htmlspecialchars($product2['name']); ?>">
                        </div>
                    </td>
                </tr>

                <tr>
                    <td>Giá hiện tại</td>
                    <td><span class="compare-price"><?php echo number_format($product1['price'], 0, ',', '.'); ?>đ</span></td>
                    <td><span class="compare-price"><?php echo number_format($product2['price'], 0, ',', '.'); ?>đ</span></td>
                </tr>

                <tr>
                    <td>Giá cũ</td>
                    <td><?php echo number_format($product1['old_price'], 0, ',', '.'); ?>đ</td>
                    <td><?php echo number_format($product2['old_price'], 0, ',', '.'); ?>đ</td>
                </tr>

                <tr>
                    <td>Tồn kho</td>
                    <td><?php echo $product1['stock']; ?></td>
                    <td><?php echo $product2['stock']; ?></td>
                </tr>

                <tr>
                    <td>Mô tả ngắn</td>
                    <td><?php echo $product1['short_description']; ?></td>
                    <td><?php echo $product2['short_description']; ?></td>
                </tr>

                <tr>
                    <td>Chi tiết</td>
                    <td><a class="btn" href="product-detail.php?id=<?php echo $product1['id']; ?>">Xem sản phẩm</a></td>
                    <td><a class="btn" href="product-detail.php?id=<?php echo $product2['id']; ?>">Xem sản phẩm</a></td>
                </tr>
            </table>
        </div>
    <?php else: ?>
        <div class="products-empty">Chọn 2 sản phẩm để bắt đầu so sánh.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>