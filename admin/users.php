<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();
$message = '';
$error = '';

// Handle user status toggle (block/unblock)
if (isset($_GET['toggle_status'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/../403.php'; exit; }
    $user_id = (int)$_GET['toggle_status'];
    $stmt = $db->prepare("SELECT status FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $current = $stmt->fetchColumn();
    $new_status = ($current == 'active') ? 'blocked' : 'active';
    $stmt = $db->prepare("UPDATE users SET status = ? WHERE id = ?");
    if ($stmt->execute([$new_status, $user_id])) {
        logAudit('user_status_updated', 'user', $user_id, ['status' => $current], ['status' => $new_status]);
        createNotification('Account status updated', 'Your account status is now ' . ucfirst($new_status) . '.', 'security', $user_id, 'user', 'profile.php');
        $message = "User status updated to " . ucfirst($new_status);
    } else {
        $error = "Failed to update user status.";
    }
    header("Location: users.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle user deletion
if (isset($_GET['delete'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/../403.php'; exit; }
    $user_id = (int)$_GET['delete'];
    // Prevent deleting own account
    if ($user_id == $_SESSION['user_id']) {
        $error = "You cannot delete your own admin account.";
    } else {
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$user_id])) {
            logAudit('user_deleted', 'user', $user_id);
            $message = "User deleted successfully.";
        } else {
            $error = "Failed to delete user.";
        }
    }
    header("Location: users.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle role update
if (isset($_POST['update_role'])) {
    requirePostCsrf();
    $user_id = (int)($_POST['user_id'] ?? 0);
    $new_role = $_POST['role'] ?? 'user';
    $allowed_roles = ['user', 'admin', 'super_admin'];
    if (in_array($new_role, $allowed_roles)) {
        $stmt = $db->prepare("UPDATE users SET role = ? WHERE id = ?");
        if ($stmt->execute([$new_role, $user_id])) {
            logAudit('user_role_updated', 'user', $user_id, null, ['role' => $new_role]);
            $message = "User role updated successfully.";
        } else {
            $error = "Failed to update role.";
        }
    } else {
        $error = "Invalid role.";
    }
    header("Location: users.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit;
}

// Handle messages
if (isset($_GET['msg'])) $message = htmlspecialchars($_GET['msg']);
if (isset($_GET['err'])) $error = htmlspecialchars($_GET['err']);

// Search and filter
$search = $_GET['search'] ?? '';
$role_filter = $_GET['role'] ?? '';

$query = "SELECT * FROM users WHERE 1=1";
$params = [];
if (!empty($search)) {
    $query .= " AND (name LIKE ? OR email LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
}
if (!empty($role_filter)) {
    $query .= " AND role = ?";
    $params[] = $role_filter;
}
$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - TP7 Digital Admin</title>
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
                    <li class="nav-item"><a class="nav-link active" href="users.php"><i class="fas fa-users"></i> Users</a></li>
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
                <h1 class="h2">Manage Users</h1>
                <button id="themeToggleDesktop" class="btn btn-sm btn-outline-secondary"><i class="fas fa-moon"></i> Theme</button>
            </div>

            <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label">Search</label>
                            <input type="text" name="search" class="form-control" placeholder="Name or email" value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Role Filter</label>
                            <select name="role" class="form-select">
                                <option value="">All Roles</option>
                                <option value="user" <?php echo $role_filter == 'user' ? 'selected' : ''; ?>>User</option>
                                <option value="admin" <?php echo $role_filter == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                <option value="super_admin" <?php echo $role_filter == 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <a href="users.php" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Users Table -->
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Registered</th><th>Actions</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($users)): ?>
                                <tr><td colspan="7" class="text-center">No users found</td></tr>
                                <?php else: foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <?php if ($user['role'] == 'super_admin'): ?>
                                            <span class="badge bg-danger">Super Admin</span>
                                        <?php elseif ($user['role'] == 'admin'): ?>
                                            <span class="badge bg-warning">Admin</span>
                                        <?php else: ?>
                                            <span class="badge bg-info">User</span>
                                        <?php endif; ?>
                                     </td>
                                    <td>
                                        <?php if ($user['status'] == 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Blocked</span>
                                        <?php endif; ?>
                                     </td>
                                    <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-mdb-toggle="modal" data-mdb-target="#roleModal<?php echo $user['id']; ?>"><i class="fas fa-user-tag"></i></button>
                                        <a href="?toggle_status=<?php echo $user['id']; ?>&csrf_token=<?php echo e(csrfToken()); ?>" class="btn btn-sm btn-warning" onclick="return confirm('Toggle user status?')"><i class="fas fa-ban"></i></a>
                                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                            <a href="?delete=<?php echo $user['id']; ?>&csrf_token=<?php echo e(csrfToken()); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this user? This action is permanent.')"><i class="fas fa-trash"></i></a>
                                        <?php endif; ?>
                                     </td>
                                </tr>

                                <!-- Change Role Modal -->
                                <div class="modal fade" id="roleModal<?php echo $user['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Change Role - <?php echo htmlspecialchars($user['name']); ?></h5>
                                                <button type="button" class="btn-close" data-mdb-dismiss="modal"></button>
                                            </div>
                                            <form method="POST"><?php echo csrfField(); ?>
                                                <div class="modal-body">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">Role</label>
                                                        <select name="role" class="form-select">
                                                            <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                                            <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                                            <?php if (isSuperAdmin()): ?>
                                                            <option value="super_admin" <?php echo $user['role'] == 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                                                            <?php endif; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-mdb-dismiss="modal">Cancel</button>
                                                    <button type="submit" name="update_role" class="btn btn-primary">Update Role</button>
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