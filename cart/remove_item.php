<?php
session_start();
include __DIR__ . '/../includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) unset($_SESSION['cart'][$id]);

header("Location: " . base_url('cart/view_cart.php'));
exit();
?>
