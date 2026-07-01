<?php
require_once 'includes/auth.php';
$product_id = $_GET['id'] ?? 0;
$product = getProduct($product_id);
if (!$product) { header('Location: product-list.php'); exit; }
$relatedProducts = getRelatedProducts($product['category_id'], $product_id);
$userPurchased = isLoggedIn() && userPurchasedProduct($_SESSION['user_id'], $product_id);
trackProductView($product_id);
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <nav aria-label="breadcrumb" class="mb-4"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.php">Home</a></li><li class="breadcrumb-item"><a href="product-list.php">Products</a></li><li class="breadcrumb-item active"><?php echo htmlspecialchars($product['title']); ?></li></ol></nav>
    <div class="card overflow-hidden mb-5">
        <div class="row g-0">
            <div class="col-lg-6">
                <div class="product-img h-100" style="min-height: 340px;">
                    <?php if (!empty($product['screenshot']) && file_exists('uploads/' . $product['screenshot'])): ?><img src="uploads/<?php echo htmlspecialchars($product['screenshot']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>"><?php else: ?><i class="fas fa-file-alt fa-5x"></i><?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-body p-4 p-lg-5">
                    <div class="d-flex flex-wrap gap-2 mb-3"><span class="badge bg-primary"><?php echo e($product['category_name'] ?? 'Digital Product'); ?></span><?php if ((int)$product['download_count'] > 80): ?><span class="badge bg-success">Best Seller</span><?php endif; ?><?php if ((int)$product['views_count'] > 120): ?><span class="badge bg-warning text-dark">Trending</span><?php endif; ?><?php if (strtotime($product['created_at']) > strtotime('-30 days')): ?><span class="badge bg-info">New Arrival</span><?php endif; ?></div>
                    <h1 class="fw-bold mb-3"><?php echo htmlspecialchars($product['title']); ?></h1>
                    <div class="price display-6 mb-2"><?php echo formatPrice($product['price']); ?></div><p class="text-muted"><i class="fas fa-star text-warning"></i> <?php echo number_format((float)$product['rating'], 1); ?> (<?php echo (int)$product['reviews_count']; ?> reviews) | <?php echo (int)$product['views_count']; ?> views</p>
                    <p class="text-muted mb-4"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    <div class="row g-2 mb-4">
                        <div class="col-4"><div class="card p-3 text-center h-100"><i class="fas fa-download text-primary mb-2"></i><small>Instant download</small></div></div>
                        <div class="col-4"><div class="card p-3 text-center h-100"><i class="fas fa-shield-alt text-primary mb-2"></i><small>Secure access</small></div></div>
                        <div class="col-4"><div class="card p-3 text-center h-100"><i class="fas fa-receipt text-primary mb-2"></i><small>Invoice ready</small></div></div>
                    </div>
                    <?php if ($userPurchased): ?>
                        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>You already purchased this product.</div>
                        <a href="download.php?product_id=<?php echo $product['id']; ?>" class="btn btn-success btn-lg w-100"><i class="fas fa-download me-2"></i>Download Now</a>
                    <?php else: ?>
                        <form action="cart.php" method="POST" class="mb-2"><?php echo csrfField(); ?>
                            <input type="hidden" name="add_to_cart" value="<?php echo $product['id']; ?>">
                            <div class="row g-2 align-items-end">
                                <div class="col-4"><label class="form-label">Qty</label><input type="number" name="quantity" value="1" min="1" max="10" class="form-control"></div>
                                <div class="col-8"><button type="submit" class="btn btn-primary btn-lg w-100"><i class="fas fa-shopping-cart me-2"></i>Add to Cart</button></div>
                            </div>
                        </form>
                        <a href="checkout.php?buy_now=<?php echo $product['id']; ?>" class="btn btn-success btn-lg w-100"><i class="fas fa-bolt me-2"></i>Buy Now</a><a href="wishlist-toggle.php?id=<?php echo $product['id']; ?>&back=product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-danger btn-lg w-100 mt-2"><i class="fas fa-heart me-2"></i><?php echo isWishlisted($product['id']) ? 'Remove from Wishlist' : 'Save to Wishlist'; ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($relatedProducts)): ?>
    <section>
        <div class="section-title"><h2>Related Products</h2><a href="product-list.php" class="btn btn-outline-primary">All Products</a></div>
        <div class="product-grid">
            <?php foreach ($relatedProducts as $related): ?>
            <div class="card product-card">
                <div class="product-img"><?php if (!empty($related['screenshot']) && file_exists('uploads/' . $related['screenshot'])): ?><img src="uploads/<?php echo htmlspecialchars($related['screenshot']); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>"><?php else: ?><i class="fas fa-file-alt"></i><?php endif; ?></div>
                <div class="card-body"><h5 class="card-title"><?php echo htmlspecialchars($related['title']); ?></h5><div class="product-meta"><span class="price"><?php echo formatPrice($related['price']); ?></span><a href="product-detail.php?id=<?php echo $related['id']; ?>" class="btn btn-outline-primary btn-sm">View</a></div></div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>





