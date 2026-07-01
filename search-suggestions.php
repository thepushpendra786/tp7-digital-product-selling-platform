<?php
require_once 'includes/auth.php';
header('Content-Type: application/json');
$q = trim($_GET['q'] ?? '');
if ($q === '') { echo json_encode(['items'=>[]]); exit; }
$db = getDB();
$stmt = $db->prepare("SELECT p.id, p.title, p.price, p.rating, c.name AS category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.status='active' AND (p.title LIKE ? OR p.description LIKE ? OR p.tags LIKE ?) ORDER BY p.views_count DESC, p.rating DESC LIMIT 8");
$like = '%' . $q . '%';
$stmt->execute([$like,$like,$like]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
logSearch($q, count($items));
echo json_encode(['items'=>$items]);
?>
