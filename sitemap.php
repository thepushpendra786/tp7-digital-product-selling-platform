<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
header('Content-Type: application/xml; charset=utf-8');
$db = getDB();
$urls = [
    [SITE_URL, date('Y-m-d'), '1.0'],
    [SITE_URL . 'product-list.php', date('Y-m-d'), '0.9'],
    [SITE_URL . 'faq.php', date('Y-m-d'), '0.6'],
    [SITE_URL . 'contact.php', date('Y-m-d'), '0.6']
];
try {
    $products = $db->query("SELECT id, updated_at, created_at FROM products WHERE status='active' ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($products as $product) {
        $lastmod = $product['updated_at'] ?? $product['created_at'] ?? date('Y-m-d');
        $urls[] = [SITE_URL . 'product-detail.php?id=' . (int)$product['id'], date('Y-m-d', strtotime($lastmod)), '0.8'];
    }
} catch (Throwable $e) {}
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
foreach ($urls as $url) {
    echo "  <url><loc>" . htmlspecialchars($url[0], ENT_QUOTES, 'UTF-8') . "</loc><lastmod>" . htmlspecialchars($url[1], ENT_QUOTES, 'UTF-8') . "</lastmod><priority>" . htmlspecialchars($url[2], ENT_QUOTES, 'UTF-8') . "</priority></url>\n";
}
echo "</urlset>";
?>
