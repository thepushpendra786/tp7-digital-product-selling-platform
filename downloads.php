<?php
require_once 'includes/auth.php';
requireLogin();
$db = getDB();
$stmt = $db->prepare("SELECT oi.*, o.id AS order_id, o.order_number, o.created_at AS order_date, o.payment_status, o.status, p.file_path, p.screenshot, p.download_count, p.rating FROM order_items oi JOIN orders o ON o.id=oi.order_id LEFT JOIN products p ON p.id=oi.product_id WHERE o.user_id=? AND (o.payment_status='paid' OR o.status IN ('completed','paid','processing')) ORDER BY o.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$downloads = $stmt->fetchAll(PDO::FETCH_ASSOC);
$recent = $db->prepare("SELECT dl.*, p.title FROM downloads_log dl LEFT JOIN products p ON p.id=dl.product_id WHERE dl.user_id=? ORDER BY dl.downloaded_at DESC LIMIT 8");
$recent->execute([$_SESSION['user_id']]);
$recentRows = $recent->fetchAll(PDO::FETCH_ASSOC);
$pageTitle='Download Center';
$pageDescription='Re-download purchased files, invoices and view recent downloads on TP7 Digital.';
?>
<?php include 'includes/header.php'; ?>
<div class="container"><div class="page-heading"><span class="badge bg-primary mb-2">Premium Download Center</span><h1><i class="fas fa-cloud-download-alt me-2"></i>Download Center</h1><p class="text-muted mb-0">Access purchased products, invoices, purchase history and recent downloads.</p></div>
<?php if (!$downloads): ?><div class="empty-state card p-5 text-center"><i class="fas fa-folder-open fa-4x text-muted mb-3"></i><h3>No downloads available</h3><p class="text-muted">Complete a purchase to unlock your digital files.</p><a href="product-list.php" class="btn btn-primary">Browse Products</a></div><?php else: ?><div class="row g-4"><div class="col-lg-8"><div class="card"><div class="card-header">Purchased Files</div><div class="card-body"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Product</th><th>Order</th><th>Date</th><th>Action</th></tr></thead><tbody><?php foreach($downloads as $d): ?><tr><td><strong><?php echo e($d['product_name']); ?></strong><br><small class="text-muted">Rating <?php echo number_format((float)$d['rating'],1); ?> | Downloads <?php echo (int)$d['download_count']; ?></small></td><td><?php echo e($d['order_number']); ?></td><td><?php echo date('M d, Y', strtotime($d['order_date'])); ?></td><td><a class="btn btn-success btn-sm" href="download.php?order_item_id=<?php echo $d['id']; ?>"><i class="fas fa-download"></i> Download</a> <a class="btn btn-outline-secondary btn-sm" href="download-invoice.php?order_id=<?php echo $d['order_id']; ?>">Invoice</a></td></tr><?php endforeach; ?></tbody></table></div></div></div></div><div class="col-lg-4"><div class="card"><div class="card-header">Recently Downloaded</div><div class="card-body"><?php if(!$recentRows): ?><p class="text-muted mb-0">No recent downloads yet.</p><?php else: foreach($recentRows as $r): ?><div class="mb-3"><strong><?php echo e($r['title'] ?? $r['file_path']); ?></strong><br><small class="text-muted"><?php echo ucfirst($r['status']); ?> - <?php echo date('M d, g:i A', strtotime($r['downloaded_at'])); ?></small></div><?php endforeach; endif; ?></div></div></div></div><?php endif; ?></div><?php include 'footer.php'; ?>
