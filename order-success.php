<?php
$page_title = 'Order Success';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id <= 0) {
    redirect('index.php');
}

// Get order details
$order_query = "SELECT o.*, u.name as user_name 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("ii", $order_id, get_user_id());
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    redirect('index.php');
}

// Get order items
$items_query = "SELECT oi.*, p.name, 
               (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
               FROM order_items oi 
               JOIN products p ON oi.product_id = p.id 
               WHERE oi.order_id = ?";
$stmt = $conn->prepare($items_query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title">Order Confirmed</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Order Confirmed</span>
            </div>
        </div>
    </div>
</section>

<!-- Order Success Section -->
<section class="section">
    <div class="container">
        <div class="order-success">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Thank You for Your Order!</h2>
            <p>Your order has been successfully placed and is being processed.</p>
            
            <div class="order-details-box">
                <div class="order-info">
                    <div class="info-item">
                        <span>Order Number:</span>
                        <strong><?php echo $order['order_number']; ?></strong>
                    </div>
                    <div class="info-item">
                        <span>Date:</span>
                        <strong><?php echo date('F d, Y', strtotime($order['created_at'])); ?></strong>
                    </div>
                    <div class="info-item">
                        <span>Total Amount:</span>
                        <strong><?php echo format_price($order['total_amount']); ?></strong>
                    </div>
                    <div class="info-item">
                        <span>Payment Method:</span>
                        <strong><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></strong>
                    </div>
                    <div class="info-item">
                        <span>Status:</span>
                        <strong class="status-pending"><?php echo ucfirst($order['status']); ?></strong>
                    </div>
                </div>
                
                <div class="order-items-list">
                    <h3>Order Items</h3>
                    <?php foreach ($order_items as $item): ?>
                    <div class="order-item-mini">
                        <?php if ($item['image']): ?>
                            <img src="uploads/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        <?php else: ?>
                            <img src="images/watches/placeholder.jpg" alt="<?php echo $item['name']; ?>">
                        <?php endif; ?>
                        <div class="item-details">
                            <h4><?php echo $item['name']; ?></h4>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                            <p>Price: <?php echo format_price($item['price']); ?></p>
                        </div>
                        <div class="item-total">
                            <?php echo format_price($item['price'] * $item['quantity']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="shipping-info">
                    <h3>Shipping Address</h3>
                    <p><strong><?php echo $order['shipping_name']; ?></strong></p>
                    <p><?php echo $order['shipping_address']; ?></p>
                    <p><?php echo $order['shipping_city']; ?>, <?php echo $order['shipping_postal_code']; ?></p>
                    <p><?php echo $order['shipping_country']; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo $order['shipping_phone']; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo $order['shipping_email']; ?></p>
                </div>
            </div>
            
            <div class="order-actions">
                <a href="index.php" class="btn btn-primary">Continue Shopping</a>
                <a href="#" class="btn btn-outline">Print Order</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
