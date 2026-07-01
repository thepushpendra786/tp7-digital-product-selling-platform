<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/error-page.php';
renderErrorPage(500, 'Something went wrong', 'The server could not complete this request right now.', 'Please retry once. If it continues, contact TP7 Digital support.');
?>
