<?php
function admin_sidebar($active = '') {
    $items = [
        'dashboard'  => ['Dashboard',  'fa-gauge-high'],
        'products'   => ['Products',   'fa-spray-can-sparkles'],
        'categories' => ['Categories', 'fa-tags'],
        'orders'     => ['Orders',     'fa-receipt'],
        'users'      => ['Users',      'fa-users'],
    ];
    ob_start(); ?>
    <aside class="admin-sidebar">
        <h4>Q Scents Admin</h4>
        <?php foreach ($items as $key => [$label, $icon]):
            $url = base_url('admin/' . $key . '.php');
            $cls = $active === $key ? 'active' : '';
        ?>
            <a class="<?= $cls ?>" href="<?= e($url) ?>"><i class="fa-solid <?= $icon ?>"></i> &nbsp;<?= $label ?></a>
        <?php endforeach; ?>
        <h4 style="margin-top:18px">Storefront</h4>
        <a href="<?= e(base_url('index.php')) ?>"><i class="fa-solid fa-house"></i> &nbsp;View site</a>
        <a href="<?= e(base_url('auth/logout.php')) ?>"><i class="fa-solid fa-arrow-right-from-bracket"></i> &nbsp;Logout</a>
    </aside>
    <?php
    return ob_get_clean();
}
?>
