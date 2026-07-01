<?php
require_once 'functions.php';

function loginUser($email, $password, $remember = false) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $db->prepare("UPDATE users SET last_login_at = NOW() WHERE id = ?")->execute([$user['id']]);
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $db->prepare("UPDATE users SET remember_token = ? WHERE id = ?")->execute([password_hash($token, PASSWORD_DEFAULT), $user['id']]);
            setcookie('tp7_remember', $user['id'] . ':' . $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
        }
        logAudit('login_success', 'user', $user['id'], null, ['role' => $user['role']], $user['id']);
        createNotification('Security login alert', 'Your account was accessed successfully.', 'security', $user['id'], 'user', 'profile.php');
        return true;
    }
    logAudit('login_failed', 'user', null, null, ['email' => $email]);
    return false;
}

function registerUser($name, $email, $password) {
    $db = getDB();
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    try {
        $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword]);
        $id = (int)$db->lastInsertId();
        createNotification('Welcome to TP7 Digital', 'Your account is ready. Explore products and save favorites.', 'welcome', $id, 'user', 'product-list.php');
        createNotification('New user registered', $name . ' joined TP7 Digital.', 'new_user', null, 'admin', 'admin/users.php');
        logAudit('user_registered', 'user', $id, null, ['email' => $email], $id);
        return $id;
    } catch (PDOException $e) {
        return false;
    }
}

function logoutUser() {
    if (isset($_SESSION['user_id'])) logAudit('logout', 'user', $_SESSION['user_id']);
    setcookie('tp7_remember', '', time() - 3600, '/', '', false, true);
    session_destroy();
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . 'login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        http_response_code(403);
        include __DIR__ . '/../403.php';
        exit;
    }
}
?>
