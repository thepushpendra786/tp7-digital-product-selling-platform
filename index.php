<?php
require_once 'includes/auth.php';
$featured = getProductCollection('featured', 3);
$trending = getProductCollection('trending', 3);
$newArrivals = getProductCollection('latest', 3);
$bestSellers = getProductCollection('bestseller', 3);
$favorites = getProductCollection('favorites', 3);
$deals = getProductCollection('deals', 3);
$pageTitle = 'Premium Digital Marketplace';
$pageDescription = 'TP7 Digital helps creators and businesses buy premium templates, software, guides, assets and productivity tools instantly.';
function renderHomeProducts($title, $subtitle, $items, $badge) { ?>
<section class="home-strip mb-5"><div class="section-title"><div><h2><?php echo e($title); ?></h2><p class="text-muted mb-0"><?php echo e($subtitle); ?></p></div><a href="product-list.php" class="btn btn-outline-primary">View All</a></div><div class="premium-product-row"><?php foreach($items as $product): ?><article class="card product-card premium-card"><div class="product-img"><?php $img=productImageUrl($product); if($img): ?><img loading="lazy" src="<?php echo e($img); ?>" alt="<?php echo e($product['title']); ?>"><?php else: ?><i class="fas fa-file-alt"></i><?php endif; ?><span class="floating-badge"><?php echo e($badge); ?></span></div><div class="card-body"><span class="badge bg-primary align-self-start"><?php echo e($product['category_name'] ?? 'Digital'); ?></span><h5 class="card-title"><?php echo e($product['title']); ?></h5><p class="text-muted small"><?php echo e(substr($product['description'],0,86)); ?>...</p><p class="small mb-2"><i class="fas fa-star text-warning"></i> <?php echo number_format((float)$product['rating'],1); ?> | <?php echo (int)$product['download_count']; ?> downloads</p><div class="product-meta"><span class="price"><?php echo formatPrice($product['price']); ?></span><a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm">View</a></div></div></article><?php endforeach; ?></div></section>
<?php } ?>
<?php include 'includes/header.php'; ?>
<section class="hero-section enterprise-hero"><div class="container"><div class="hero-panel glass-hero"><div class="hero-content"><span class="badge bg-warning text-dark mb-3">Premium digital marketplace</span><h1>TP7 Digital</h1><p class="lead">Launch faster with polished templates, source-code tools, guides, kits and productivity assets built for creators, students and growing businesses.</p><div class="hero-actions"><a href="product-list.php" class="btn btn-light btn-lg">Explore Products <i class="fas fa-arrow-right ms-2"></i></a><a href="signup.php" class="btn btn-outline-light btn-lg">Create Free Account</a></div><div class="hero-stats"><div class="hero-stat"><strong data-count-to="23">0</strong><span>premium products</span></div><div class="hero-stat"><strong data-count-to="35">0</strong><span>demo orders</span></div><div class="hero-stat"><strong>Instant</strong><span>downloads & invoices</span></div></div></div></div></div></section>
<div class="container">
<section class="row g-3 mb-5"><div class="col-md-4"><div class="card feature-card p-4"><i class="fas fa-bolt fa-2x mb-3"></i><h5>Instant Access</h5><p class="text-muted mb-0">Completed demo payments unlock downloads and invoices immediately.</p></div></div><div class="col-md-4"><div class="card feature-card p-4"><i class="fas fa-shield-alt fa-2x mb-3"></i><h5>Secure Marketplace</h5><p class="text-muted mb-0">Protected routes, secure downloads, audit logs and upload validation.</p></div></div><div class="col-md-4"><div class="card feature-card p-4"><i class="fas fa-chart-line fa-2x mb-3"></i><h5>Business Ready</h5><p class="text-muted mb-0">Analytics, notifications, wishlist, download center and admin intelligence.</p></div></div></section>
<?php renderHomeProducts('Featured Products','Hand-picked premium products for quick wins.', $featured, 'Featured'); ?>
<?php renderHomeProducts('Trending Products','Products getting the most marketplace attention.', $trending, 'Trending'); ?>
<?php renderHomeProducts('New Arrivals','Freshly added assets and tools.', $newArrivals, 'New'); ?>
<?php renderHomeProducts('Best Sellers','High-converting products customers download often.', $bestSellers, 'Best Seller'); ?>
<?php renderHomeProducts('Customer Favorites','Top-rated products with strong engagement.', $favorites, 'Favorite'); ?>
<?php renderHomeProducts('Limited Time Deals','Affordable products to start with today.', $deals, 'Deal'); ?>
<section class="conversion-band mb-5"><div><h2>Ready to build faster?</h2><p>Browse the full marketplace, save products to your wishlist, and complete a demo checkout in minutes.</p></div><a href="product-list.php?sort=popular" class="btn btn-light btn-lg">Shop Popular Products</a></section>
</div>
<?php include 'footer.php'; ?>
