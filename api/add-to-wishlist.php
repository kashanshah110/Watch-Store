<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to wishlist']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = (int)($data['product_id'] ?? 0);

if ($product_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

$user_id = get_user_id();

// Check if product exists
$product_query = "SELECT id FROM products WHERE id = ?";
$stmt = $conn->prepare($product_query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

// Check if already in wishlist
$wishlist_check = "SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?";
$stmt = $conn->prepare($wishlist_check);
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if ($existing) {
    echo json_encode(['success' => false, 'message' => 'Product already in wishlist']);
    exit;
}

// Add to wishlist
$insert_query = "INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)";
$stmt = $conn->prepare($insert_query);
$stmt->bind_param("ii", $user_id, $product_id);
$stmt->execute();

echo json_encode(['success' => true, 'message' => 'Product added to wishlist']);
?>
