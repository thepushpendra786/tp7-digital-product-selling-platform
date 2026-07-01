<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/error-page.php';
renderErrorPage(403, 'Access denied', 'You do not have permission to open this page.', 'Sign in with the right account or return to the marketplace.');
?>
