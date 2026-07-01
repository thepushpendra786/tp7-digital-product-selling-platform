<?php
require_once 'includes/auth.php';
requireLogin();

$db = getDB();
$user = getUser();
$error = '';
$success = '';

// Update profile
if (isset($_POST['update_profile'])) {
    requirePostCsrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($name)) {
        $error = "Name is required.";
    } elseif (!isValidEmail($email)) {
        $error = "Invalid email format.";
    } else {
        // Check if email already exists for another user
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $error = "Email already used by another account.";
        } else {
            $stmt = $db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
            if ($stmt->execute([$name, $email, $_SESSION['user_id']])) {
                logAudit('profile_updated', 'user', $_SESSION['user_id'], null, ['email' => $email], $_SESSION['user_id']);
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $success = "Profile updated successfully.";
            } else {
                $error = "Update failed.";
            }
        }
    }
}

// Change password
if (isset($_POST['change_password'])) {
    requirePostCsrf();
    $old = $_POST['old_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    if (empty($old) || empty($new) || empty($confirm)) {
        $error = "All password fields are required.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } elseif (strlen($new) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $hash = $stmt->fetchColumn();
        if (password_verify($old, $hash)) {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$newHash, $_SESSION['user_id']])) {
                createNotification('Password changed', 'Your password was updated successfully.', 'security', $_SESSION['user_id'], 'user', 'profile.php');
                logAudit('password_changed', 'user', $_SESSION['user_id'], null, null, $_SESSION['user_id']);
                $success = "Password changed successfully.";
            } else {
                $error = "Failed to change password.";
            }
        } else {
            $error = "Old password is incorrect.";
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <h2 class="mb-4"><i class="fas fa-user-circle me-2"></i>My Profile</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Edit Profile</h5>
                    <form method="POST"><?php echo csrfField(); ?>
                        <input type="hidden" name="update_profile" value="1">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <h5>Change Password</h5>
                    <form method="POST"><?php echo csrfField(); ?>
                        <input type="hidden" name="change_password" value="1">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                            <small class="text-muted">Minimum 6 characters</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-warning">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>