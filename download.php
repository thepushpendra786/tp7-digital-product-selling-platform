<?php
require_once 'includes/auth.php';
requireLogin();

$db = getDB();
$product_id = (int)($_GET['product_id'] ?? 0);
$order_item_id = (int)($_GET['order_item_id'] ?? 0);
$file = null;
$orderId = null;
$productId = null;

if ($product_id) {
    $productId = $product_id;
    if (!userPurchasedProduct($_SESSION['user_id'], $product_id)) {
        logDownloadEvent($_SESSION['user_id'], null, null, $product_id, null, 'failed');
        http_response_code(403);
        include '403.php';
        exit;
    }
    $stmt = $db->prepare("SELECT file_path FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $file = $stmt->fetchColumn();
} elseif ($order_item_id) {
    $stmt = $db->prepare("SELECT oi.id, oi.order_id, oi.product_id, p.file_path FROM order_items oi JOIN orders o ON oi.order_id=o.id LEFT JOIN products p ON oi.product_id=p.id WHERE oi.id=? AND o.user_id=? AND (o.payment_status='paid' OR o.status IN ('completed','paid','processing'))");
    $stmt->execute([$order_item_id, $_SESSION['user_id']]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$item) {
        logDownloadEvent($_SESSION['user_id'], null, $order_item_id, null, null, 'failed');
        http_response_code(403);
        include '403.php';
        exit;
    }
    $file = $item['file_path'];
    $orderId = (int)$item['order_id'];
    $productId = (int)$item['product_id'];
} else {
    http_response_code(404);
    include '404.php';
    exit;
}

$fullPath = __DIR__ . '/downloads/' . $file;
if (!$file || !file_exists($fullPath)) {
    logDownloadEvent($_SESSION['user_id'], $orderId, $order_item_id ?: null, $productId, $file, 'failed');
    http_response_code(404);
    include '404.php';
    exit;
}

logDownloadEvent($_SESSION['user_id'], $orderId, $order_item_id ?: null, $productId, $file, 'success');
if ($productId) $db->prepare("UPDATE products SET download_count=download_count+1 WHERE id=?")->execute([$productId]);
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file) . '"');
header('Content-Length: ' . filesize($fullPath));
header('Cache-Control: private');
header('Pragma: public');
readfile($fullPath);
exit;
?>
