<?php
session_start();
include __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

$id  = isset($_POST['id'])  ? (int)$_POST['id']  : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;

if ($id <= 0) {
    echo json_encode(['ok' => false, 'message' => 'Invalid product']);
    exit();
}

if ($qty <= 0) {
    unset($_SESSION['cart'][$id]);
} else {
    // Cap at stock
    $stmt = $conn->prepare("SELECT stock FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $cap = $row ? (int)$row['stock'] : 0;
    $_SESSION['cart'][$id] = min($qty, max(0, $cap));
    if ($_SESSION['cart'][$id] === 0) unset($_SESSION['cart'][$id]);
}

echo json_encode(['ok' => true]);
?>
