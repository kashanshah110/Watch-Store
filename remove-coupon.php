<?php
$page_title = 'Remove Coupon';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

// Remove coupon from session
unset($_SESSION['applied_coupon']);

$_SESSION['coupon_success'] = 'Coupon removed successfully';
redirect('cart.php');
?>
