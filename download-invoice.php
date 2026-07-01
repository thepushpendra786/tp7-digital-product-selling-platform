<?php
require_once 'includes/auth.php';
requireLogin();

$order_id = (int)($_GET['order_id'] ?? 0);
if (!$order_id) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}
$order = getOrderById($order_id);
if (!$order) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}
if (!isAdmin() && (int)$order['user_id'] !== (int)$_SESSION['user_id']) {
    http_response_code(403);
    include __DIR__ . '/403.php';
    exit;
}

$path = $order['invoice_file_path'] ?: $order['invoice_path'];
if (!$path || !file_exists(__DIR__ . '/' . $path)) {
    $path = generateInvoiceForOrder($order_id);
}
$fullPath = __DIR__ . '/' . $path;
if (!$path || !file_exists($fullPath)) {
    http_response_code(500);
    include __DIR__ . '/500.php';
    exit;
}
$filename = basename($fullPath);
header('Content-Type: text/html; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($fullPath));
readfile($fullPath);
exit;
?>