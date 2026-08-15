<?php
$page_title = 'Sign Up';
include __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';
$error = $_GET['error'] ?? '';
?>

<div class="container auth-wrap">
    <div class="auth-card">
        <h2>Join Q Scents</h2>
        <div class="sub">LUXURY FRAGRANCES</div>

        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

        <form action="process_signup.php" method="POST" onsubmit="return validateForm()">

            <div class="field">
                <label>Full Name</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-user"></i>
                    <input class="input" type="text" name="username" id="username" placeholder="Your full name" required>
                </div>
                <div class="error" id="nameError">Please enter at least 3 characters.</div>
            </div>

            <div class="field">
                <label>Email</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-envelope"></i>
                    <input class="input" type="email" name="email" id="email" placeholder="you@example.com" required>
                </div>
                <div class="error" id="emailError">Please enter a valid email.</div>
            </div>

            <div class="field">
                <label>Contact</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-phone"></i>
                    <input class="input" type="tel" name="contact" id="contact" placeholder="03001234567" required>
                </div>
                <div class="error" id="contactError">Please enter a valid number (10–15 digits).</div>
            </div>

            <div class="field">
                <label>Password</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input class="input" type="password" name="password" id="password" placeholder="At least 6 characters" required>
                </div>
                <div class="error" id="passLenError">Password must be at least 6 characters.</div>
            </div>

            <div class="field">
                <label>Confirm Password</label>
                <div class="input-with-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input class="input" type="password" id="confirmPassword" placeholder="Re-enter password" required>
                </div>
                <div class="error" id="passError">Passwords do not match.</div>
            </div>

            <div class="field">
                <label>Gender</label>
                <div class="gender-row">
                    <label><input type="radio" name="gender" value="Male" checked> Male</label>
                    <label><input type="radio" name="gender" value="Female"> Female</label>
                    <label><input type="radio" name="gender" value="Other"> Other</label>
                </div>
            </div>

            <button class="btn btn-gold btn-block" type="submit">Create account</button>
        </form>

        <a class="alt-link" href="<?= e(base_url('auth/login.php')) ?>">Already have an account? Sign in →</a>
    </div>
</div>

<script>
function validateForm(){
    let valid = true;
    document.querySelectorAll('.error').forEach(e => e.style.display='none');

    const name  = document.getElementById('username').value.trim();
    const email = document.getElementById('email').value.trim();
    const ct    = document.getElementById('contact').value.trim();
    const p     = document.getElementById('password').value;
    const cp    = document.getElementById('confirmPassword').value;

    if (name.length < 3)            { document.getElementById('nameError').style.display='block';   valid=false; }
    if (!/.+@.+\..+/.test(email))   { document.getElementById('emailError').style.display='block';  valid=false; }
    if (!/^\d{10,15}$/.test(ct))    { document.getElementById('contactError').style.display='block';valid=false; }
    if (p.length < 6)               { document.getElementById('passLenError').style.display='block';valid=false; }
    if (p !== cp)                   { document.getElementById('passError').style.display='block';   valid=false; }
    return valid;
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
