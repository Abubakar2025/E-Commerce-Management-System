<?php
$page_title = 'Invoice';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/auth_check.php';

$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$placed = !empty($_GET['placed']);

// Allow only the owner OR an admin to view
$is_admin = ($_SESSION['role'] ?? '') === 'admin';
$user_id  = (int)$_SESSION['user_id'];

$stmt = $conn->prepare("SELECT o.*, u.username, u.email, u.contact
                        FROM orders o INNER JOIN users u ON o.user_id = u.user_id
                        WHERE o.order_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) { http_response_code(404); die("Order not found."); }
if (!$is_admin && (int)$order['user_id'] !== $user_id) {
    http_response_code(403); die("Access denied.");
}

$d = $conn->prepare("SELECT od.*, p.name, p.brand
                     FROM order_details od INNER JOIN products p ON od.product_id = p.product_id
                     WHERE od.order_id = ?");
$d->bind_param("i", $id);
$d->execute();
$items = $d->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
?>

<div class="container">

<?php if ($placed): ?>
    <div class="alert alert-success" style="text-align:center; padding:24px;">
        <i class="fa-solid fa-circle-check" style="font-size:2rem; display:block; margin-bottom:8px;"></i>
        Order placed successfully — thank you!
    </div>
<?php endif; ?>

<div class="invoice">
    <div class="inv-head">
        <div>
            <h1>Q SCENTS</h1>
            <p style="margin:4px 0 0;color:#666;font-size:.9rem;">Luxury Fragrances</p>
            <p style="margin:4px 0 0;color:#666;font-size:.85rem;">Lahore, Pakistan · hello@qscents.com</p>
        </div>
        <div style="text-align:right;">
            <h2 style="margin:0;font-family:Cormorant Garamond,serif;color:#000;">Invoice</h2>
            <p style="margin:4px 0 0;color:#666;">Order <strong>#<?= (int)$order['order_id'] ?></strong></p>
            <p style="margin:4px 0 0;color:#666;font-size:.85rem;"><?= e(date('d M Y, h:i A', strtotime($order['order_date']))) ?></p>
            <p style="margin:4px 0 0;font-size:.8rem;">
                Status: <strong><?= e($order['status']) ?></strong> ·
                Payment: <strong><?= e(strtoupper($order['payment_method'])) ?></strong>
            </p>
        </div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
        <div>
            <h3 style="font-family:Poppins;font-size:.7rem;letter-spacing:2px;text-transform:uppercase;color:#888;margin:0 0 6px;">Bill to</h3>
            <p style="margin:0;font-weight:600;"><?= e($order['username']) ?></p>
            <p style="margin:2px 0;color:#444;"><?= e($order['email']) ?></p>
            <p style="margin:2px 0;color:#444;"><?= e($order['contact']) ?></p>
        </div>
        <div>
            <h3 style="font-family:Poppins;font-size:.7rem;letter-spacing:2px;text-transform:uppercase;color:#888;margin:0 0 6px;">Ship to</h3>
            <p style="margin:0;color:#444;white-space:pre-wrap;"><?= e($order['shipping_address'] ?: '—') ?></p>
        </div>
    </div>

    <table>
        <thead><tr><th>Item</th><th>Brand</th><th style="text-align:right">Qty</th><th style="text-align:right">Price</th><th style="text-align:right">Subtotal</th></tr></thead>
        <tbody>
            <?php $sub = 0; foreach ($items as $it): $row = $it['quantity'] * $it['price']; $sub += $row; ?>
                <tr>
                    <td><?= e($it['name']) ?></td>
                    <td><?= e($it['brand']) ?></td>
                    <td style="text-align:right"><?= (int)$it['quantity'] ?></td>
                    <td style="text-align:right">Rs. <?= number_format($it['price'], 0) ?></td>
                    <td style="text-align:right">Rs. <?= number_format($row, 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <p style="margin:4px 0;color:#444;">Subtotal: Rs. <?= number_format($sub, 0) ?></p>
        <p style="margin:4px 0;color:#444;">Shipping: Free</p>
        <p style="margin:8px 0 0;"><strong>Total: Rs. <?= number_format($order['total_amount'], 0) ?></strong></p>
    </div>

    <div style="text-align:center; margin-top:30px; color:#666; font-size:.85rem; border-top:1px solid #ddd; padding-top:16px;">
        Thank you for choosing Q Scents — wear something memorable.
    </div>
</div>

<div class="print-actions">
    <button class="btn btn-gold" onclick="window.print()"><i class="fa-solid fa-print"></i> Print / Save as PDF</button>
    <a class="btn btn-ghost" href="<?= e(base_url('orders/order_history.php')) ?>">Back to my orders</a>
</div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
