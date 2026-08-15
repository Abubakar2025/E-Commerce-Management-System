<?php
$page_title = 'My Orders';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/auth_check.php';
include __DIR__ . '/../includes/header.php';

$user_id = (int)$_SESSION['user_id'];

// Use the stored procedure for clean reuse
$conn->multi_query("CALL GetUserOrders($user_id)");
$orders_res = $conn->store_result();
$orders     = $orders_res ? $orders_res->fetch_all(MYSQLI_ASSOC) : [];
while ($conn->more_results() && $conn->next_result()) { /* drain */ }
?>

<div class="container">
    <div class="section-head" style="margin-top:8px">
        <h1>My Orders</h1>
        <p class="muted"><?= count($orders) ?> order<?= count($orders)===1?'':'s' ?> placed</p>
    </div>

    <?php if (!$orders): ?>
        <div class="empty-state">
            <i class="fa-solid fa-receipt"></i>
            <h3>No orders yet.</h3>
            <p>When you place your first order it will appear here.</p>
            <a class="btn btn-gold" href="<?= e(base_url('products/index.php')) ?>">Start shopping</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o):
                        $cls = 'pill-' . strtolower($o['status']);
                    ?>
                        <tr>
                            <td>#<?= (int)$o['order_id'] ?></td>
                            <td><?= e(date('d M Y, h:i A', strtotime($o['order_date']))) ?></td>
                            <td><?= (int)$o['item_count'] ?> item<?= $o['item_count']==1?'':'s' ?> · <?= (int)$o['total_qty'] ?> qty</td>
                            <td>Rs. <?= number_format($o['total_amount'], 0) ?></td>
                            <td><?= e(strtoupper($o['payment_method'])) ?></td>
                            <td><span class="pill <?= $cls ?>"><?= e($o['status']) ?></span></td>
                            <td>
                                <a class="btn btn-ghost btn-sm" href="invoice.php?id=<?= (int)$o['order_id'] ?>">
                                    <i class="fa-solid fa-file-invoice"></i> Invoice
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
