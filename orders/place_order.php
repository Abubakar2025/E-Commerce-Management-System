<?php
session_start();
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/auth_check.php';

$user_id        = (int)$_SESSION['user_id'];
$cart           = $_SESSION['cart'] ?? [];
$payment_method = $_POST['payment_method'] ?? 'cod';
$address        = trim($_POST['address'] ?? '');

if (!in_array($payment_method, ['cod','card','bank'])) $payment_method = 'cod';

if (empty($cart)) {
    header("Location: " . base_url('cart/view_cart.php'));
    exit();
}

// Calculate total + verify stock atomically
$conn->begin_transaction();

try {
    $total = 0;
    $resolved = [];

    foreach ($cart as $pid => $qty) {
        $pid = (int)$pid;
        $qty = (int)$qty;
        if ($pid <= 0 || $qty <= 0) continue;

        $stmt = $conn->prepare("SELECT product_id, price, stock FROM products WHERE product_id = ? FOR UPDATE");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        if (!$row) throw new Exception("Product no longer exists.");
        if ((int)$row['stock'] < $qty) throw new Exception("Not enough stock for one of the items.");

        $total += $row['price'] * $qty;
        $resolved[] = ['id' => $pid, 'qty' => $qty, 'price' => $row['price']];
    }

    if (!$resolved) throw new Exception("Cart is empty.");

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, status, shipping_address) VALUES (?, ?, ?, 'Pending', ?)");
    $stmt->bind_param("idss", $user_id, $total, $payment_method, $address);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Order details + decrement stock
    $stmt2 = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt3 = $conn->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");

    foreach ($resolved as $r) {
        $stmt2->bind_param("iiid", $order_id, $r['id'], $r['qty'], $r['price']);
        $stmt2->execute();

        $stmt3->bind_param("ii", $r['qty'], $r['id']);
        $stmt3->execute();
    }

    $conn->commit();
    unset($_SESSION['cart']);

    header("Location: " . base_url('orders/invoice.php?id=' . $order_id . '&placed=1'));
    exit();

} catch (Exception $e) {
    $conn->rollback();
    $msg = urlencode($e->getMessage());
    header("Location: " . base_url('orders/checkout.php?error=' . $msg));
    exit();
}
?>
