<?php
$page_title = 'Manage Orders';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/admin_check.php';
include __DIR__ . '/_sidebar.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'status') {
    $id     = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? 'Pending';
    if (in_array($status, ['Pending','Processing','Shipped','Delivered','Cancelled']) && $id > 0) {
        $stmt = $conn->prepare("UPDATE orders SET status=? WHERE order_id=?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $flash = "Order #{$id} updated to {$status}.";
    }
}

$status_filter = $_GET['status'] ?? '';
$sql = "SELECT * FROM order_summary_view";
$params = [];
if (in_array($status_filter, ['Pending','Processing','Shipped','Delivered','Cancelled'])) {
    $sql .= " WHERE status = ?"; $params = [$status_filter];
}
$sql .= " ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param("s", $params[0]);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
<div class="admin-shell">
    <?= admin_sidebar('orders') ?>
    <div>
        <div class="section-head" style="margin-top:0">
            <h1 style="margin:0">Orders</h1>
            <form method="GET">
                <select class="input" name="status" onchange="this.form.submit()">
                    <option value="">All statuses</option>
                    <?php foreach (['Pending','Processing','Shipped','Delivered','Cancelled'] as $s): ?>
                        <option value="<?= e($s) ?>" <?= $status_filter===$s?'selected':'' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <?php if ($flash): ?><div class="alert alert-success"><?= e($flash) ?></div><?php endif; ?>

        <div class="panel">
            <div class="table-wrap" style="border:none">
                <table class="data">
                    <thead><tr><th>#</th><th>Customer</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        <?php if (!$orders): ?>
                            <tr><td colspan="8" class="muted" style="text-align:center;padding:30px">No orders match.</td></tr>
                        <?php endif; foreach ($orders as $o): $cls='pill-'.strtolower($o['status']); ?>
                            <tr>
                                <td>#<?= (int)$o['order_id'] ?></td>
                                <td><?= e($o['username']) ?><br><span class="muted" style="font-size:.78rem"><?= e($o['email']) ?></span></td>
                                <td><?= e(date('d M Y, h:i A', strtotime($o['order_date']))) ?></td>
                                <td><?= (int)$o['item_count'] ?> · <?= (int)$o['total_qty'] ?> qty</td>
                                <td>Rs. <?= number_format($o['total_amount'], 0) ?></td>
                                <td><?= e(strtoupper($o['payment_method'])) ?></td>
                                <td>
                                    <form method="POST" style="display:flex;gap:6px;align-items:center">
                                        <input type="hidden" name="_action" value="status">
                                        <input type="hidden" name="order_id" value="<?= (int)$o['order_id'] ?>">
                                        <select class="input" style="padding:6px 10px;min-width:auto" name="status" onchange="this.form.submit()">
                                            <?php foreach (['Pending','Processing','Shipped','Delivered','Cancelled'] as $s): ?>
                                                <option value="<?= e($s) ?>" <?= $o['status']===$s?'selected':'' ?>><?= e($s) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <a class="btn btn-ghost btn-sm" href="<?= e(base_url('orders/invoice.php?id='.$o['order_id'])) ?>">
                                        <i class="fa-solid fa-file-invoice"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
