<?php
require_once 'includes/auth.php';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$back = $_GET['back'] ?? ($_SERVER['HTTP_REFERER'] ?? 'product-list.php');
if ($id) {
    $saved = toggleWishlist($id);
    if (isLoggedIn()) createNotification($saved ? 'Added to wishlist' : 'Removed from wishlist', 'Your wishlist was updated.', 'wishlist', $_SESSION['user_id'], 'user', 'wishlist.php');
}
header('Location: ' . $back);
exit;
?>
