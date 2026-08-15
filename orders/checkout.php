<?php
$page_title = 'Checkout';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/auth_check.php';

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

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1>Checkout</h1>

    <?php if (!$items): ?>
        <div class="empty-state">
            <i class="fa-solid fa-bag-shopping"></i>
            <h3>Your cart is empty.</h3>
            <a class="btn btn-gold" href="<?= e(base_url('products/index.php')) ?>">Browse fragrances</a>
        </div>
    <?php else: ?>
        <form action="place_order.php" method="POST">
            <div class="cart-grid">

                <div>
                    <div class="panel">
                        <h3>Shipping address</h3>
                        <div class="field">
                            <label>Full address</label>
                            <textarea class="input" name="address" placeholder="House, street, area, city" required><?= e($_SESSION['username'] ?? '') ?> — </textarea>
                        </div>
                    </div>

                    <div class="panel">
                        <h3>Payment method</h3>
                        <label style="display:flex; gap:10px; align-items:center; padding:14px; border:1px solid var(--line); border-radius:10px; margin-bottom:10px; cursor:pointer;">
                            <input type="radio" name="payment_method" value="cod" checked>
                            <span style="flex:1">
                                <strong>Cash on Delivery</strong><br>
                                <span class="muted" style="font-size:.82rem">Pay when your order arrives.</span>
                            </span>
                            <i class="fa-solid fa-money-bill-wave" style="color:var(--gold); font-size:1.4rem"></i>
                        </label>
                        <label style="display:flex; gap:10px; align-items:center; padding:14px; border:1px solid var(--line); border-radius:10px; margin-bottom:10px; cursor:pointer;">
                            <input type="radio" name="payment_method" value="card">
                            <span style="flex:1">
                                <strong>Credit / Debit Card</strong><br>
                                <span class="muted" style="font-size:.82rem">Simulated for demo purposes.</span>
                            </span>
                            <i class="fa-solid fa-credit-card" style="color:var(--gold); font-size:1.4rem"></i>
                        </label>
                        <label style="display:flex; gap:10px; align-items:center; padding:14px; border:1px solid var(--line); border-radius:10px; cursor:pointer;">
                            <input type="radio" name="payment_method" value="bank">
                            <span style="flex:1">
                                <strong>Bank Transfer</strong><br>
                                <span class="muted" style="font-size:.82rem">Simulated for demo purposes.</span>
                            </span>
                            <i class="fa-solid fa-building-columns" style="color:var(--gold); font-size:1.4rem"></i>
                        </label>
                    </div>

                    <div class="panel">
                        <h3>Items in this order</h3>
                        <div class="table-wrap" style="border:none">
                            <table class="data">
                                <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead>
                                <tbody>
                                <?php foreach ($items as $it): ?>
                                    <tr>
                                        <td><?= e($it['p']['name']) ?></td>
                                        <td><?= (int)$it['qty'] ?></td>
                                        <td>Rs. <?= number_format($it['p']['price'], 0) ?></td>
                                        <td>Rs. <?= number_format($it['sub'], 0) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <aside class="summary">
                    <h3>Order Summary</h3>
                    <div class="row-line"><span>Subtotal</span><span>Rs. <?= number_format($total, 0) ?></span></div>
                    <div class="row-line"><span>Shipping</span><span>Free</span></div>
                    <div class="row-line total"><span>Total</span><span>Rs. <?= number_format($total, 0) ?></span></div>

                    <button class="btn btn-gold btn-block" style="margin-top:18px" type="submit">
                        <i class="fa-solid fa-lock"></i> Place Order
                    </button>
                    <a class="btn btn-ghost btn-block" style="margin-top:10px" href="<?= e(base_url('cart/view_cart.php')) ?>">Back to cart</a>
                </aside>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
