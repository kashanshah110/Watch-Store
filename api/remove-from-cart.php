<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$cart_id = (int)($data['cart_id'] ?? 0);

if ($cart_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id = get_user_id();

// Verify cart item belongs to user
$verify_query = "SELECT id FROM cart WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($verify_query);
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();
$cart_item = $stmt->get_result()->fetch_assoc();

if (!$cart_item) {
    echo json_encode(['success' => false, 'message' => 'Cart item not found']);
    exit;
}

$delete_query = "DELETE FROM cart WHERE id = ?";
$stmt = $conn->prepare($delete_query);
$stmt->bind_param("i", $cart_id);
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'Item removed from cart']);
?>
