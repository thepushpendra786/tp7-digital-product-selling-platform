<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/error-page.php';
renderErrorPage(404, 'Page not found', 'The page you are looking for is unavailable or has moved.', 'Use the product search or return home to continue.');
?>
