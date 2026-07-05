<?php
require_once '../includes/config.php';

// Set JSON header
header('Content-Type: application/json');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['error' => 'Unauthorized - Please login as admin']);
    exit;
}

$order_id = (int)$_GET['order_id'] ?? 0;

if (!$order_id) {
    echo json_encode(['error' => 'Invalid order ID']);
    exit;
}

try {
    // Get order details
    $order_query = "SELECT o.*, u.name as customer_name, u.email as customer_email 
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  WHERE o.id = ?";
    $stmt = $conn->prepare($order_query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if (!$order) {
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    // Get order items
    $items_query = "SELECT oi.*, p.name as product_name, 
                    (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?";
    $stmt = $conn->prepare($items_query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Prepare response
    $response = [
        'order' => $order,
        'items' => $order_items
    ];

    echo json_encode($response);
} catch (Exception $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
