<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($conn)) include __DIR__ . '/db.php';

$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $q) $cart_count += (int)$q;
}
$is_logged   = isset($_SESSION['user_id']);
$is_admin    = $is_logged && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$current_user = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? e($page_title) . ' • Q Scents' : 'Q Scents — Luxury Fragrances' ?></title>

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>

<header class="site-header">
    <div class="nav-wrap">
        <a href="<?= e(base_url('index.php')) ?>" class="brand">
            <span class="brand-mark">Q</span>
            <span class="brand-text">SCENTS<small>luxury fragrances</small></span>
        </a>

        <button class="nav-toggle" aria-label="Toggle menu" onclick="document.querySelector('.main-nav').classList.toggle('open')">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="main-nav">
            <a href="<?= e(base_url('index.php')) ?>">Home</a>
            <a href="<?= e(base_url('products/index.php')) ?>">Collection</a>
            <?php if ($is_logged): ?>
                <a href="<?= e(base_url('orders/order_history.php')) ?>">My Orders</a>
            <?php endif; ?>
            <?php if ($is_admin): ?>
                <a href="<?= e(base_url('admin/dashboard.php')) ?>">Admin</a>
            <?php endif; ?>

            <a href="<?= e(base_url('cart/view_cart.php')) ?>" class="cart-link">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Cart</span>
                <span class="cart-badge" id="cartBadge"><?= $cart_count ?></span>
            </a>

            <?php if ($is_logged): ?>
                <span class="hello">Hi, <?= e(explode(' ', $current_user)[0]) ?></span>
                <a href="<?= e(base_url('auth/logout.php')) ?>" class="btn btn-ghost">Logout</a>
            <?php else: ?>
                <a href="<?= e(base_url('auth/login.php')) ?>" class="btn btn-ghost">Login</a>
                <a href="<?= e(base_url('auth/signup.php')) ?>" class="btn btn-gold">Sign Up</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="site-main">
