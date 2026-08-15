</main>

<footer class="site-footer">
    <div class="footer-grid">
        <div>
            <h4 class="brand-text">Q SCENTS</h4>
            <p class="muted">Luxury fragrances, hand-blended in small batches. Crafted for the moments you want to remember.</p>
        </div>
        <div>
            <h5>Explore</h5>
            <a href="<?= e(base_url('index.php')) ?>">Home</a>
            <a href="<?= e(base_url('products/index.php')) ?>">Collection</a>
            <a href="<?= e(base_url('cart/view_cart.php')) ?>">Cart</a>
        </div>
        <div>
            <h5>Account</h5>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= e(base_url('orders/order_history.php')) ?>">My Orders</a>
                <a href="<?= e(base_url('auth/logout.php')) ?>">Logout</a>
            <?php else: ?>
                <a href="<?= e(base_url('auth/login.php')) ?>">Login</a>
                <a href="<?= e(base_url('auth/signup.php')) ?>">Sign Up</a>
            <?php endif; ?>
        </div>
        <div>
            <h5>Contact</h5>
            <p class="muted"><i class="fa-solid fa-location-dot"></i> Lahore, Pakistan</p>
            <p class="muted"><i class="fa-solid fa-envelope"></i> hello@qscents.com</p>
            <p class="muted"><i class="fa-solid fa-phone"></i> +92 300 0000000</p>
        </div>
    </div>
    <div class="copyright">© <?= date('Y') ?> Q Scents. All rights reserved.</div>
</footer>

<script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
<script src="<?= e(base_url('assets/js/cart.js')) ?>"></script>
</body>
</html>
