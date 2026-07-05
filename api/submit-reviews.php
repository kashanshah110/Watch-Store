<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Please login to continue']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$reviews_json = isset($_POST['reviews']) ? $_POST['reviews'] : '';

if (!$order_id || !$reviews_json) {
    echo json_encode(['success' => false, 'message' => 'Missing required data']);
    exit;
}

$user_id = get_user_id();

// Verify order belongs to user and is delivered
$order_query = "SELECT * FROM orders WHERE id = ? AND user_id = ? AND status = 'delivered'";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found or not eligible for review']);
    exit;
}

$reviews = json_decode($reviews_json, true);

if (!is_array($reviews) || empty($reviews)) {
    echo json_encode(['success' => false, 'message' => 'Invalid reviews data']);
    exit;
}

// Validate and insert each review
$conn->begin_transaction();

try {
    foreach ($reviews as $review) {
        $product_id = (int)$review['product_id'];
        $rating = (int)$review['rating'];
        $comment = sanitize($review['comment'] ?? '');
        
        // Validate rating
        if ($rating < 1 || $rating > 5) {
            throw new Exception('Invalid rating value');
        }
        
        // Check if user already reviewed this product from this order
        $check_query = "SELECT r.id FROM reviews r 
                       JOIN order_items oi ON r.product_id = oi.product_id 
                       WHERE r.user_id = ? AND r.product_id = ? AND oi.order_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("iii", $user_id, $product_id, $order_id);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        
        if ($existing) {
            // Update existing review
            $update_query = "UPDATE reviews SET rating = ?, review = ?, status = 'pending' WHERE id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("isi", $rating, $comment, $existing['id']);
            $stmt->execute();
        } else {
            // Insert new review
            $insert_query = "INSERT INTO reviews (user_id, product_id, rating, review, status, created_at) 
                           VALUES (?, ?, ?, ?, 'pending', NOW())";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("iiss", $user_id, $product_id, $rating, $comment);
            $stmt->execute();
        }
    }
    
    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Reviews submitted successfully']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error submitting reviews: ' . $e->getMessage()]);
}
?>
