<?php
require_once '../includes/auth.php';
requireAdmin();

$db = getDB();
$message = '';
$error = '';

$allowedStatuses = ['open', 'in_progress', 'closed'];
$allowedPriorities = ['low', 'medium', 'high', 'urgent'];
$allowedResolution = ['unresolved', 'waiting_user', 'resolved'];

if (isset($_POST['reply_ticket'])) {
    requirePostCsrf();
    $ticket_id = (int)($_POST['ticket_id'] ?? 0);
    $admin_reply = trim($_POST['admin_reply'] ?? '');
    $status = in_array($_POST['status'] ?? 'open', $allowedStatuses, true) ? $_POST['status'] : 'open';
    $priority = in_array($_POST['priority'] ?? 'medium', $allowedPriorities, true) ? $_POST['priority'] : 'medium';
    $resolution = in_array($_POST['resolution_status'] ?? 'unresolved', $allowedResolution, true) ? $_POST['resolution_status'] : 'unresolved';

    if ($ticket_id <= 0 || $admin_reply === '') {
        $error = 'Reply message cannot be empty.';
    } else {
        $stmt = $db->prepare('UPDATE support_tickets SET admin_reply = ?, status = ?, priority = ?, resolution_status = ?, updated_at = NOW() WHERE id = ?');
        if ($stmt->execute([$admin_reply, $status, $priority, $resolution, $ticket_id])) {
            $message = 'Reply sent successfully.';
            $ticketStmt = $db->prepare('SELECT user_id, subject FROM support_tickets WHERE id = ?');
            $ticketStmt->execute([$ticket_id]);
            $ticket = $ticketStmt->fetch(PDO::FETCH_ASSOC);
            if ($ticket && !empty($ticket['user_id'])) {
                createNotification('Support ticket updated', 'Admin replied to: ' . $ticket['subject'], 'support_update', $ticket['user_id'], 'user', 'contact.php');
            }
            logAudit('support_ticket_replied', 'support_ticket', $ticket_id, null, ['status' => $status, 'resolution' => $resolution]);
        } else {
            $error = 'Failed to send reply.';
        }
    }
    header('Location: support.php?msg=' . urlencode($message) . '&err=' . urlencode($error));
    exit;
}

