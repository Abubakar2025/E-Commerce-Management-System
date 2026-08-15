<?php
session_start();
include __DIR__ . '/../includes/db.php';

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$next     = $_POST['next'] ?? '';

if ($email === '' || $password === '') {
    header("Location: login.php?error=" . urlencode("Please fill in both fields."));
    exit();
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: login.php?error=" . urlencode("No account found with that email."));
    exit();
}

$user = $result->fetch_assoc();
if (!password_verify($password, $user['password'])) {
    header("Location: login.php?error=" . urlencode("Incorrect password."));
    exit();
}

$_SESSION['user_id']  = $user['user_id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role']     = $user['role'];
$_SESSION['email']    = $user['email'];

if (!empty($_POST['remember'])) {
    setcookie("user_email", $email, time() + (86400 * 7), "/");
} else {
    setcookie("user_email", '', time() - 3600, "/");
}

$stmt->close();
$conn->close();

if ($next) {
    header("Location: " . $next);
} elseif ($user['role'] === 'admin') {
    header("Location: " . base_url('admin/dashboard.php'));
} else {
    header("Location: " . base_url('index.php'));
}
exit();
?>
