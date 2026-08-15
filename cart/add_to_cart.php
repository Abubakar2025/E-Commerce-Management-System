<?php
session_start();
include __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$qty        = isset($_POST['qty']) ? max(1, (int)$_POST['qty']) : 1;

if ($product_id <= 0) {
    echo json_encode(['ok' => false, 'message' => 'Invalid product']);
    exit();
}

// Verify the product exists and has stock
$stmt = $conn->prepare("SELECT product_id, stock FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$res  = $stmt->get_result();
if ($res->num_rows === 0) {
    echo json_encode(['ok' => false, 'message' => 'Product not found']);
    exit();
}
$p = $res->fetch_assoc();
if ((int)$p['stock'] === 0) {
    echo json_encode(['ok' => false, 'message' => 'Out of stock']);
    exit();
}

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$current = $_SESSION['cart'][$product_id] ?? 0;
$next    = min((int)$p['stock'], $current + $qty);
$_SESSION['cart'][$product_id] = $next;

$count = 0;
foreach ($_SESSION['cart'] as $q) $count += (int)$q;

echo json_encode(['ok' => true, 'count' => $count]);
?>
