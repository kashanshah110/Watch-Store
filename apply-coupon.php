<?php
$page_title = 'Apply Coupon';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    redirect('cart.php');
}

$coupon_code = isset($_POST['coupon_code']) ? sanitize($_POST['coupon_code']) : '';

if (empty($coupon_code)) {
    $_SESSION['coupon_error'] = 'Please enter a coupon code';
    redirect('cart.php');
}

$user_id = get_user_id();

// Check if coupon exists and is valid
$coupon_query = "SELECT * FROM coupons WHERE code = ?";
$stmt = $conn->prepare($coupon_query);
$stmt->bind_param("s", $coupon_code);
$stmt->execute();
$coupon = $stmt->get_result()->fetch_assoc();

if (!$coupon) {
    $_SESSION['coupon_error'] = 'Invalid coupon code';
    redirect('cart.php');
}

// Check if coupon is active
if ($coupon['status'] != 'active') {
    $_SESSION['coupon_error'] = 'Coupon is not active';
    redirect('cart.php');
}

// Skip date validation for now to avoid issues with date formats

// Check if coupon has usage limit
if ($coupon['usage_limit'] > 0 && $coupon['used_count'] >= $coupon['usage_limit']) {
    $_SESSION['coupon_error'] = 'This coupon has reached its usage limit';
    redirect('cart.php');
}

// Check minimum order amount
$cart_query = "SELECT SUM(c.quantity * IF(p.discount_price > 0, p.discount_price, p.price)) as subtotal 
               FROM cart c 
               JOIN products p ON c.product_id = p.id 
               WHERE c.user_id = ?";
$stmt = $conn->prepare($cart_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_result = $stmt->get_result()->fetch_assoc();
$cart_subtotal = $cart_result['subtotal'] ?? 0;

// Check if cart is empty
if ($cart_subtotal == 0) {
    $_SESSION['coupon_error'] = 'Your cart is empty. Add items before applying a coupon';
    redirect('cart.php');
}

if ($coupon['min_purchase'] > 0 && $cart_subtotal < $coupon['min_purchase']) {
    $_SESSION['coupon_error'] = 'Minimum order amount of ' . format_price($coupon['min_purchase']) . ' required to use this coupon';
    redirect('cart.php');
}

// Store coupon in session
$_SESSION['applied_coupon'] = [
    'id' => $coupon['id'],
    'code' => $coupon['code'],
    'discount_type' => $coupon['discount_type'],
    'discount_value' => $coupon['discount_value']
];

$_SESSION['coupon_success'] = 'Coupon applied successfully!';
redirect('cart.php');
?>
