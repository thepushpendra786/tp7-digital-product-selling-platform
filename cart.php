<?php
require_once 'includes/auth.php';

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    requirePostCsrf();
    $product_id = $_POST['add_to_cart'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;
    addToCart($product_id, $quantity);
    header('Location: cart.php?added=1');
    exit;
}

// Handle remove
if (isset($_GET['remove'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/403.php'; exit; }
    removeFromCart($_GET['remove']);
    header('Location: cart.php');
    exit;
}

// Handle update quantity
if (isset($_POST['update_cart'])) {
    requirePostCsrf();
    foreach (($_POST['quantities'] ?? []) as $product_id => $quantity) {
        updateCartQuantity($product_id, $quantity);
    }
    header('Location: cart.php');
    exit;
}

$cartItems = getCartItems();
$cartTotal = getCartTotal();
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <h2 class="mb-4"><i class="fas fa-shopping-cart me-2"></i>Your Cart</h2>
    
    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h4>Your cart is empty</h4>
            <p>Browse our products and add some items to your cart</p>
            <a href="product-list.php" class="btn btn-primary">Explore Products</a>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST"><?php echo csrfField(); ?>
                            <?php foreach ($cartItems as $item): ?>
                            <div class="row align-items-center mb-3 pb-2 border-bottom">
                                <div class="col-4 col-md-2">
                                    <div class="product-img text-center">
                                        <?php if ($item['screenshot']): ?>
                                            <img src="uploads/<?php echo $item['screenshot']; ?>" class="img-fluid" style="max-height: 60px;">
                                        <?php else: ?>
                                            <i class="fas fa-file-alt fa-2x"></i>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-8 col-md-5">
                                    <h6 class="mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
                                    <p class="text-primary mb-0"><?php echo formatPrice($item['price']); ?></p>
                                </div>
                                <div class="col-6 col-md-3 mt-2 mt-md-0">
                                    <input type="number" name="quantities[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="form-control form-control-sm">
                                </div>
                                <div class="col-4 col-md-1 mt-2 mt-md-0">
                                    <p class="mb-0 fw-bold"><?php echo formatPrice($item['subtotal']); ?></p>
                                </div>
                                <div class="col-2 col-md-1 mt-2 mt-md-0 text-end">
                                    <a href="?remove=<?php echo $item['id']; ?>&csrf_token=<?php echo e(csrfToken()); ?>" class="text-danger" onclick="return confirm('Remove item?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <div class="mt-3">
                                <button type="submit" name="update_cart" class="btn btn-secondary">Update Cart</button>
                                <a href="product-list.php" class="btn btn-outline-primary ms-2">Continue Shopping</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-body">
                        <h5>Order Summary</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span><?php echo formatPrice($cartTotal); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (<?php echo getTaxRate(); ?>%):</span>
                            <span><?php echo formatPrice($cartTotal * getTaxRate() / 100); ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong class="text-primary"><?php echo formatPrice($cartTotal + ($cartTotal * getTaxRate() / 100)); ?></strong>
                        </div>
                        <a href="checkout.php" class="btn btn-primary btn-lg w-100">
                            Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
