<?php
require_once 'includes/auth.php';
requireLogin();

$orders = getUserOrders($_SESSION['user_id']);
$success = isset($_GET['order_success']);
$successOrderId = (int)($_GET['order_id'] ?? 0);
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="page-heading">
        <span class="badge bg-primary mb-2">Downloads dashboard</span>
        <h1><i class="fas fa-download me-2"></i>My Orders & Downloads</h1>
        <p class="text-muted mb-0">Completed demo payments unlock product downloads and invoice receipts automatically.</p>
    </div>
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> Order completed successfully. Your payment is marked paid, invoice is ready, and product downloads are unlocked.
            <?php if ($successOrderId): ?><a class="btn btn-sm btn-success ms-md-3 mt-2 mt-md-0" href="download-invoice.php?order_id=<?php echo $successOrderId; ?>"><i class="fas fa-file-invoice me-1"></i>Download Invoice</a><?php endif; ?>
            <button type="button" class="btn-close" data-mdb-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div class="text-center py-5"><i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i><h4>No orders yet</h4><p>Browse our products and make your first purchase.</p><a href="product-list.php" class="btn btn-primary">Start Shopping</a></div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
        <?php $isPaid = ($order['payment_status'] ?? '') === 'paid' || in_array($order['status'], ['completed','paid'], true); ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div><strong>Order #<?php echo htmlspecialchars($order['order_number']); ?></strong><small class="text-muted ms-2"><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></small></div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-<?php echo $isPaid ? 'success' : ($order['status'] == 'pending' ? 'warning' : 'secondary'); ?>">Order: <?php echo ucfirst($order['status']); ?></span>
                    <span class="badge bg-<?php echo $isPaid ? 'success' : 'warning'; ?>">Payment: <?php echo ucfirst($order['payment_status'] ?? 'pending'); ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6"><p class="mb-1"><strong>Total Amount:</strong> <?php echo formatPrice($order['total_amount']); ?></p><?php if ($order['discount_amount'] > 0): ?><p class="mb-1"><strong>Discount:</strong> -<?php echo formatPrice($order['discount_amount']); ?></p><?php endif; ?><p class="mb-1"><strong>Tax:</strong> <?php echo formatPrice($order['tax_amount']); ?></p></div>
                    <div class="col-md-6"><p class="mb-1"><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method'] ?? 'N/A'); ?></p><p class="mb-1"><strong>Transaction ID:</strong> <?php echo htmlspecialchars($order['transaction_id'] ?? 'N/A'); ?></p><p class="mb-1"><strong>Invoice:</strong> <?php echo htmlspecialchars($order['invoice_number'] ?? 'Not generated'); ?></p></div>
                </div>
                <hr><h5>Products</h5>
                <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th><th>Action</th></tr></thead><tbody>
                <?php foreach (getOrderItems($order['id']) as $item): ?>
                    <tr><td><?php echo htmlspecialchars($item['product_name']); ?></td><td><?php echo (int)($item['quantity'] ?? 1); ?></td><td><?php echo formatPrice($item['price']); ?></td><td><?php echo formatPrice($item['subtotal'] ?? $item['price']); ?></td><td><?php if ($isPaid): ?><a href="download.php?order_item_id=<?php echo $item['id']; ?>" class="btn btn-sm btn-success"><i class="fas fa-download"></i> Download</a><?php else: ?><span class="text-muted">Available after payment</span><?php endif; ?></td></tr>
                <?php endforeach; ?>
                </tbody></table></div>
                <?php if ($isPaid): ?><div class="mt-3"><a href="download-invoice.php?order_id=<?php echo $order['id']; ?>" class="btn btn-outline-secondary"><i class="fas fa-file-invoice me-2"></i>Download Invoice</a></div><?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
