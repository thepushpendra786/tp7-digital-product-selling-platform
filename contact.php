<?php
require_once 'includes/auth.php';
$db = getDB();
$error = '';
$success = '';

if (isset($_POST['submit_ticket'])) {
    requirePostCsrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];
    if ($name === '') $errors[] = 'Name is required.';
    if (!isValidEmail($email)) $errors[] = 'A valid email is required.';
    if ($subject === '') $errors[] = 'Subject is required.';
    if ($message === '') $errors[] = 'Message is required.';

    if (!$errors) {
        $user_id = isLoggedIn() ? (int)$_SESSION['user_id'] : null;
        $stmt = $db->prepare("INSERT INTO support_tickets (user_id, name, email, subject, message, status) VALUES (?, ?, ?, ?, ?, 'open')");
        if ($stmt->execute([$user_id, $name, $email, $subject, $message])) {
            $ticketId = (int)$db->lastInsertId();
            $success = "Your message has been sent. We'll get back to you within 24 hours.";
            createNotification('New support ticket', $subject, 'new_support_ticket', null, 'admin', 'admin/support.php');
            logAudit('support_ticket_created', 'support_ticket', $ticketId, null, ['subject' => $subject], $user_id);
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    } else {
        $error = implode('<br>', array_map('e', $errors));
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="page-heading">
                <span class="badge bg-primary mb-2">Support</span>
                <h1><i class="fas fa-envelope me-2"></i>Contact TP7 Digital</h1>
                <p class="text-muted mb-0">Send product, payment, download or account questions to the support team.</p>
            </div>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
            <?php if ($success): ?>
                <div class="empty-state card p-5 text-center"><i class="fas fa-check-circle fa-4x text-success mb-3"></i><h3>Ticket Created</h3><p class="text-muted"><?php echo e($success); ?></p><a href="product-list.php" class="btn btn-primary">Continue Browsing</a></div>
            <?php else: ?>
                <div class="card"><div class="card-body p-4">
                    <form method="POST">
                        <?php echo csrfField(); ?>
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="<?php echo isLoggedIn() ? e($_SESSION['user_name']) : ''; ?>" required></div>
                            <div class="col-md-6"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" value="<?php echo isLoggedIn() ? e($_SESSION['user_email']) : ''; ?>" required></div>
                            <div class="col-12"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control" required></div>
                            <div class="col-12"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="6" required></textarea></div>
                            <div class="col-12"><button type="submit" name="submit_ticket" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane me-2"></i>Send Message</button></div>
                        </div>
                    </form>
                </div></div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>