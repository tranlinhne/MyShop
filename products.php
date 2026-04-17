<?php
include 'config/db.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$price_range = isset($_GET['price_range']) ? $_GET['price_range'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$limit = 8;
$offset = ($page - 1) * $limit;

$categories = $conn->query("SELECT * FROM categories ORDER BY id ASC");

$where = " WHERE 1=1 ";

if ($keyword != '') {
    $keyword_safe = $conn->real_escape_string($keyword);
    $where .= " AND name LIKE '%$keyword_safe%'";
}

if ($category > 0) {
    $where .= " AND category_id = $category";
}

if ($price_range == 'duoi-1') {
    $where .= " AND price < 1000000";
} elseif ($price_range == '1-5') {
    $where .= " AND price BETWEEN 1000000 AND 5000000";
} elseif ($price_range == '5-10') {
    $where .= " AND price BETWEEN 5000000 AND 10000000";
} elseif ($price_range == 'tren-10') {
    $where .= " AND price > 10000000";
}

$order_by = " ORDER BY id DESC ";
if ($sort == 'price_asc') {
    $order_by = " ORDER BY price ASC ";
} elseif ($sort == 'price_desc') {
    $order_by = " ORDER BY price DESC ";
} elseif ($sort == 'name_asc') {
    $order_by = " ORDER BY name ASC ";
} elseif ($sort == 'oldest') {
    $order_by = " ORDER BY id ASC ";
}

$count_sql = "SELECT COUNT(*) AS total FROM products" . $where;
$count_result = $conn->query($count_sql);
$total_products = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $limit);

$sql = "SELECT * FROM products" . $where . $order_by . " LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

function buildQuery($overrides = []) {
    $params = $_GET;
    foreach ($overrides as $key => $value) {
        $params[$key] = $value;
    }
    return http_build_query($params);
}

include 'includes/header.php';
?>

<div class="page-wrap">
    <h2 class="section-title">Tất cả sản phẩm</h2>

    <div class="pretty-box filter-box-v2">
        <form method="GET">
            <div class="filter-grid-v2">
                <div class="filter-field-v2">
                    <label>Từ khóa</label>
                    <input type="text" name="keyword" placeholder="Nhập tên sản phẩm..." value="<?php echo htmlspecialchars($keyword); ?>">
                </div>

                <div class="filter-field-v2">
                    <label>Danh mục</label>
                    <select name="category">
                        <option value="0">Tất cả danh mục</option>
                        <?php if($categories): ?>
                            <?php while($cat = $categories->fetch_assoc()): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php if($category == $cat['id']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="filter-field-v2">
                    <label>Khoảng giá</label>
                    <select name="price_range">
                        <option value="">Tất cả mức giá</option>
                        <option value="duoi-1" <?php if($price_range == 'duoi-1') echo 'selected'; ?>>Dưới 1 triệu</option>
                        <option value="1-5" <?php if($price_range == '1-5') echo 'selected'; ?>>1 - 5 triệu</option>
                        <option value="5-10" <?php if($price_range == '5-10') echo 'selected'; ?>>5 - 10 triệu</option>
                        <option value="tren-10" <?php if($price_range == 'tren-10') echo 'selected'; ?>>Trên 10 triệu</option>
                    </select>
                </div>

                <div class="filter-field-v2">
                    <label>Sắp xếp</label>
                    <select name="sort">
                        <option value="newest" <?php if($sort == 'newest') echo 'selected'; ?>>Mới nhất</option>
                        <option value="oldest" <?php if($sort == 'oldest') echo 'selected'; ?>>Cũ nhất</option>
                        <option value="price_asc" <?php if($sort == 'price_asc') echo 'selected'; ?>>Giá tăng dần</option>
                        <option value="price_desc" <?php if($sort == 'price_desc') echo 'selected'; ?>>Giá giảm dần</option>
                        <option value="name_asc" <?php if($sort == 'name_asc') echo 'selected'; ?>>Tên A-Z</option>
                    </select>
                </div>

                <div class="filter-btn-v2">
                    <button class="btn" type="submit">Lọc sản phẩm</button>
                </div>
            </div>
        </form>
    </div>

    <div class="page-meta-row">
        <span>Có <strong><?php echo $total_products; ?></strong> sản phẩm</span>
    </div>

    <?php if($result && $result->num_rows > 0): ?>
        <div class="product-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="card-badges">
                        <span class="badge-sale">Giảm giá</span>
                        <?php if($row['category_id'] == 1 || $row['category_id'] == 2): ?>
                            <span class="badge-installment">Trả góp 0%</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-image-wrap">
                        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    </div>

                    <div class="product-name"><?php echo htmlspecialchars($row['name']); ?></div>

                    <div class="product-meta">
                        <?php if($row['stock'] > 0): ?>
                            <span class="in-stock">Còn hàng</span>
                        <?php else: ?>
                            <span class="out-label">Hết hàng</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-price-block">
                        <span class="price"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</span>
                        <span class="old-price"><?php echo number_format($row['old_price'], 0, ',', '.'); ?>đ</span>
                    </div>

                    <div class="product-card-actions">
                        <a class="btn card-btn" href="product-detail.php?id=<?php echo $row['id']; ?>">Xem chi tiết</a>
                        <a class="btn btn-compare card-btn" href="compare.php?id1=<?php echo $row['id']; ?>">So sánh</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($page > 1): ?>
                    <a href="products.php?<?php echo buildQuery(['page' => $page - 1]); ?>">« Trước</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="products.php?<?php echo buildQuery(['page' => $i]); ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="products.php?<?php echo buildQuery(['page' => $page + 1]); ?>">Sau »</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="products-empty">Không tìm thấy sản phẩm phù hợp.</div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>