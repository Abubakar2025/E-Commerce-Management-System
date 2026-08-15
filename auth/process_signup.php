<?php
session_start();
include __DIR__ . '/../includes/db.php';

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$contact  = trim($_POST['contact'] ?? '');
$password = $_POST['password'] ?? '';
$gender   = $_POST['gender'] ?? 'Other';

// Server-side validation
if (strlen($username) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    header("Location: signup.php?error=" . urlencode("Please fill all fields correctly."));
    exit();
}

// Email already used?
$check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    header("Location: signup.php?error=" . urlencode("An account with this email already exists."));
    exit();
}
$check->close();

$hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'customer';

$stmt = $conn->prepare("INSERT INTO users (username, email, contact, password, gender, role) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $username, $email, $contact, $hash, $gender, $role);

if ($stmt->execute()) {
    $_SESSION['user_id']  = $stmt->insert_id;
    $_SESSION['username'] = $username;
    $_SESSION['role']     = $role;
    $_SESSION['email']    = $email;
    header("Location: " . base_url('index.php'));
    exit();
} else {
    header("Location: signup.php?error=" . urlencode("Could not create your account. Try again."));
    exit();
}
?>
