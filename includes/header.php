<?php
$siteName = getSetting('site_name') ?: 'TP7 Digital';
$currentPage = basename($_SERVER['PHP_SELF']);
$cartCount = array_sum(getCart());
$unreadCount = isLoggedIn() ? getUnreadNotificationCount(isAdmin() ? 'admin' : null) : 0;
$pageTitle = $pageTitle ?? ($currentPage == 'index.php' ? 'Home' : ucwords(str_replace(['-', '.php'], [' ', ''], $currentPage)));
$pageDescription = $pageDescription ?? 'TP7 Digital is a premium digital marketplace for templates, software tools, guides, assets, courses and productivity kits.';
$canonicalUrl = $canonicalUrl ?? SITE_URL . ($currentPage == 'index.php' ? '' : $currentPage);
$ogImage = $ogImage ?? SITE_URL . 'uploads/demo-brand-pack.jpg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo e($siteName); ?> - <?php echo e($pageTitle); ?></title>
    <meta name="description" content="<?php echo e($pageDescription); ?>">
    <link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
    <meta property="og:title" content="<?php echo e($siteName . ' - ' . $pageTitle); ?>">
    <meta property="og:description" content="<?php echo e($pageDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
    <meta property="og:image" content="<?php echo e($ogImage); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#2457d6">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.min.css?v=enterprise3">
    <script type="application/ld+json"><?php echo json_encode(['@context'=>'https://schema.org','@type'=>'Organization','name'=>$siteName,'url'=>SITE_URL]); ?></script>
    <script>const SITE_URL = "<?php echo SITE_URL; ?>";</script>
</head>
<body class="light-mode">
    <div class="app-wrapper">
        <div class="mobile-appbar d-md-none">
            <div class="appbar-content">
                <a class="appbar-logo" href="<?php echo SITE_URL; ?>"><i class="fas fa-store"></i><span><?php echo e($siteName); ?></span></a>
                <div class="appbar-actions">
                    <a href="<?php echo SITE_URL; ?>notifications.php" class="btn-icon position-relative" aria-label="Notifications"><i class="fas fa-bell"></i><?php if ($unreadCount): ?><span class="cart-badge"><?php echo $unreadCount; ?></span><?php endif; ?></a>
                    <button id="themeToggleMobile" class="btn-icon" type="button" aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
                    <a href="<?php echo isLoggedIn() ? SITE_URL . 'profile.php' : SITE_URL . 'login.php'; ?>" class="btn-icon" aria-label="Profile"><i class="fas fa-user-circle"></i></a>
                </div>
            </div>
        </div>

        <nav class="navbar navbar-expand-lg navbar-light desktop-navbar d-none d-md-flex">
            <div class="container">
                <a class="navbar-brand" href="<?php echo SITE_URL; ?>"><i class="fas fa-store me-2"></i><?php echo e($siteName); ?></a>
                <div class="collapse navbar-collapse show" id="desktopNav">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage == 'index.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>">Home</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo in_array($currentPage, ['product-list.php','product-detail.php']) ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>product-list.php">Products</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage == 'downloads.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>downloads.php">Download Center</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage == 'wishlist.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>wishlist.php">Wishlist</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo $currentPage == 'contact.php' ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>contact.php">Support</a></li>
                    </ul>
                    <div class="d-flex align-items-center gap-2">
                        <button id="themeToggleDesktop" class="btn btn-link theme-toggle" type="button" aria-label="Toggle theme"><i class="fas fa-moon"></i></button>
                        <?php if (isLoggedIn()): ?><a href="<?php echo SITE_URL; ?>notifications.php" class="btn btn-outline-primary position-relative" aria-label="Notifications"><i class="fas fa-bell"></i><?php if ($unreadCount): ?><span class="cart-badge"><?php echo $unreadCount; ?></span><?php endif; ?></a><?php endif; ?>
                        <a href="<?php echo SITE_URL; ?>cart.php" class="btn btn-outline-primary position-relative" aria-label="Cart"><i class="fas fa-shopping-cart"></i><span id="cartCountDesktop" class="cart-badge"><?php echo $cartCount; ?></span></a>
                        <?php if (!isLoggedIn()): ?>
                            <a href="<?php echo SITE_URL; ?>login.php" class="btn btn-outline-primary">Login</a><a href="<?php echo SITE_URL; ?>signup.php" class="btn btn-primary">Signup</a>
                        <?php else: ?>
                            <div class="dropdown"><button class="btn btn-secondary dropdown-toggle" type="button" data-mdb-toggle="dropdown"><?php echo e($_SESSION['user_name']); ?></button><ul class="dropdown-menu dropdown-menu-end"><li><a class="dropdown-item" href="<?php echo SITE_URL; ?>profile.php">Profile</a></li><li><a class="dropdown-item" href="<?php echo SITE_URL; ?>orders.php">Orders</a></li><li><a class="dropdown-item" href="<?php echo SITE_URL; ?>downloads.php">Downloads</a></li><li><a class="dropdown-item" href="<?php echo SITE_URL; ?>notifications.php">Notifications</a></li><?php if (isAdmin()): ?><li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>">Admin Panel</a></li><?php endif; ?><li><hr class="dropdown-divider"></li><li><a class="dropdown-item" href="<?php echo SITE_URL; ?>logout.php">Logout</a></li></ul></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
        <main class="main-content">
