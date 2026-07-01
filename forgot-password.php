<?php
require_once 'includes/auth.php';
require_once 'includes/email_templates.php';
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if (isset($_POST['reset_request'])) {
    requirePostCsrf();
    $email = trim($_POST['email'] ?? '');
    if (!isValidEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        $db = getDB();
        $stmt = $db->prepare('SELECT id, name FROM users WHERE email = ? AND status = "active" LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $db->prepare('UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?')->execute([$token, $expires, $user['id']]);
            $resetLink = SITE_URL . 'reset-password.php?token=' . $token;
            $preview = passwordResetEmailTemplate($resetLink);
            logAudit('password_reset_requested', 'user', $user['id'], null, ['email' => $email], $user['id']);
            $success = 'Password reset email simulated. <a href="' . e($resetLink) . '">Open reset link</a>';
        } else {
            $success = 'If an active account exists for this email, a reset link has been prepared.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="container"><div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card auth-card p-4"><div class="text-center mb-4"><span class="badge bg-primary mb-2">Account Recovery</span><h1 class="h3">Forgot Password</h1><p class="text-muted">Enter your email and receive a secure reset link.</p></div><?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php else: ?><form method="POST"><?php echo csrfField(); ?><div class="mb-3"><label class="form-label">Email Address</label><input type="email" name="email" class="form-control" required autocomplete="email"></div><button type="submit" name="reset_request" class="btn btn-primary btn-lg w-100">Send Reset Link</button></form><?php endif; ?><div class="text-center mt-3"><a href="login.php">Back to Login</a></div></div></div></div></div>
<?php include 'footer.php'; ?>