if (isset($_GET['delete'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/../403.php'; exit; }
    $ticket_id = (int)$_GET['delete'];
    if ($db->prepare('DELETE FROM support_tickets WHERE id = ?')->execute([$ticket_id])) {
        logAudit('support_ticket_deleted', 'support_ticket', $ticket_id);
        $message = 'Ticket deleted successfully.';
    } else {
        $error = 'Failed to delete ticket.';
    }
    header('Location: support.php?msg=' . urlencode($message) . '&err=' . urlencode($error));
    exit;
}

if (isset($_GET['status_change'])) {
    if (!verifyCsrf($_GET['csrf_token'] ?? '')) { http_response_code(403); include __DIR__ . '/../403.php'; exit; }
    $parts = explode('_', $_GET['status_change']);
    $ticket_id = (int)($parts[0] ?? 0);
    $new_status = $parts[1] ?? 'open';
    if (isset($parts[2])) $new_status .= '_' . $parts[2];
    if ($ticket_id && in_array($new_status, $allowedStatuses, true)) {
        $db->prepare('UPDATE support_tickets SET status = ?, updated_at = NOW() WHERE id = ?')->execute([$new_status, $ticket_id]);
        logAudit('support_ticket_status_updated', 'support_ticket', $ticket_id, null, ['status' => $new_status]);
        $message = 'Ticket status updated.';
    }
    header('Location: support.php?msg=' . urlencode($message));
    exit;
}

if (isset($_GET['msg'])) $message = e($_GET['msg']);
if (isset($_GET['err'])) $error = e($_GET['err']);

$status_filter = $_GET['status'] ?? '';
$priority_filter = $_GET['priority'] ?? '';
$search = trim($_GET['search'] ?? '');

$query = 'SELECT * FROM support_tickets WHERE 1=1';
$params = [];
if ($status_filter !== '' && in_array($status_filter, $allowedStatuses, true)) {
    $query .= ' AND status = ?';
    $params[] = $status_filter;
}
if ($priority_filter !== '' && in_array($priority_filter, $allowedPriorities, true)) {
    $query .= ' AND priority = ?';
    $params[] = $priority_filter;
}
if ($search !== '') {
    $query .= ' AND (name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)';
    $term = '%' . $search . '%';
    array_push($params, $term, $term, $term, $term);
}
$query .= ' ORDER BY FIELD(priority, "urgent", "high", "medium", "low"), FIELD(status, "open", "in_progress", "closed"), updated_at DESC, created_at DESC';
$stmt = $db->prepare($query);
$stmt->execute($params);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

function badgeClass($value) {
    return match($value) {
        'urgent', 'open' => 'danger',
        'high', 'in_progress', 'waiting_user' => 'warning',
        'resolved', 'closed' => 'success',
        'medium' => 'info',
        default => 'secondary'
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Tickets - TP7 Digital Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.min.css?v=enterprise3">
</head>
<body class="light-mode">
<div class="container-fluid"><div class="row">
    <aside class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" style="min-height:100vh;"><div class="position-sticky pt-3"><h5 class="text-center py-3">TP7 Digital Admin</h5><ul class="nav flex-column"><li class="nav-item"><a class="nav-link" href="index.php"><i class="fas fa-chart-pie"></i> Dashboard</a></li><li class="nav-item"><a class="nav-link" href="products.php"><i class="fas fa-box"></i> Products</a></li><li class="nav-item"><a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li><li class="nav-item"><a class="nav-link" href="downloads.php"><i class="fas fa-download"></i> Downloads</a></li><li class="nav-item"><a class="nav-link" href="users.php"><i class="fas fa-users"></i> Users</a></li><li class="nav-item"><a class="nav-link" href="coupons.php"><i class="fas fa-tag"></i> Coupons</a></li><li class="nav-item"><a class="nav-link" href="reports.php"><i class="fas fa-chart-line"></i> Reports</a></li><li class="nav-item"><a class="nav-link active" href="support.php"><i class="fas fa-headset"></i> Support</a></li><li class="nav-item"><a class="nav-link" href="audit-logs.php"><i class="fas fa-clipboard-list"></i> Audit Logs</a></li><li class="nav-item"><a class="nav-link" href="settings.php"><i class="fas fa-cog"></i> Settings</a></li><li class="nav-item"><a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul></div></aside>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap align-items-center pt-3 pb-2 mb-3 border-bottom"><div><h1 class="h2">Support Tickets</h1><p class="text-muted mb-0">Track customer issues, replies, priorities and resolution state.</p></div><button id="themeToggleDesktop" class="btn btn-sm btn-outline-secondary"><i class="fas fa-moon"></i> Theme</button></div>
        <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
        <div class="card mb-4"><div class="card-body"><form method="GET" class="row g-3"><div class="col-md-4"><label class="form-label">Search</label><input type="text" name="search" class="form-control" value="<?php echo e($search); ?>" placeholder="Name, email, subject..."></div><div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="">All Status</option><?php foreach ($allowedStatuses as $s): ?><option value="<?php echo e($s); ?>" <?php echo $status_filter === $s ? 'selected' : ''; ?>><?php echo e(ucwords(str_replace('_', ' ', $s))); ?></option><?php endforeach; ?></select></div><div class="col-md-3"><label class="form-label">Priority</label><select name="priority" class="form-select"><option value="">All Priority</option><?php foreach ($allowedPriorities as $p): ?><option value="<?php echo e($p); ?>" <?php echo $priority_filter === $p ? 'selected' : ''; ?>><?php echo e(ucfirst($p)); ?></option><?php endforeach; ?></select></div><div class="col-md-2 d-flex align-items-end gap-2"><button class="btn btn-primary w-100">Filter</button><a href="support.php" class="btn btn-outline-secondary">Reset</a></div></form></div></div>
        <div class="card"><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>ID</th><th>From</th><th>Subject</th><th>Priority</th><th>Status</th><th>Resolution</th><th>Updated</th><th>Actions</th></tr></thead><tbody><?php if (!$tickets): ?><tr><td colspan="8"><div class="empty-state text-center p-4"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><h5>No tickets found</h5><p class="text-muted mb-0">New customer messages will appear here.</p></div></td></tr><?php else: foreach ($tickets as $ticket): ?><tr><td>#<?php echo (int)$ticket['id']; ?></td><td><strong><?php echo e($ticket['name']); ?></strong><br><small class="text-muted"><?php echo e($ticket['email']); ?></small></td><td><?php echo e($ticket['subject']); ?></td><td><span class="badge bg-<?php echo badgeClass($ticket['priority']); ?>"><?php echo e(ucfirst($ticket['priority'])); ?></span></td><td><span class="badge bg-<?php echo badgeClass($ticket['status']); ?>"><?php echo e(ucwords(str_replace('_', ' ', $ticket['status']))); ?></span></td><td><span class="badge bg-<?php echo badgeClass($ticket['resolution_status']); ?>"><?php echo e(ucwords(str_replace('_', ' ', $ticket['resolution_status']))); ?></span></td><td><?php echo date('M d, Y H:i', strtotime($ticket['updated_at'] ?: $ticket['created_at'])); ?></td><td class="d-flex gap-1"><button class="btn btn-sm btn-info" data-mdb-toggle="modal" data-mdb-target="#ticket<?php echo (int)$ticket['id']; ?>"><i class="fas fa-eye"></i></button><a class="btn btn-sm btn-warning" href="?status_change=<?php echo (int)$ticket['id']; ?>_in_progress&csrf_token=<?php echo e(csrfToken()); ?>" title="Mark in progress"><i class="fas fa-spinner"></i></a><a class="btn btn-sm btn-success" href="?status_change=<?php echo (int)$ticket['id']; ?>_closed&csrf_token=<?php echo e(csrfToken()); ?>" title="Close"><i class="fas fa-check"></i></a><a class="btn btn-sm btn-danger" href="?delete=<?php echo (int)$ticket['id']; ?>&csrf_token=<?php echo e(csrfToken()); ?>" onclick="return confirm('Delete this ticket?')"><i class="fas fa-trash"></i></a></td></tr>
        <div class="modal fade" id="ticket<?php echo (int)$ticket['id']; ?>" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Ticket #<?php echo (int)$ticket['id']; ?> - <?php echo e($ticket['subject']); ?></h5><button type="button" class="btn-close" data-mdb-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><strong>Customer message</strong><div class="border rounded p-3 mt-2 bg-light"><?php echo nl2br(e($ticket['message'])); ?></div></div><?php if (!empty($ticket['user_response'])): ?><div class="mb-3"><strong>User response</strong><div class="border rounded p-3 mt-2 bg-light"><?php echo nl2br(e($ticket['user_response'])); ?></div></div><?php endif; ?><?php if (!empty($ticket['admin_reply'])): ?><div class="mb-3"><strong>Previous admin reply</strong><div class="border rounded p-3 mt-2 bg-light"><?php echo nl2br(e($ticket['admin_reply'])); ?></div></div><?php endif; ?><form method="POST"><?php echo csrfField(); ?><input type="hidden" name="ticket_id" value="<?php echo (int)$ticket['id']; ?>"><div class="mb-3"><label class="form-label">Reply</label><textarea name="admin_reply" class="form-control" rows="4" required></textarea></div><div class="row"><div class="col-md-4 mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><?php foreach ($allowedStatuses as $s): ?><option value="<?php echo e($s); ?>" <?php echo $ticket['status'] === $s ? 'selected' : ''; ?>><?php echo e(ucwords(str_replace('_', ' ', $s))); ?></option><?php endforeach; ?></select></div><div class="col-md-4 mb-3"><label class="form-label">Priority</label><select name="priority" class="form-select"><?php foreach ($allowedPriorities as $p): ?><option value="<?php echo e($p); ?>" <?php echo $ticket['priority'] === $p ? 'selected' : ''; ?>><?php echo e(ucfirst($p)); ?></option><?php endforeach; ?></select></div><div class="col-md-4 mb-3"><label class="form-label">Resolution</label><select name="resolution_status" class="form-select"><?php foreach ($allowedResolution as $r): ?><option value="<?php echo e($r); ?>" <?php echo $ticket['resolution_status'] === $r ? 'selected' : ''; ?>><?php echo e(ucwords(str_replace('_', ' ', $r))); ?></option><?php endforeach; ?></select></div></div><button type="submit" name="reply_ticket" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Send Reply</button></form></div></div></div></div>
        <?php endforeach; endif; ?></tbody></table></div></div></div>
    </main>
</div></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script><script src="../assets/js/main.min.js?v=enterprise3"></script>
</body></html>