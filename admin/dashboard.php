<?php
$page_title = 'Admin Dashboard';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/admin_check.php';

$users     = $conn->query("SELECT COUNT(*) AS t FROM users")->fetch_assoc()['t'] ?? 0;
$customers = $conn->query("SELECT COUNT(*) AS t FROM users WHERE role='customer'")->fetch_assoc()['t'] ?? 0;
$products  = $conn->query("SELECT COUNT(*) AS t FROM products")->fetch_assoc()['t'] ?? 0;
$orders    = $conn->query("SELECT COUNT(*) AS t FROM orders")->fetch_assoc()['t'] ?? 0;
$sales     = $conn->query("SELECT COALESCE(SUM(total_amount),0) AS t FROM orders")->fetch_assoc()['t'] ?? 0;
$avg       = $conn->query("SELECT COALESCE(AVG(total_amount),0) AS t FROM orders")->fetch_assoc()['t'] ?? 0;
$pending   = $conn->query("SELECT COUNT(*) AS t FROM orders WHERE status='Pending'")->fetch_assoc()['t'] ?? 0;
$low_stock = $conn->query("SELECT COUNT(*) AS t FROM products WHERE stock <= 5")->fetch_assoc()['t'] ?? 0;

// Monthly sales via stored procedure
$conn->multi_query("CALL GetMonthlySales(); CALL GetTopProducts(5);");
$monthly = $conn->store_result()->fetch_all(MYSQLI_ASSOC);
$conn->next_result();
$conn->next_result();
$top = $conn->store_result()->fetch_all(MYSQLI_ASSOC);
while ($conn->more_results() && $conn->next_result()) {}

// Sales by category (CASE + JOIN demo)
$cat_sales = $conn->query("
    SELECT c.category_name, COALESCE(SUM(od.quantity * od.price),0) AS revenue
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.category_id
    LEFT JOIN order_details od ON od.product_id = p.product_id
    GROUP BY c.category_id, c.category_name
    ORDER BY revenue DESC
")->fetch_all(MYSQLI_ASSOC);

// Recent orders
$recent = $conn->query("SELECT * FROM order_summary_view ORDER BY order_date DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/_sidebar.php';
?>

<div class="container">
<div class="admin-shell">
    <?= admin_sidebar('dashboard') ?>

    <div>
        <div class="section-head" style="margin-top:0">
            <div>
                <h1 style="margin-bottom:4px;">Dashboard</h1>
                <p class="muted">Quick overview of the Q Scents store.</p>
            </div>
            <span class="muted"><?= e(date('l, d M Y')) ?></span>
        </div>

        <div class="stat-grid">
            <div class="stat-card"><i class="fa-solid fa-users icon"></i><div class="label">Users</div><div class="value"><?= (int)$users ?></div></div>
            <div class="stat-card"><i class="fa-solid fa-spray-can icon"></i><div class="label">Products</div><div class="value"><?= (int)$products ?></div></div>
            <div class="stat-card"><i class="fa-solid fa-cart-shopping icon"></i><div class="label">Orders</div><div class="value"><?= (int)$orders ?></div></div>
            <div class="stat-card"><i class="fa-solid fa-sack-dollar icon"></i><div class="label">Total Sales</div><div class="value">Rs. <?= number_format($sales, 0) ?></div></div>
            <div class="stat-card"><i class="fa-solid fa-chart-line icon"></i><div class="label">Avg Order</div><div class="value">Rs. <?= number_format(round($avg), 0) ?></div></div>
            <div class="stat-card"><i class="fa-solid fa-clock icon"></i><div class="label">Pending</div><div class="value"><?= (int)$pending ?></div></div>
            <div class="stat-card"><i class="fa-solid fa-triangle-exclamation icon"></i><div class="label">Low Stock</div><div class="value"><?= (int)$low_stock ?></div></div>
            <div class="stat-card"><i class="fa-solid fa-user-tag icon"></i><div class="label">Customers</div><div class="value"><?= (int)$customers ?></div></div>
        </div>

        <div style="display:grid; grid-template-columns: 2fr 1fr; gap:24px;">
            <div class="panel">
                <h3>Monthly Sales</h3>
                <canvas id="salesChart" height="120"></canvas>
            </div>
            <div class="panel">
                <h3>Sales by Category</h3>
                <canvas id="catChart" height="180"></canvas>
            </div>
        </div>

        <div class="panel" style="margin-top:24px">
            <h3>Top selling products</h3>
            <?php if (!$top): ?>
                <p class="muted">No sales recorded yet.</p>
            <?php else: ?>
                <div class="table-wrap" style="border:none">
                    <table class="data">
                        <thead><tr><th>Product</th><th>Brand</th><th>Sold</th><th>Revenue</th></tr></thead>
                        <tbody>
                            <?php foreach ($top as $t): ?>
                                <tr>
                                    <td><?= e($t['name']) ?></td>
                                    <td><?= e($t['brand']) ?></td>
                                    <td><?= (int)$t['total_sold'] ?></td>
                                    <td>Rs. <?= number_format($t['revenue'], 0) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="panel" style="margin-top:24px">
            <h3>Recent orders</h3>
            <?php if (!$recent): ?>
                <p class="muted">No orders yet.</p>
            <?php else: ?>
                <div class="table-wrap" style="border:none">
                    <table class="data">
                        <thead><tr><th>#</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($recent as $r): $cls='pill-'.strtolower($r['status']); ?>
                                <tr>
                                    <td><a href="<?= e(base_url('orders/invoice.php?id='.$r['order_id'])) ?>">#<?= (int)$r['order_id'] ?></a></td>
                                    <td><?= e($r['username']) ?></td>
                                    <td><?= e(date('d M, h:i A', strtotime($r['order_date']))) ?></td>
                                    <td>Rs. <?= number_format($r['total_amount'], 0) ?></td>
                                    <td><span class="pill <?= $cls ?>"><?= e($r['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const monthLabels = <?= json_encode(array_map(fn($m) => substr($m['month_name'], 0, 3) . ' ' . $m['year'], $monthly)) ?>;
const monthSales  = <?= json_encode(array_map(fn($m) => (float)$m['total_sales'], $monthly)) ?>;

if (monthLabels.length === 0) {
    monthLabels.push('No sales');
    monthSales.push(0);
}

new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Sales (Rs.)',
            data: monthSales,
            backgroundColor: 'rgba(245,210,140,.7)',
            borderColor: '#caa85a', borderWidth: 1, borderRadius: 6
        }]
    },
    options: {
        plugins:{ legend:{ labels:{ color:'#ddd' } } },
        scales:{
            x:{ ticks:{ color:'#aaa' }, grid:{ color:'#222' } },
            y:{ ticks:{ color:'#aaa' }, grid:{ color:'#222' } }
        }
    }
});

const catLabels = <?= json_encode(array_column($cat_sales, 'category_name')) ?>;
const catData   = <?= json_encode(array_map('floatval', array_column($cat_sales, 'revenue'))) ?>;

new Chart(document.getElementById('catChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels,
        datasets: [{
            data: catData.every(v => v === 0) ? [1] : catData,
            backgroundColor: ['#f5d28c','#caa85a','#8a7438','#5b4a25'],
            borderColor: '#0a0a0a', borderWidth: 3
        }]
    },
    options: { plugins:{ legend:{ labels:{ color:'#ddd' } } } }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
