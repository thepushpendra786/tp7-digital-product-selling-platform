<?php
require_once 'includes/auth.php';
requireLogin();

if (isset($_GET['buy_now'])) {
    $buyNowProduct = getProduct((int)$_GET['buy_now']);
    if ($buyNowProduct) addToCart($buyNowProduct['id'], 1);
    header('Location: checkout.php');
    exit;
}

$db = getDB();
$cartItems = getCartItems();
$cartTotal = getCartTotal();
$taxRate = getTaxRate();
$taxAmount = round($cartTotal * $taxRate / 100, 2);
$subtotal = $cartTotal;
$discountAmount = 0;
$couponCode = $_SESSION['coupon_code'] ?? null;

if (isset($_POST['apply_coupon'])) {
    requirePostCsrf();
    $code = trim($_POST['coupon_code'] ?? '');
    $coupon = validateCoupon($code, $cartTotal);
    if ($coupon) {
        $_SESSION['coupon_code'] = strtoupper($coupon['code']);
        $_SESSION['coupon_discount'] = calculateDiscount($coupon, $cartTotal);
    }
    header('Location: checkout.php' . ($coupon ? '?coupon=applied' : '?coupon=invalid'));
    exit;
}

if (isset($_GET['remove_coupon'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/403.php'; exit; }
    unset($_SESSION['coupon_code'], $_SESSION['coupon_discount']);
    header('Location: checkout.php');
    exit;
}

if (isset($_SESSION['coupon_discount'])) {
    $discountAmount = min((float)$_SESSION['coupon_discount'], $cartTotal);
    $couponCode = $_SESSION['coupon_code'];
}

$totalAmount = round($subtotal - $discountAmount + $taxAmount, 2);
$user = getUser();

if (isset($_POST['place_order'])) {
    requirePostCsrf();
    $billing_name = trim($_POST['billing_name'] ?? '');
    $billing_email = trim($_POST['billing_email'] ?? '');
    $billing_address = trim($_POST['billing_address'] ?? '');
    if (empty($cartItems)) {
        $error = 'Your cart is empty.';
    } elseif (!validateCheckout($billing_name, $billing_email, $billing_address)) {
        $error = 'Please fill all billing fields correctly.';
    } else {
        $order_id = createDemoPaidOrder($_SESSION['user_id'], $cartItems, $subtotal, $discountAmount, $taxAmount, $couponCode, [
            'name' => $billing_name,
            'email' => $billing_email,
            'address' => $billing_address
        ]);
        if ($order_id) {
            clearCart();
            unset($_SESSION['coupon_code'], $_SESSION['coupon_discount']);
            header('Location: orders.php?order_success=1&order_id=' . (int)$order_id);
            exit;
        }
        $error = 'Demo payment could not be completed. Please try again.';
    }
}

if (empty($cartItems) && !isset($error)) {
    header('Location: cart.php');
    exit;
}
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="page-heading">
                <span class="badge bg-primary mb-2">Secure demo checkout</span>
                <h1><i class="fas fa-credit-card me-2"></i>Checkout</h1>
                <p class="text-muted mb-0">Demo Payment instantly creates a paid order, payment record, invoice, and product download access.</p>
            </div>
            <?php if (isset($error)): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <?php if (($_GET['coupon'] ?? '') === 'invalid'): ?><div class="alert alert-warning">Invalid, expired, or ineligible coupon code.</div><?php endif; ?>
            <?php if (($_GET['coupon'] ?? '') === 'applied'): ?><div class="alert alert-success">Coupon applied successfully.</div><?php endif; ?>
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="card mb-4">
                        <div class="card-body p-4">
                            <h5 class="mb-3">Billing Information</h5>
                            <form method="POST" id="checkoutForm"><?php echo csrfField(); ?>
                                <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="billing_name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required></div>
                                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="billing_email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required></div>
                                <div class="mb-3"><label class="form-label">Address</label><textarea name="billing_address" class="form-control" rows="3" required><?php echo htmlspecialchars($_POST['billing_address'] ?? 'Demo Billing Address, India'); ?></textarea></div>
                                <div class="mb-3">
                                    <label class="form-label">Payment Method</label>
                                    <div class="p-3 rounded border">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="radio" name="payment_method" id="demo_payment" value="demo" checked>
                                            <label class="form-check-label fw-bold" for="demo_payment">Demo Payment - Instant Success</label>
                                        </div>
                                        <small class="text-muted">No real money is charged. The system records a paid demo transaction and completes the order.</small>
                                    </div>
                                </div>
                                <div class="alert alert-info"><i class="fas fa-info-circle me-2"></i>Clicking Place Order simulates a successful payment, creates the order, marks it completed, generates an invoice, and unlocks downloads.</div>
                                <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100">Place Order - <?php echo formatPrice($totalAmount); ?></button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="card checkout-summary">
                        <div class="card-body p-4">
                            <h5>Order Summary</h5><hr>
                            <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex justify-content-between gap-3 mb-2"><span><?php echo htmlspecialchars($item['title']); ?> x <?php echo (int)$item['quantity']; ?></span><strong><?php echo formatPrice($item['subtotal']); ?></strong></div>
                            <?php endforeach; ?>
                            <hr>
                            <form method="POST" class="mb-3"><?php echo csrfField(); ?>
                                <label class="form-label">Coupon Code</label>
                                <div class="input-group"><input type="text" name="coupon_code" class="form-control" placeholder="SAVE10" <?php echo $couponCode ? 'disabled' : ''; ?>><button type="submit" name="apply_coupon" class="btn btn-outline-primary" <?php echo $couponCode ? 'disabled' : ''; ?>>Apply</button></div>
                                <?php if ($couponCode): ?><div class="mt-2"><span class="badge bg-success">Applied: <?php echo htmlspecialchars($couponCode); ?></span><a href="?remove_coupon=1&csrf_token=<?php echo e(csrfToken()); ?>" class="text-danger ms-2">Remove</a></div><?php endif; ?>
                            </form>
                            <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span><?php echo formatPrice($subtotal); ?></span></div>
                            <?php if ($discountAmount > 0): ?><div class="d-flex justify-content-between mb-2 text-success"><span>Discount</span><span>-<?php echo formatPrice($discountAmount); ?></span></div><?php endif; ?>
                            <div class="d-flex justify-content-between mb-2"><span>Tax (<?php echo $taxRate; ?>%)</span><span><?php echo formatPrice($taxAmount); ?></span></div>
                            <hr><div class="d-flex justify-content-between"><strong>Total</strong><strong class="text-primary h4"><?php echo formatPrice($totalAmount); ?></strong></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
