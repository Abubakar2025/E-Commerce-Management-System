<?php
// =====================================================
// Database connection (XAMPP defaults)
// =====================================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "qscents";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Helper: safely escape output
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

// Helper: get base url of project (so links work no matter where it's installed)
if (!function_exists('base_url')) {
    function base_url($path = '') {
        $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        // Walk up to the project root (folder containing index.php / includes / etc.)
        // Strategy: strip trailing /auth, /cart, /admin, etc.
        $known = ['/auth', '/cart', '/orders', '/admin', '/products', '/includes'];
        foreach ($known as $k) {
            if (str_ends_with($script, $k)) {
                $script = substr($script, 0, -strlen($k));
                break;
            }
        }
        if ($script === '' || $script === '/') $script = '';
        return $script . '/' . ltrim($path, '/');
    }
}
?>
