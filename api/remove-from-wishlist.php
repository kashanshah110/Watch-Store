<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$wishlist_id = (int)($data['wishlist_id'] ?? 0);

if ($wishlist_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id = get_user_id();

// Verify wishlist item belongs to user
$verify_query = "SELECT id FROM wishlist WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($verify_query);
$stmt->bind_param("ii", $wishlist_id, $user_id);
$stmt->execute();
$wishlist_item = $stmt->get_result()->fetch_assoc();

if (!$wishlist_item) {
    echo json_encode(['success' => false, 'message' => 'Wishlist item not found']);
    exit;
}

$delete_query = "DELETE FROM wishlist WHERE id = ?";
$stmt = $conn->prepare($delete_query);
$stmt->bind_param("i", $wishlist_id);
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'Item removed from wishlist']);
?>
