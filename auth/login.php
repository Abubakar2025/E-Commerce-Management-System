<?php
$page_title = 'Login';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

$saved_email = $_COOKIE['user_email'] ?? '';
$error       = $_GET['error'] ?? '';
$next        = $_GET['next']  ?? '';
?>

<div class="container auth-wrap">
    <div class="auth-card">
        <h2>Welcome back</h2>
        <div class="sub">Q SCENTS</div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form action="process_login.php" method="POST" autocomplete="on">
            <input type="hidden" name="next" value="<?= e($next) ?>">

            <div class="field">
                <label>Email</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-envelope"></i>
                    <input class="input" type="email" name="email" required value="<?= e($saved_email) ?>" placeholder="you@example.com">
                </div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input class="input" type="password" name="password" required placeholder="••••••••">
                </div>
            </div>

            <div class="row">
                <label><input type="checkbox" name="remember" <?= $saved_email ? 'checked' : '' ?>> Remember me</label>
            </div>

            <button class="btn btn-gold btn-block" type="submit">Sign in</button>
        </form>

        <a class="alt-link" href="<?= e(base_url('auth/signup.php')) ?>">New here? Create an account →</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
