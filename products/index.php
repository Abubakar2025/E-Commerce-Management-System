<?php
$page_title = 'Collection';
include __DIR__ . '/../includes/db.php';

$search   = trim($_GET['search']   ?? '');
$category = trim($_GET['category'] ?? '');
$sort     = trim($_GET['sort']     ?? '');
$tier     = trim($_GET['tier']     ?? '');

// Use prepared statement / safe binding (SQL injection-safe)
$sql  = "SELECT * FROM product_view WHERE 1=1";
$params = [];
$types  = '';

if ($search !== '') {
    $sql .= " AND name LIKE ?";
    $params[] = '%' . $search . '%';
    $types   .= 's';
}
if ($category !== '' && ctype_digit($category)) {
    $sql .= " AND category_id = ?";
    $params[] = (int)$category;
    $types   .= 'i';
}
if ($tier !== '' && in_array($tier, ['Premium', 'Mid Range', 'Budget'])) {
    $sql .= " AND price_tier = ?";
    $params[] = $tier;
    $types   .= 's';
}
if ($sort === 'low')       $sql .= " ORDER BY price ASC";
elseif ($sort === 'high')  $sql .= " ORDER BY price DESC";
elseif ($sort === 'new')   $sql .= " ORDER BY created_at DESC";
else                       $sql .= " ORDER BY name ASC";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$cats = $conn->query("SELECT * FROM categories ORDER BY category_name");

include __DIR__ . '/../includes/header.php';
?>

<div class="container">

    <div class="section-head" style="margin-top:8px;">
        <div>
            <h1 style="margin-bottom:4px;">The Collection</h1>
            <p class="muted">Each bottle is hand-poured. None of them are shy.</p>
        </div>
    </div>

    <form class="filters" method="GET">
        <input class="input" type="text" name="search" placeholder="Search a fragrance…" value="<?= e($search) ?>">

        <select class="input" name="category">
            <option value="">All categories</option>
            <?php while($c = $cats->fetch_assoc()): ?>
                <option value="<?= (int)$c['category_id'] ?>" <?= ($category == $c['category_id']) ? 'selected' : '' ?>>
                    <?= e($c['category_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <select class="input" name="tier">
            <option value="">All tiers</option>
            <?php foreach (['Premium','Mid Range','Budget'] as $t): ?>
                <option value="<?= e($t) ?>" <?= $tier === $t ? 'selected' : '' ?>><?= e($t) ?></option>
            <?php endforeach; ?>
        </select>

        <select class="input" name="sort">
            <option value="">Sort: A–Z</option>
            <option value="new"  <?= $sort==='new'  ? 'selected' : '' ?>>Newest</option>
            <option value="low"  <?= $sort==='low'  ? 'selected' : '' ?>>Price: Low → High</option>
            <option value="high" <?= $sort==='high' ? 'selected' : '' ?>>Price: High → Low</option>
        </select>

        <button class="btn btn-gold" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Apply</button>
        <a class="btn btn-ghost" href="<?= e(base_url('products/index.php')) ?>">Reset</a>
    </form>

    <?php if ($result->num_rows === 0): ?>
        <div class="empty-state">
            <i class="fa-solid fa-spray-can-sparkles"></i>
            <h3>No fragrances match your filters.</h3>
            <p>Try clearing the search or browsing the full collection.</p>
            <a class="btn btn-gold" href="<?= e(base_url('products/index.php')) ?>">Show all</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php while($p = $result->fetch_assoc()):
                $img = $p['image_url'] ?: 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600';
                $low = (int)$p['stock'] <= 5;
                $out = (int)$p['stock'] === 0;
            ?>
                <div class="product-card">
                    <div class="product-img" style="background-image:url('<?= e($img) ?>')">
                        <span class="product-tag"><?= e($p['price_tier']) ?></span>
                    </div>
                    <div class="product-body">
                        <span class="brand"><?= e($p['brand']) ?> · <?= e($p['category_name'] ?? 'Unisex') ?></span>
                        <h3><?= e($p['name']) ?></h3>
                        <p class="desc"><?= e(mb_substr($p['description'] ?? '', 0, 110)) ?><?= mb_strlen($p['description'] ?? '') > 110 ? '…' : '' ?></p>
                        <div class="meta">
                            <span class="price">Rs. <?= number_format($p['price'], 0) ?></span>
                            <span class="stock <?= $low ? 'low' : '' ?>">
                                <?= $out ? 'Sold out' : ($low ? 'Only ' . $p['stock'] . ' left' : 'In stock') ?>
                            </span>
                        </div>
                        <button class="btn btn-gold btn-block" onclick="addToCart(<?= (int)$p['product_id'] ?>)" <?= $out ? 'disabled style="opacity:.5;cursor:not-allowed"' : '' ?>>
                            <i class="fa-solid fa-bag-shopping"></i> Add to Cart
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
