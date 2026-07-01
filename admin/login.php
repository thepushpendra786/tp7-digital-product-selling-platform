<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (isLoggedIn() && isAdmin()) {
    header('Location: index.php');
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    requirePostCsrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = !empty($_POST['remember']);

    if (!isValidEmail($email) || $password === '') {
        $error = 'Please enter a valid admin email and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND role IN ('admin','super_admin') AND status = 'active' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $db->prepare('UPDATE users SET last_login_at = NOW() WHERE id = ?')->execute([$user['id']]);
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                $db->prepare('UPDATE users SET remember_token = ? WHERE id = ?')->execute([password_hash($token, PASSWORD_DEFAULT), $user['id']]);
                setcookie('tp7_remember', $user['id'] . ':' . $token, time() + 60 * 60 * 24 * 30, '/', '', !empty($_SERVER['HTTPS']), true);
            }
            logAudit('admin_login_success', 'user', $user['id'], null, ['role' => $user['role']], $user['id']);
            createNotification('Admin login alert', 'An administrator signed in successfully.', 'security', null, 'admin', 'admin/index.php');
            header('Location: index.php');
            exit;
        }
        logAudit('admin_login_failed', 'user', null, null, ['email' => $email]);
        $error = 'Invalid admin credentials or insufficient privileges.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TP7 Digital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.min.css?v=enterprise3">
</head>
<body class="admin-auth-screen light-mode">
    <main class="container py-5">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-7 col-lg-5 col-xl-4">
                <div class="card auth-card p-4 fade-in">
                    <div class="text-center mb-4">
                        <span class="badge bg-primary mb-3">Secure Admin</span>
                        <h1 class="h3 mb-2"><i class="fas fa-store me-2"></i>TP7 Digital Admin</h1>
                        <p class="text-muted mb-0">Manage products, orders, analytics and platform settings.</p>
                    </div>
                    <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
                    <form method="POST" autocomplete="on">
                        <?php echo csrfField(); ?>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required autocomplete="email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required autocomplete="current-password">
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberAdmin">
                            <label class="form-check-label" for="rememberAdmin">Remember this admin session</label>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary btn-lg w-100">Login</button>
                    </form>
                    <div class="text-center mt-3"><a href="../index.php">Back to Website</a></div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
    <script src="../assets/js/main.min.js?v=enterprise3"></script>
</body>
</html>