<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$cart_id = (int)($data['cart_id'] ?? 0);
$quantity = (int)($data['quantity'] ?? 1);

if ($cart_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id = get_user_id();

// Verify cart item belongs to user
$verify_query = "SELECT c.quantity, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?";
$stmt = $conn->prepare($verify_query);
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();
$cart_item = $stmt->get_result()->fetch_assoc();

if (!$cart_item) {
    echo json_encode(['success' => false, 'message' => 'Cart item not found']);
    exit;
}

if ($quantity > $cart_item['stock']) {
    echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
    exit;
}

$update_query = "UPDATE cart SET quantity = ? WHERE id = ?";
$stmt = $conn->prepare($update_query);
$stmt->bind_param("ii", $quantity, $cart_id);
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'Quantity updated']);
?>
