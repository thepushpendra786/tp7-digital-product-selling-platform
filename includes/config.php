<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_samesite', 'Lax');
    $sessionDir = PHP_SAPI === 'cli' ? rtrim(sys_get_temp_dir(), '\/') . DIRECTORY_SEPARATOR . 'tp7_sessions' : __DIR__ . '/../cache/sessions';
    if (!is_dir($sessionDir)) { @mkdir($sessionDir, 0775, true); }
    if (is_dir($sessionDir) && is_writable($sessionDir)) { session_save_path($sessionDir); }
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        ini_set('session.cookie_secure', '1');
    }
    session_start();
}

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tp7_digital');

define('SITE_URL', 'http://localhost:8080/tp7_digital/');
define('ADMIN_URL', SITE_URL . 'admin/');

define('APP_ENV', 'production');
error_reporting(E_ALL);
ini_set('display_errors', APP_ENV === 'development' ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../php-error.log');

date_default_timezone_set('Asia/Kolkata');
?>