<?php
// Require a logged-in user. Redirects to login otherwise.
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($conn)) include __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    $redirect = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    header("Location: " . base_url('auth/login.php') . (strlen($redirect) ? '?next=' . urlencode($redirect) : ''));
    exit();
}
?>
