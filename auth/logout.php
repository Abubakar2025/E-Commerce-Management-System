<?php
session_start();
$_SESSION = [];
session_destroy();
setcookie("user_email", '', time() - 3600, "/");
include __DIR__ . '/../includes/db.php';
header("Location: " . base_url('index.php'));
exit();
?>
