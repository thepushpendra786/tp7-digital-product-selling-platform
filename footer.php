<?php
$currentYear = date('Y');
$cartCount = array_sum(getCart());
$currentPage = basename($_SERVER['PHP_SELF']);
?>
</main>
<footer class="footer mt-auto py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5><i class="fas fa-store me-2"></i>TP7 Digital</h5>
                <p>Premium digital products for creators, students, and businesses. Instant download after purchase.</p>
                <a href="https://wa.me/917224951610?text=Hi%2C%20I%20need%20help%20with%20TP7%20Digital" target="_blank" class="whatsapp-btn" rel="noopener">
                    <i class="fab fa-whatsapp"></i> WhatsApp Chat
                </a>
            </div>
            <div class="col-6 col-md-2">
                <h5>Shop</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?php echo SITE_URL; ?>">Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>product-list.php">Products</a></li>
                    <li><a href="<?php echo SITE_URL; ?>cart.php">Cart</a></li>
                    <li><a href="<?php echo SITE_URL; ?>orders.php">Downloads</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <h5>Support</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?php echo SITE_URL; ?>contact.php">Contact</a></li>
                    <li><a href="<?php echo SITE_URL; ?>faq.php">FAQ</a></li>
                    <li><a href="mailto:pushpendrarajak150@gmail.com">Email Support</a></li>
                    <li><a href="tel:+917224951610">+91 7224951610</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h5>Connect</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="https://t.me/TP7_thepushpendra786" target="_blank" rel="noopener"><i class="fab fa-telegram me-2"></i>Telegram</a></li>
                    <li><a href="https://www.linkedin.com/in/pushpendra-rajak/" target="_blank" rel="noopener"><i class="fab fa-linkedin me-2"></i>LinkedIn</a></li>
                    <li><i class="fas fa-map-marker-alt me-2"></i>Katni, MP - 483501</li>
                </ul>
            </div>
        </div>
        <hr>
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 text-center text-md-start">
            <small>&copy; <?php echo $currentYear; ?> TP7 Digital. All rights reserved.</small>
            <small>Secure checkout. Instant delivery. Lifetime access.</small>
        </div>
    </div>
</footer>
<nav class="bottom-nav d-md-none" aria-label="Mobile navigation">
    <a class="bottom-nav-item <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>">
        <i class="fas fa-home"></i><span>Home</span>
    </a>
    <a class="bottom-nav-item <?php echo in_array($currentPage, ['product-list.php', 'product-detail.php']) ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>product-list.php">
        <i class="fas fa-th-large"></i><span>Products</span>
    </a>
    <a class="bottom-nav-item <?php echo $currentPage == 'cart.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>cart.php">
        <span class="bottom-icon-wrap"><i class="fas fa-shopping-cart"></i><span id="mobileCartBadge" class="cart-badge"><?php echo $cartCount; ?></span></span><span>Cart</span>
    </a>
    <a class="bottom-nav-item <?php echo in_array($currentPage, ['profile.php', 'orders.php', 'login.php', 'signup.php']) ? 'active' : ''; ?>" href="<?php echo isLoggedIn() ? SITE_URL . 'profile.php' : SITE_URL . 'login.php'; ?>">
        <i class="fas fa-user"></i><span>Profile</span>
    </a>
</nav>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
<script src="<?php echo SITE_URL; ?>assets/js/main.min.js?v=enterprise3"></script>
</body>
</html>
