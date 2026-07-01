<?php
require_once 'includes/auth.php';
requireLogin();
if (isset($_GET['read'])) markNotificationRead((int)$_GET['read']);
$notifications = getNotifications(50, isAdmin() ? 'admin' : null);
$pageTitle = 'Notifications';
$pageDescription = 'Your TP7 Digital notification center for orders, downloads, offers and security alerts.';
?>
<?php include 'includes/header.php'; ?>
<div class="container"><div class="page-heading"><span class="badge bg-primary mb-2">Notification Center</span><h1><i class="fas fa-bell me-2"></i>Notifications</h1><p class="text-muted mb-0">Stay updated on orders, downloads, coupons, offers and account security.</p></div>
<?php if (!$notifications): ?><div class="empty-state card p-5 text-center"><i class="fas fa-bell-slash fa-4x text-muted mb-3"></i><h3>No notifications yet</h3><p class="text-muted">You are all caught up. New order updates and offers will appear here.</p><a href="product-list.php" class="btn btn-primary">Explore Products</a></div><?php else: ?>
<div class="card"><div class="card-body p-0"><?php foreach($notifications as $n): ?><a class="notification-row <?php echo $n['is_read'] ? '' : 'unread'; ?>" href="notifications.php?read=<?php echo $n['id']; ?>"><div class="notification-icon"><i class="fas fa-<?php echo $n['is_read'] ? 'check' : 'sparkles'; ?>"></i></div><div><strong><?php echo e($n['title']); ?></strong><p class="mb-1 text-muted"><?php echo e($n['message']); ?></p><small><?php echo date('M d, Y g:i A', strtotime($n['created_at'])); ?></small></div></a><?php endforeach; ?></div></div>
<?php endif; ?></div><?php include 'footer.php'; ?>
