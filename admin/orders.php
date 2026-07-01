<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();
$message = '';
$error = '';

// Handle order status update
if (isset($_POST['update_status'])) {
    requirePostCsrf();
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $stmt = $db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $order_id])) {
        logAudit('order_status_updated', 'order', $order_id, null, ['status' => $status]);
        $orderForNotice = getOrderById($order_id);
        if ($orderForNotice && !empty($orderForNotice['user_id'])) createNotification('Order status updated', 'Your order is now ' . ucfirst($status) . '.', 'order_update', $orderForNotice['user_id'], 'user', 'orders.php?order_id=' . $order_id);
        $message = "Order status updated successfully.";
    } else {
        $error = "Failed to update order status.";
    }
    header("Location: orders.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle order deletion
if (isset($_GET['delete'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/../403.php'; exit; }
    $order_id = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM orders WHERE id = ?");
    if ($stmt->execute([$order_id])) {
        logAudit('order_deleted', 'order', $order_id);
        $message = "Order deleted successfully.";
    } else {
        $error = "Failed to delete order.";
    }
    header("Location: orders.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle messages from redirects
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);
if (isset($_GET['err'])) $error = htmlspecialchars($_GET['err']);

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$query = "SELECT o.*, u.name as user_name, u.email as user_email 
          FROM orders o 
          LEFT JOIN users u ON o.user_id = u.id 
          WHERE 1=1";
$params = [];

if (!empty($status_filter)) {
    $query .= " AND o.status = ?";
    $params[] = $status_filter;
}
if (!empty($search)) {
    $query .= " AND (o.order_number LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}
$query .= " ORDER BY o.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get order items for detailed view
$order_items = [];
if (isset($_GET['view'])) {
    $view_id = (int)$_GET['view'];
    $stmt = $db->prepare("SELECT oi.*, p.file_path FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $stmt->execute([$view_id]);
    $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - TP7 Digital Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.min.css?v=enterprise3">
</head>
<body class="light-mode">
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" style="min-height: 100vh;">
            <div class="position-sticky pt-3">
                <h5 class="text-center py-3">TP7 Digital Admin</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-box"></i> Products</a></li>
                    <li class="nav-item"><a class="nav-link active" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="coupons.php"><i class="fas fa-tag"></i> Coupons</a></li>
                    <li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li>
                    <li class="nav-item"><a class="nav-link" href="support.php"><i class="fas fa-headset"></i> Support</a></li>
                    <li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manage Orders</h1>
                <button id="themeToggleDesktop" class="btn btn-sm btn-outline-secondary"><i class="fas fa-moon"></i> Theme</button>
            </div>

            <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Order #, Customer name or email" value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status Filter</label>
                            <select name="status" class="form-select">
                                <option value="">All Orders</option>
                                <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option><option value="processing" <?php echo $status_filter == 'processing' ? 'selected' : ''; ?>>Processing</option><option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="failed" <?php echo $status_filter == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                <option value="refunded" <?php echo $status_filter == 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <a href="orders.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr><th>ID</th><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                <tr><td colspan="7" class="text-center">No orders found</td></tr>
                                <?php else: foreach ($orders as $order): ?>
                                <tr>
                                    <td><?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                    <td><?php echo htmlspecialchars($order['user_name'] ?? 'Guest') . '<br><small>' . htmlspecialchars($order['user_email'] ?? 'N/A') . '</small>'; ?></td>
                                    <td><?php echo formatPrice($order['total_amount']); ?></td>
                                    <td><span class="badge bg-<?php echo $order['status'] == 'completed' ? 'success' : ($order['status'] == 'pending' ? 'warning' : 'danger'); ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-info" data-mdb-toggle="modal" data-mdb-target="#viewModal<?php echo $order['id']; ?>"><i class="fas fa-eye"></i></button>
                                        <button class="btn btn-sm btn-warning" data-mdb-toggle="modal" data-mdb-target="#statusModal<?php echo $order['id']; ?>"><i class="fas fa-edit"></i></button>
                                        <a href="?delete=<?php echo $order['id']; ?>&csrf_token=<?php echo e(csrfToken()); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>

                                <!-- View Order Modal -->
                                <div class="modal fade" id="viewModal<?php echo $order['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Order Details - <?php echo htmlspecialchars($order['order_number']); ?></h5>
                                                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['billing_name']); ?> (<?php echo htmlspecialchars($order['billing_email']); ?>)</p>
                                                <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($order['billing_address'])); ?></p>
                                                <p><strong>Payment Method:</strong> <?php echo ucfirst($order['payment_method'] ?? 'N/A'); ?></p>
                                                <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($order['transaction_id'] ?? 'N/A'); ?></p>
                                                <hr>
                                                <h6>Items:</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead><tr><th>Product</th><th>Price</th></tr></thead>
                                                        <tbody>
                                                        <?php
                                                        $items = getOrderItems($order['id']);
                                                        foreach ($items as $item): ?>
                                                        <tr><td><?php echo htmlspecialchars($item['product_name']); ?></td><td><?php echo formatPrice($item['price']); ?></td></tr>
                                                        <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <hr>
                                                <p><strong>Subtotal:</strong> <?php echo formatPrice($order['total_amount'] + $order['discount_amount'] - $order['tax_amount']); ?></p>
                                                <p><strong>Discount:</strong> -<?php echo formatPrice($order['discount_amount']); ?></p>
                                                <p><strong>Tax:</strong> <?php echo formatPrice($order['tax_amount']); ?></p>
                                                <h5>Total: <?php echo formatPrice($order['total_amount']); ?></h5>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Update Status Modal -->
                                <div class="modal fade" id="statusModal<?php echo $order['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Order Status</h5>
                                                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
                                            </div>
                                            <form method="POST"><?php echo csrfField(); ?>
                                                <div class="modal-body">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">Status</label>
                                                        <select name="status" class="form-select">
                                                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option><option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option><option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                            <option value="failed" <?php echo $order['status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                                            <option value="refunded" <?php echo $order['status'] == 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                                                    <button type="submit" name="update_status" class="btn btn-primary">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
<script src="../assets/js/main.min.js?v=enterprise3"></script>
</body>
</html>
