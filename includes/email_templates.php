<?php
require_once __DIR__ . '/functions.php';

function tp7EmailLayout($title, $bodyHtml, $ctaText = '', $ctaUrl = '') {
    $brand = e(getSetting('site_name') ?: 'TP7 Digital');
    $cta = $ctaText && $ctaUrl ? '<p style="margin:26px 0"><a href="' . e($ctaUrl) . '" style="background:#2457d6;color:#fff;text-decoration:none;padding:12px 20px;border-radius:8px;font-weight:700;display:inline-block">' . e($ctaText) . '</a></p>' : '';
    return '<!doctype html><html><body style="margin:0;background:#f4f7fb;font-family:Arial,sans-serif;color:#17202a"><table width="100%" cellpadding="0" cellspacing="0" role="presentation"><tr><td align="center" style="padding:32px 16px"><table width="620" style="max-width:100%;background:#fff;border:1px solid #dde6f2;border-radius:14px;overflow:hidden" cellpadding="0" cellspacing="0"><tr><td style="background:#17202a;color:#fff;padding:24px 28px"><h1 style="margin:0;font-size:22px">' . $brand . '</h1><p style="margin:8px 0 0;color:#cbd5e1">Premium digital products, delivered instantly.</p></td></tr><tr><td style="padding:28px"><h2 style="margin:0 0 12px;font-size:24px">' . e($title) . '</h2><div style="font-size:15px;line-height:1.7;color:#344054">' . $bodyHtml . '</div>' . $cta . '<p style="margin-top:28px;color:#667085;font-size:13px">This is an automated TP7 Digital notification.</p></td></tr></table></td></tr></table></body></html>';
}

function registrationEmailTemplate($name) {
    return tp7EmailLayout('Welcome to TP7 Digital', '<p>Hi ' . e($name) . ', your account is ready. You can explore products, save favorites, and access downloads from your dashboard.</p>', 'Explore Products', SITE_URL . 'product-list.php');
}

function orderConfirmationEmailTemplate($order, $items = []) {
    $rows = '';
    foreach ($items as $item) {
        $rows .= '<tr><td style="padding:8px 0;border-bottom:1px solid #edf2f7">' . e($item['product_name'] ?? $item['title'] ?? 'Product') . '</td><td style="padding:8px 0;border-bottom:1px solid #edf2f7;text-align:right">' . formatPrice($item['subtotal'] ?? $item['price'] ?? 0) . '</td></tr>';
    }
    $body = '<p>Your order <strong>' . e($order['order_number'] ?? '') . '</strong> is completed and downloads are available.</p><table width="100%">' . $rows . '</table><p><strong>Total:</strong> ' . formatPrice($order['total_amount'] ?? 0) . '</p>';
    return tp7EmailLayout('Order confirmed', $body, 'Open Downloads', SITE_URL . 'downloads.php');
}

function refundUpdateEmailTemplate($orderNumber, $status) {
    return tp7EmailLayout('Refund update', '<p>Your refund request for order <strong>' . e($orderNumber) . '</strong> is now <strong>' . e($status) . '</strong>.</p>', 'View Orders', SITE_URL . 'orders.php');
}

function passwordResetEmailTemplate($resetLink) {
    return tp7EmailLayout('Reset your password', '<p>Use the secure link below to reset your TP7 Digital password. The link expires automatically.</p>', 'Reset Password', $resetLink);
}

function couponEmailTemplate($code, $description = 'A new TP7 Digital coupon is available for your next purchase.') {
    return tp7EmailLayout('Coupon received', '<p>' . e($description) . '</p><p style="font-size:24px;font-weight:800;letter-spacing:2px">' . e($code) . '</p>', 'Shop Now', SITE_URL . 'product-list.php');
}

function offerEmailTemplate($title, $message, $url = '') {
    return tp7EmailLayout($title, '<p>' . e($message) . '</p>', 'View Offer', $url ?: SITE_URL . 'product-list.php');
}
?>
