<?php
$page_title = 'Your Cart';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$cart  = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $in  = implode(',', $ids);
    $res = $conn->query("SELECT * FROM products WHERE product_id IN ($in)");
    while ($p = $res->fetch_assoc()) {
        $qty = (int)($cart[$p['product_id']] ?? 0);
        if ($qty <= 0) continue;
        $sub = $p['price'] * $qty;
        $total += $sub;
        $items[] = ['p' => $p, 'qty' => $qty, 'sub' => $sub];
    }
}
?>

<div class="container">
    <div class="section-head" style="margin-top:8px;">
        <h1>Your Cart</h1>
        <p class="muted"><?= count($items) ?> item<?= count($items)===1?'':'s' ?></p>
    </div>

    <?php if (!$items): ?>
        <div class="empty-state">
            <i class="fa-solid fa-bag-shopping"></i>
            <h3>Your cart is empty.</h3>
            <p>Discover something worth wearing tonight.</p>
            <a class="btn btn-gold" href="<?= e(base_url('products/index.php')) ?>">Shop the collection</a>
        </div>
    <?php else: ?>
        <div class="cart-grid">
            <div class="cart-list">
                <?php foreach ($items as $it):
                    $p   = $it['p'];
                    $img = $p['image_url'] ?: 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600';
                ?>
                    <div class="cart-item">
                        <div class="cart-thumb" style="background-image:url('<?= e($img) ?>')"></div>
                        <div class="cart-info">
                            <span class="brand"><?= e($p['brand']) ?></span>
                            <h4><?= e($p['name']) ?></h4>
                            <p class="muted">Rs. <?= number_format($p['price'], 0) ?> · Subtotal: <strong style="color:var(--gold)">Rs. <?= number_format($it['sub'], 0) ?></strong></p>
                        </div>
                        <div class="cart-actions">
                            <input class="qty-input" type="number" min="0" value="<?= (int)$it['qty'] ?>"
                                   onchange="updateQty(<?= (int)$p['product_id'] ?>, this.value)">
                            <a class="btn btn-danger btn-sm" href="remove_item.php?id=<?= (int)$p['product_id'] ?>">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <aside class="summary">
                <h3>Order Summary</h3>
                <div class="row-line"><span>Subtotal</span><span>Rs. <?= number_format($total, 0) ?></span></div>
                <div class="row-line"><span>Shipping</span><span class="muted">Calculated next</span></div>
                <div class="row-line total"><span>Total</span><span>Rs. <?= number_format($total, 0) ?></span></div>

                <a class="btn btn-gold btn-block" style="margin-top:18px;" href="<?= e(base_url('orders/checkout.php')) ?>">
                    <i class="fa-solid fa-lock"></i> Proceed to Checkout
                </a>
                <a class="btn btn-ghost btn-block" style="margin-top:10px;" href="<?= e(base_url('products/index.php')) ?>">Continue Shopping</a>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
