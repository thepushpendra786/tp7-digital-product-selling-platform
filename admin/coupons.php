<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();
$message = '';
$error = '';

// Handle delete
if (isset($_GET['delete'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/../403.php'; exit; }
    $id = (int)$_GET['delete'];
    $stmt = $db->prepare("DELETE FROM coupons WHERE id = ?");
    if ($stmt->execute([$id])) {
        logAudit('coupon_deleted', 'coupon', $id);
        $message = "Coupon deleted successfully.";
    } else {
        $error = "Failed to delete coupon.";
    }
    header("Location: coupons.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle add/edit
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$coupon = null;
if ($editId) {
    $stmt = $db->prepare("SELECT * FROM coupons WHERE id = ?");
    $stmt->execute([$editId]);
    $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_POST['save'])) {
    requirePostCsrf();
    $postId = (int)($_POST['coupon_id'] ?? 0);
    if ($postId) $editId = $postId;
    $code = strtoupper(trim($_POST['code'] ?? ''));
    $type = in_array($_POST['type'] ?? 'flat', ['flat','percentage'], true) ? $_POST['type'] : 'flat';
    $value = floatval($_POST['value'] ?? 0);
    $min_amount = floatval($_POST['min_amount'] ?? 0);
    $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
    $usage_limit = !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : null;
    $status = in_array($_POST['status'] ?? 'active', ['active','inactive'], true) ? $_POST['status'] : 'active';
    
    $errors = [];
    if (empty($code)) $errors[] = "Coupon code is required.";
    if ($value <= 0) $errors[] = "Value must be greater than 0.";
    if ($type == 'percentage' && $value > 100) $errors[] = "Percentage cannot exceed 100.";
    
    if (empty($errors)) {
        if ($editId) {
            $stmt = $db->prepare("UPDATE coupons SET code=?, type=?, value=?, min_amount=?, expiry_date=?, usage_limit=?, status=? WHERE id=?");
            $stmt->execute([$code, $type, $value, $min_amount, $expiry_date, $usage_limit, $status, $editId]);
            logAudit('coupon_updated', 'coupon', $editId, null, ['code' => $code, 'status' => $status]);
            $message = "Coupon updated successfully.";
        } else {
            // Check if code exists
            $check = $db->prepare("SELECT id FROM coupons WHERE code = ?");
            $check->execute([$code]);
            if ($check->fetch()) {
                $error = "Coupon code already exists.";
            } else {
                $stmt = $db->prepare("INSERT INTO coupons (code, type, value, min_amount, expiry_date, usage_limit, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$code, $type, $value, $min_amount, $expiry_date, $usage_limit, $status]);
                $newCouponId = (int)$db->lastInsertId();
                logAudit('coupon_created', 'coupon', $newCouponId, null, ['code' => $code, 'type' => $type]);
                createNotification('Coupon alert', 'Use coupon ' . $code . ' on your next purchase.', 'coupon_alert', null, 'all', 'product-list.php');
                $message = "Coupon added successfully.";
            }
        }
    } else {
        $error = implode("<br>", $errors);
    }
    header("Location: coupons.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle messages
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);
if (isset($_GET['err'])) $error = htmlspecialchars($_GET['err']);

// Fetch all coupons
$coupons = $db->query("SELECT * FROM coupons ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Coupons - TP7 Digital Admin</title>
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
                    <li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
                    <li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li class="nav-item"><a class="nav-link active" href="coupons.php"><i class="fas fa-tag"></i> Coupons</a></li>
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
                <h1 class="h2">Manage Coupons</h1>
                <button class="btn btn-primary" data-mdb-toggle="modal" data-mdb-target="#couponModal" onclick="clearForm()">
                    <i class="fas fa-plus"></i> Add New Coupon
                </button>
            </div>

            <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr><th>ID</th><th>Code</th><th>Type</th><th>Value</th><th>Min Amount</th><th>Expiry Date</th><th>Used/Limit</th><th>Status</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($coupons)): ?>
                                <tr><td colspan="9" class="text-center">No coupons found</td></tr>
                                <?php else: foreach ($coupons as $c): ?>
                                <tr>
                                    <td><?php echo $c['id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($c['code']); ?></strong></td>
                                    <td><?php echo ucfirst($c['type']); ?></td>
                                    <td><?php echo $c['type'] == 'percentage' ? $c['value'] . '%' : formatPrice($c['value']); ?></td>
                                    <td><?php echo $c['min_amount'] > 0 ? formatPrice($c['min_amount']) : 'No min'; ?></td>
                                    <td><?php echo $c['expiry_date'] ? date('M d, Y', strtotime($c['expiry_date'])) : 'Never'; ?></td>
                                    <td><?php echo $c['used_count'] . ' / ' . ($c['usage_limit'] ?? '∞'); ?></td>
                                    <td>
                                        <?php if ($c['status'] == 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                     </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" onclick="editCoupon(<?php echo htmlspecialchars(json_encode($c)); ?>)"><i class="fas fa-edit"></i></button>
                                        <a href="?delete=<?php echo $c['id']; ?>&csrf_token=<?php echo e(csrfToken()); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this coupon?')"><i class="fas fa-trash"></i></a>
                                     </td>
                                 </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Coupon Modal -->
<div class="modal fade" id="couponModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Coupon</h5>
                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
            </div>
            <form method="POST"><?php echo csrfField(); ?>
                <div class="modal-body">
                    <input type="hidden" name="save" value="1">
                    <input type="hidden" id="coupon_id" name="coupon_id" value="0">
                    <div class="mb-3">
                        <label class="form-label">Coupon Code</label>
                        <input type="text" name="code" id="code" class="form-control" required placeholder="e.g., SUMMER20">
                        <small class="text-muted">Will be converted to uppercase</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Discount Type</label>
                        <select name="type" id="type" class="form-select" required>
                            <option value="flat">Flat Amount (e.g., $10 off)</option>
                            <option value="percentage">Percentage (%)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Discount Value</label>
                        <input type="number" step="0.01" name="value" id="value" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Minimum Order Amount</label>
                        <input type="number" step="0.01" name="min_amount" id="min_amount" class="form-control" value="0">
                        <small class="text-muted">Leave 0 for no minimum</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expiry Date (optional)</label>
                        <input type="date" name="expiry_date" id="expiry_date" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Usage Limit (optional)</label>
                        <input type="number" name="usage_limit" id="usage_limit" class="form-control" placeholder="e.g., 100">
                        <small class="text-muted">Leave empty for unlimited</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Coupon</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
<script src="../assets/js/main.min.js?v=enterprise3"></script>
<script>
function clearForm() {
    document.getElementById('modalTitle').innerText = 'Add Coupon';
    document.getElementById('coupon_id').value = '0';
    document.getElementById('code').value = '';
    document.getElementById('type').value = 'flat';
    document.getElementById('value').value = '';
    document.getElementById('min_amount').value = '0';
    document.getElementById('expiry_date').value = '';
    document.getElementById('usage_limit').value = '';
    document.getElementById('status').value = 'active';
}
function editCoupon(coupon) {
    document.getElementById('modalTitle').innerText = 'Edit Coupon';
    document.getElementById('coupon_id').value = coupon.id;
    document.getElementById('code').value = coupon.code;
    document.getElementById('type').value = coupon.type;
    document.getElementById('value').value = coupon.value;
    document.getElementById('min_amount').value = coupon.min_amount;
    document.getElementById('expiry_date').value = coupon.expiry_date || '';
    document.getElementById('usage_limit').value = coupon.usage_limit || '';
    document.getElementById('status').value = coupon.status;
    var myModal = new mdb.Modal(document.getElementById('couponModal'));
    myModal.show();
}
</script>
</body>
</html>
