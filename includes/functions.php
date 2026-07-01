<?php
require_once 'db.php';

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin', 'super_admin'], true); }
function isSuperAdmin() { return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'super_admin'; }

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function sanitize($input) { return htmlspecialchars(trim((string)$input), ENT_QUOTES, 'UTF-8'); }
function isValidEmail($email) { return filter_var($email, FILTER_VALIDATE_EMAIL); }
function isStrongPassword($password) { return strlen($password) >= 6; }
function validateCheckout($billing_name, $billing_email, $billing_address) { return trim($billing_name) !== '' && isValidEmail($billing_email) && trim($billing_address) !== ''; }
function clientIp() { return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'; }

function csrfToken() {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrfField() { return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">'; }
function verifyCsrf($token) { return isset($_SESSION['csrf_token']) && is_string($token) && hash_equals($_SESSION['csrf_token'], $token); }
function requirePostCsrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verifyCsrf($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        include __DIR__ . '/../403.php';
        exit;
    }
}

function slugify($text) {
    $text = strtolower(trim((string)$text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text ?: 'item';
}

function getUser($user_id = null) {
    $db = getDB();
    $id = $user_id ?? $_SESSION['user_id'] ?? 0;
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([(int)$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function ensureCategory($name) {
    $name = trim($name);
    if ($name === '') return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT id FROM categories WHERE LOWER(name)=LOWER(?) LIMIT 1");
    $stmt->execute([$name]);
    $id = $stmt->fetchColumn();
    if ($id) return (int)$id;
    $base = slugify($name);
    $slug = $base;
    $i = 2;
    while (true) {
        $stmt = $db->prepare("SELECT id FROM categories WHERE slug=? LIMIT 1");
        $stmt->execute([$slug]);
        if (!$stmt->fetchColumn()) break;
        $slug = $base . '-' . $i++;
    }
    $stmt = $db->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)");
    $stmt->execute([$name, $slug]);
    logAudit('category_created', 'category', (int)$db->lastInsertId(), null, ['name' => $name, 'slug' => $slug]);
    return (int)$db->lastInsertId();
}

function getAllCategories() {
    return getDB()->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
}
function getCategoriesWithProductCounts() {
    return getDB()->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id AND p.status='active' GROUP BY c.id ORDER BY c.name")->fetchAll(PDO::FETCH_ASSOC);
}

function getCart() { return $_SESSION['cart'] ?? []; }
function addToCart($product_id, $quantity = 1) {
    $product_id = (int)$product_id;
    $quantity = max(1, (int)$quantity);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity;
}
function removeFromCart($product_id) { unset($_SESSION['cart'][(int)$product_id]); }
function updateCartQuantity($product_id, $quantity) { ((int)$quantity <= 0) ? removeFromCart($product_id) : $_SESSION['cart'][(int)$product_id] = (int)$quantity; }
function clearCart() { unset($_SESSION['cart']); }

function getCartItems() {
    $cart = getCart();
    if (!$cart) return [];
    $ids = array_map('intval', array_keys($cart));
    $stmt = getDB()->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id IN (" . implode(',', array_fill(0, count($ids), '?')) . ") AND p.status='active'");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($products as &$product) {
        $product['quantity'] = max(1, (int)($cart[$product['id']] ?? 1));
        $product['subtotal'] = (float)$product['price'] * $product['quantity'];
    }
    return $products;
}
function getCartTotal() { return array_reduce(getCartItems(), fn($t, $i) => $t + (float)$i['subtotal'], 0.0); }

function getFeaturedProducts($limit = 4) { return getProductCollection('featured', $limit); }
function getProduct($id) {
    $stmt = getDB()->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=? AND p.status='active'");
    $stmt->execute([(int)$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function getRelatedProducts($category_id, $exclude_id, $limit = 4) {
    $stmt = getDB()->prepare("SELECT * FROM products WHERE category_id=? AND id!=? AND status='active' ORDER BY rating DESC, created_at DESC LIMIT ?");
    $stmt->bindValue(1, (int)$category_id, PDO::PARAM_INT);
    $stmt->bindValue(2, (int)$exclude_id, PDO::PARAM_INT);
    $stmt->bindValue(3, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getProductCollection($type, $limit = 3) {
    $db = getDB();
    $limit = max(1, min(12, (int)$limit));
    $where = "p.status='active'";
    $order = "p.created_at DESC";
    if ($type === 'featured') { $where .= " AND p.featured=1"; $order = "p.rating DESC, p.created_at DESC"; }
    if ($type === 'trending') $order = "p.views_count DESC, p.download_count DESC";
    if ($type === 'bestseller') $order = "p.download_count DESC, p.reviews_count DESC";
    if ($type === 'favorites') $order = "p.rating DESC, p.reviews_count DESC";
    if ($type === 'deals') $where .= " AND p.price <= 700";
    $stmt = $db->prepare("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE $where ORDER BY $order LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function productImageUrl($product) {
    $file = is_array($product) ? ($product['screenshot'] ?? '') : $product;
    if (!$file) return '';
    $file = ltrim(str_replace('\\', '/', $file), '/');
    foreach ([$file, 'products/' . basename($file)] as $candidate) {
        if (file_exists(__DIR__ . '/../uploads/' . $candidate)) return SITE_URL . 'uploads/' . str_replace('%2F', '/', rawurlencode($candidate));
    }
    return SITE_URL . 'uploads/' . str_replace('%2F', '/', rawurlencode($file));
}

function getSetting($key) {
    $stmt = getDB()->prepare("SELECT setting_value FROM settings WHERE setting_key=?");
    $stmt->execute([$key]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['setting_value'] : null;
}
function updateSetting($key, $value) {
    $stmt = getDB()->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
    return $stmt->execute([$key, $value]);
}
function validateCoupon($code, $cartTotal) {
    $stmt = getDB()->prepare("SELECT * FROM coupons WHERE UPPER(code)=UPPER(?) AND status='active' AND (expiry_date IS NULL OR expiry_date>=CURDATE()) AND (usage_limit IS NULL OR used_count<usage_limit)");
    $stmt->execute([trim($code)]);
    $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$coupon || ((float)$coupon['min_amount'] > 0 && $cartTotal < (float)$coupon['min_amount'])) return null;
    return $coupon;
}
function calculateDiscount($coupon, $cartTotal) { return !$coupon ? 0 : ($coupon['type'] === 'percentage' ? round($cartTotal * (float)$coupon['value'] / 100, 2) : min((float)$coupon['value'], $cartTotal)); }

function createOrder($user_id, $cartItems, $cartTotal, $discountAmount, $taxAmount, $couponCode, $paymentMethod, $transactionId, $billingInfo, $status = 'pending', $paymentStatus = 'pending') {
    $db = getDB();
    $totalAmount = round($cartTotal - $discountAmount + $taxAmount, 2);
    $orderNumber = 'ORD-' . strtoupper(bin2hex(random_bytes(4))) . '-' . date('His');
    $completedAt = in_array($status, ['completed', 'paid'], true) ? date('Y-m-d H:i:s') : null;
    $stmt = $db->prepare("INSERT INTO orders (user_id, order_number, total_amount, discount_amount, tax_amount, coupon_code, payment_method, transaction_id, status, payment_status, billing_name, billing_email, billing_address, completed_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $orderNumber, $totalAmount, $discountAmount, $taxAmount, $couponCode, $paymentMethod, $transactionId, $status, $paymentStatus, $billingInfo['name'], $billingInfo['email'], $billingInfo['address'], $completedAt]);
    $order_id = (int)$db->lastInsertId();
    foreach ($cartItems as $item) {
        $qty = max(1, (int)($item['quantity'] ?? 1));
        $subtotal = round((float)$item['price'] * $qty, 2);
        $stmt = $db->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['id'], $item['title'], $item['price'], $qty, $subtotal]);
        $db->prepare("UPDATE products SET download_count=download_count+? WHERE id=?")->execute([$qty, $item['id']]);
    }
    if ($couponCode) $db->prepare("UPDATE coupons SET used_count=used_count+1 WHERE UPPER(code)=UPPER(?)")->execute([$couponCode]);
    return $order_id;
}
function createDemoPaidOrder($user_id, $cartItems, $cartTotal, $discountAmount, $taxAmount, $couponCode, $billingInfo) {
    if (!$cartItems) return false;
    $db = getDB();
    $db->beginTransaction();
    try {
        $transactionId = 'DEMO-' . strtoupper(bin2hex(random_bytes(6)));
        $orderId = createOrder($user_id, $cartItems, $cartTotal, $discountAmount, $taxAmount, $couponCode, 'Demo Payment', $transactionId, $billingInfo, 'completed', 'paid');
        $total = round($cartTotal - $discountAmount + $taxAmount, 2);
        $stmt = $db->prepare("INSERT INTO payments (order_id,user_id,amount,currency,payment_method,transaction_id,status,gateway_response,paid_at) VALUES (?, ?, ?, ?, 'Demo Payment', ?, 'paid', ?, NOW())");
        $stmt->execute([$orderId, $user_id, $total, getSetting('currency') ?: 'INR', $transactionId, json_encode(['mode'=>'demo','message'=>'Simulated successful demo payment'])]);
        generateInvoiceForOrder($orderId);
        createNotification('Order completed', 'Your order has been paid and downloads are ready.', 'order_success', $user_id, 'user', 'orders.php?order_id=' . $orderId);
        createNotification('New paid order', 'A demo payment order was completed.', 'new_order', null, 'admin', 'admin/orders.php?view=' . $orderId);
        logAudit('order_completed', 'order', $orderId, null, ['payment_status'=>'paid'], $user_id);
        $db->commit();
        return $orderId;
    } catch (Throwable $e) {
        if ($db->inTransaction()) $db->rollBack();
        error_log('Demo order failed: ' . $e->getMessage());
        return false;
    }
}
function getUserOrders($user_id) {
    $stmt = getDB()->prepare("SELECT o.*, p.status AS payment_record_status, i.invoice_number FROM orders o LEFT JOIN payments p ON p.order_id=o.id LEFT JOIN invoices i ON i.order_id=o.id WHERE o.user_id=? ORDER BY o.created_at DESC");
    $stmt->execute([(int)$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getOrderItems($order_id) {
    $stmt = getDB()->prepare("SELECT oi.*, p.file_path FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
    $stmt->execute([(int)$order_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function userPurchasedProduct($user_id, $product_id) {
    $stmt = getDB()->prepare("SELECT oi.id FROM order_items oi JOIN orders o ON oi.order_id=o.id WHERE o.user_id=? AND oi.product_id=? AND (o.status IN ('completed','paid') OR o.payment_status='paid')");
    $stmt->execute([(int)$user_id, (int)$product_id]);
    return (bool)$stmt->fetch();
}
function getOrderById($order_id) {
    $stmt = getDB()->prepare("SELECT o.*, u.name AS user_name, u.email AS user_email, p.status AS payment_record_status, p.paid_at, i.invoice_number, i.file_path AS invoice_file_path FROM orders o LEFT JOIN users u ON u.id=o.user_id LEFT JOIN payments p ON p.order_id=o.id LEFT JOIN invoices i ON i.order_id=o.id WHERE o.id=?");
    $stmt->execute([(int)$order_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
function generateInvoiceForOrder($order_id) {
    $db = getDB();
    $order = getOrderById($order_id);
    if (!$order) return false;
    $items = getOrderItems($order_id);
    $invoiceNumber = $order['invoice_number'] ?: 'INV-' . date('Ymd') . '-' . str_pad((string)$order_id, 5, '0', STR_PAD_LEFT);
    $dir = __DIR__ . '/../invoices';
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $fileName = $invoiceNumber . '.html';
    $rows = '';
    foreach ($items as $item) $rows .= '<tr><td>' . e($item['product_name']) . '</td><td>' . (int)($item['quantity'] ?? 1) . '</td><td>' . formatPrice($item['price']) . '</td><td>' . formatPrice($item['subtotal'] ?? $item['price']) . '</td></tr>';
    $html = '<!doctype html><html><head><meta charset="utf-8"><title>Invoice ' . e($invoiceNumber) . '</title><style>body{font-family:Arial,sans-serif;color:#17202a;margin:32px}.box{border:1px solid #dde5ee;padding:20px;border-radius:8px}.head{display:flex;justify-content:space-between;gap:20px}.muted{color:#657384}table{width:100%;border-collapse:collapse;margin-top:18px}th,td{border-bottom:1px solid #dde5ee;padding:10px;text-align:left}.total{text-align:right;font-size:20px;font-weight:700}.badge{display:inline-block;padding:6px 10px;border-radius:20px;background:#e7f7ef;color:#0b7f49;font-weight:700}</style></head><body><div class="box"><div class="head"><div><h1>TP7 Digital</h1><p class="muted">Digital Product Invoice</p></div><div><h2>' . e($invoiceNumber) . '</h2><p><span class="badge">' . e(ucfirst($order['status'])) . '</span></p></div></div><hr><p><strong>Order ID:</strong> ' . (int)$order['id'] . '<br><strong>Order Number:</strong> ' . e($order['order_number']) . '<br><strong>Date & Time:</strong> ' . date('F j, Y g:i A', strtotime($order['created_at'])) . '<br><strong>Payment Method:</strong> ' . e($order['payment_method'] ?: 'Demo Payment') . '<br><strong>Transaction ID:</strong> ' . e($order['transaction_id'] ?: 'N/A') . '<br><strong>Payment Status:</strong> ' . e(ucfirst($order['payment_status'] ?: 'paid')) . '</p><h3>User Details</h3><p><strong>Name:</strong> ' . e($order['billing_name'] ?: $order['user_name']) . '<br><strong>Email:</strong> ' . e($order['billing_email'] ?: $order['user_email']) . '<br><strong>Address:</strong> ' . nl2br(e($order['billing_address'] ?: 'N/A')) . '</p><h3>Product Details</h3><table><thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr></thead><tbody>' . $rows . '</tbody></table><p class="total">Discount: -' . formatPrice($order['discount_amount']) . '<br>Tax: ' . formatPrice($order['tax_amount']) . '<br>Amount: ' . formatPrice($order['total_amount']) . '</p></div></body></html>';
    file_put_contents($dir . '/' . $fileName, $html);
    $rel = 'invoices/' . $fileName;
    $stmt = $db->prepare("INSERT INTO invoices (order_id, invoice_number, file_path, generated_at) VALUES (?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE invoice_number=VALUES(invoice_number), file_path=VALUES(file_path), generated_at=NOW()");
    $stmt->execute([$order_id, $invoiceNumber, $rel]);
    $db->prepare("UPDATE orders SET invoice_number=?, invoice_path=? WHERE id=?")->execute([$invoiceNumber, $rel, $order_id]);
    return $rel;
}

function getTaxRate() { return (float)getSetting('tax_rate'); }
function getCurrencySymbol() { $symbols=['USD'=>'$','EUR'=>'EUR ','GBP'=>'GBP ','INR'=>'Rs. ']; return $symbols[getSetting('currency') ?: 'INR'] ?? '$'; }
function formatPrice($price) { return getCurrencySymbol() . number_format((float)$price, 2); }

function logAudit($action, $entityType = null, $entityId = null, $oldValue = null, $newValue = null, $userId = null) {
    try { $stmt=getDB()->prepare("INSERT INTO audit_logs (user_id, actor_name, action, entity_type, entity_id, old_value, new_value, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"); $stmt->execute([$userId ?? ($_SESSION['user_id'] ?? null), $_SESSION['user_name'] ?? null, $action, $entityType, $entityId, is_scalar($oldValue)?$oldValue:json_encode($oldValue), is_scalar($newValue)?$newValue:json_encode($newValue), clientIp()]); } catch(Throwable $e) { error_log('Audit log failed: '.$e->getMessage()); }
}
function createNotification($title, $message, $type = 'info', $userId = null, $roleScope = 'user', $link = null) {
    try { $stmt=getDB()->prepare("INSERT INTO notifications (user_id, role_scope, type, title, message, link) VALUES (?, ?, ?, ?, ?, ?)"); $stmt->execute([$userId,$roleScope,$type,$title,$message,$link]); return (int)getDB()->lastInsertId(); } catch(Throwable $e) { return false; }
}
function getUnreadNotificationCount($scope = null) {
    if (!isLoggedIn()) return 0;
    if ($scope === 'admin' && isAdmin()) { $stmt=getDB()->prepare("SELECT COUNT(*) FROM notifications WHERE is_read=0 AND (role_scope IN ('admin','all') OR user_id=?)"); $stmt->execute([$_SESSION['user_id']]); }
    else { $stmt=getDB()->prepare("SELECT COUNT(*) FROM notifications WHERE is_read=0 AND (user_id=? OR role_scope='all')"); $stmt->execute([$_SESSION['user_id']]); }
    return (int)$stmt->fetchColumn();
}
function getNotifications($limit = 20, $scope = null) {
    if (!isLoggedIn()) return [];
    $limit=max(1,min(100,(int)$limit));
    if ($scope === 'admin' && isAdmin()) $stmt=getDB()->prepare("SELECT * FROM notifications WHERE role_scope IN ('admin','all') OR user_id=? ORDER BY is_read ASC, created_at DESC LIMIT ?");
    else $stmt=getDB()->prepare("SELECT * FROM notifications WHERE user_id=? OR role_scope='all' ORDER BY is_read ASC, created_at DESC LIMIT ?");
    $stmt->bindValue(1,(int)$_SESSION['user_id'],PDO::PARAM_INT); $stmt->bindValue(2,$limit,PDO::PARAM_INT); $stmt->execute(); return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function markNotificationRead($id) { if(!isLoggedIn()) return false; $stmt=getDB()->prepare("UPDATE notifications SET is_read=1, read_at=NOW() WHERE id=? AND (user_id=? OR role_scope IN ('all','admin'))"); return $stmt->execute([(int)$id,(int)$_SESSION['user_id']]); }
function wishlistOwnerClause(&$params) { if(isLoggedIn()){ $params[]=(int)$_SESSION['user_id']; return 'user_id=?'; } $params[]=session_id(); return 'session_id=?'; }
function isWishlisted($productId) { $params=[]; $owner=wishlistOwnerClause($params); $params[]=(int)$productId; $stmt=getDB()->prepare("SELECT id FROM wishlist WHERE $owner AND product_id=? LIMIT 1"); $stmt->execute($params); return (bool)$stmt->fetchColumn(); }
function toggleWishlist($productId) { $db=getDB(); $params=[]; $owner=wishlistOwnerClause($params); $params[]=(int)$productId; $stmt=$db->prepare("SELECT id FROM wishlist WHERE $owner AND product_id=? LIMIT 1"); $stmt->execute($params); $id=$stmt->fetchColumn(); if($id){$db->prepare("DELETE FROM wishlist WHERE id=?")->execute([$id]); return false;} if(isLoggedIn()) $db->prepare("INSERT IGNORE INTO wishlist (user_id,product_id) VALUES (?,?)")->execute([$_SESSION['user_id'],(int)$productId]); else $db->prepare("INSERT INTO wishlist (session_id,product_id) VALUES (?,?)")->execute([session_id(),(int)$productId]); return true; }
function getWishlistProducts() { $params=[]; $owner=wishlistOwnerClause($params); $stmt=getDB()->prepare("SELECT p.*, c.name AS category_name, w.created_at AS saved_at FROM wishlist w JOIN products p ON p.id=w.product_id LEFT JOIN categories c ON c.id=p.category_id WHERE $owner AND p.status='active' ORDER BY w.created_at DESC"); $stmt->execute($params); return $stmt->fetchAll(PDO::FETCH_ASSOC); }
function logDownloadEvent($userId,$orderId,$orderItemId,$productId,$filePath,$status='success') { try { $stmt=getDB()->prepare("INSERT INTO downloads_log (user_id,order_id,order_item_id,product_id,file_path,status,ip_address,user_agent) VALUES (?,?,?,?,?,?,?,?)"); $stmt->execute([$userId,$orderId,$orderItemId,$productId,$filePath,$status,clientIp(),substr($_SERVER['HTTP_USER_AGENT'] ?? '',0,250)]); } catch(Throwable $e){} }
function trackProductView($productId) { try { $db=getDB(); $db->prepare("INSERT INTO product_views (product_id,user_id,session_id,ip_address) VALUES (?,?,?,?)")->execute([(int)$productId,$_SESSION['user_id'] ?? null,session_id(),clientIp()]); $db->prepare("UPDATE products SET views_count=views_count+1 WHERE id=?")->execute([(int)$productId]); } catch(Throwable $e){} }
function logSearch($query,$count) { $query=trim($query); if($query==='') return; try { getDB()->prepare("INSERT INTO search_logs (user_id,session_id,query,results_count) VALUES (?,?,?,?)")->execute([$_SESSION['user_id'] ?? null,session_id(),substr($query,0,255),(int)$count]); } catch(Throwable $e){} }
function cacheRemember($key,$ttl,callable $callback) { $dir=__DIR__.'/../cache'; if(!is_dir($dir)) @mkdir($dir,0775,true); $file=$dir.'/'.preg_replace('/[^a-zA-Z0-9_-]/','_',$key).'.cache'; if(file_exists($file) && time()-filemtime($file)<$ttl){$data=@unserialize(file_get_contents($file)); if($data!==false)return $data;} $data=$callback(); @file_put_contents($file,serialize($data)); return $data; }
?>
