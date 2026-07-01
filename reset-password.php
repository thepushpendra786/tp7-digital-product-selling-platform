<?php
require_once 'includes/auth.php';
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$token = $_GET['token'] ?? '';
$db = getDB();
$error = '';
$success = '';
$valid = false;
$userId = 0;

if ($token === '') {
    $error = 'No reset token provided.';
} else {
    $stmt = $db->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1');
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $valid = true;
        $userId = (int)$user['id'];
    } else {
        $error = 'Invalid or expired reset token. Please request a new password reset link.';
    }
}

if (isset($_POST['reset']) && $valid) {
    requirePostCsrf();
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($password === '' || $confirm === '') {
        $error = 'Please fill in all fields.';
    } elseif (!isStrongPassword($password)) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        if ($db->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?')->execute([$hash, $userId])) {
            createNotification('Password changed', 'Your TP7 Digital password was reset successfully.', 'security', $userId, 'user', 'profile.php');
            logAudit('password_reset_completed', 'user', $userId, null, null, $userId);
            $success = "Password has been reset successfully. <a href='login.php'>Login now</a>";
            $valid = false;
        } else {
            $error = 'Failed to reset password. Please try again.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>
<div class="container"><div class="row justify-content-center"><div class="col-md-7 col-lg-5"><div class="card auth-card p-4"><div class="text-center mb-4"><span class="badge bg-primary mb-2">Secure Reset</span><h1 class="h3">Reset Password</h1><p class="text-muted">Create a new password for your account.</p></div><?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?><?php if ($valid && !$success): ?><form method="POST"><?php echo csrfField(); ?><div class="mb-3"><label class="form-label">New Password</label><input type="password" name="password" class="form-control" required><small class="text-muted">Minimum 6 characters</small></div><div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div><button type="submit" name="reset" class="btn btn-primary btn-lg w-100">Reset Password</button></form><?php elseif (!$valid && !$success): ?><div class="text-center"><a href="forgot-password.php" class="btn btn-primary">Request New Reset Link</a></div><?php endif; ?><div class="text-center mt-3"><a href="login.php">Back to Login</a></div></div></div></div></div>
<?php include 'footer.php'; ?>