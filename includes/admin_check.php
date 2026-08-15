<?php
// Require a logged-in ADMIN user.
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($conn)) include __DIR__ . '/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: " . base_url('auth/login.php'));
    exit();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo "<div style='font-family:sans-serif;padding:60px;text-align:center;background:#000;color:#fff;min-height:100vh'>
            <h1 style='color:#caa85a'>Access Denied</h1>
            <p>You need to be an administrator to access this page.</p>
            <p><a style='color:#f5d28c' href='" . e(base_url('index.php')) . "'>Return Home</a></p>
          </div>";
    exit();
}
?>
