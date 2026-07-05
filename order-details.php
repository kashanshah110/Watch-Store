<?php
$page_title = 'Order Details';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = get_user_id();
$order_id = (int)$_GET['order_id'] ?? 0;

// Get order details
$order_query = "SELECT o.*, 
                (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items
                FROM orders o 
                WHERE o.id = ? AND o.user_id = ?";
$stmt = $conn->prepare($order_query);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    redirect('user-dashboard.php');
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
            <h1 class="page-title">Order Details</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <a href="user-dashboard.php">Dashboard</a>
                <span>/</span>
                <span>Order #<?php echo $order['order_number']; ?></span>
            </div>
        </div>
    </div>
</section>

<!-- Order Details Section -->
<section class="section">
    <div class="container">
        <div class="order-details-container">
            <!-- Order Info -->
            <div class="order-info-card">
                <h2>Order Information</h2>
                <div class="info-grid">
                    <div class="info-item">
                        <label>Order Number</label>
                        <span><?php echo $order['order_number']; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Order Date</label>
                        <span><?php echo date('F d, Y - g:i A', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Status</label>
                        <span class="status <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                    </div>
                    <div class="info-item">
                        <label>Payment Method</label>
                        <span><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="order-info-card">
                <h2>Shipping Information</h2>
                <div class="shipping-details">
                    <h4><?php echo $order['shipping_name']; ?></h4>
                    <p><?php echo $order['shipping_address']; ?></p>
                    <p><?php echo $order['shipping_city']; ?>, <?php echo $order['shipping_postal_code']; ?></p>
                    <p><?php echo $order['shipping_country']; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo $order['shipping_phone']; ?></p>
                    <p><i class="fas fa-envelope"></i> <?php echo $order['shipping_email']; ?></p>
                </div>
            </div>

            <!-- Order Items -->
            <div class="order-items-card">
                <h2>Order Items (<?php echo count($order_items); ?>)</h2>
                <div class="order-items-list">
                    <?php foreach ($order_items as $item): ?>
                    <div class="order-item-row">
                        <?php if ($item['image']): ?>
                            <img src="uploads/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        <?php else: ?>
                            <img src="images/watches/placeholder.jpg" alt="<?php echo $item['name']; ?>">
                        <?php endif; ?>
                        <div class="item-details">
                            <h4><a href="product.php?id=<?php echo $item['product_id']; ?>"><?php echo $item['name']; ?></a></h4>
                            <p>Quantity: <?php echo $item['quantity']; ?></p>
                        </div>
                        <div class="item-price">
                            <?php echo format_price($item['price'] * $item['quantity']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="order-summary-card">
                <h2>Order Summary</h2>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span><?php echo format_price($order['total_amount'] - $order['shipping_amount'] - $order['tax_amount']); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?php echo $order['shipping_amount'] > 0 ? format_price($order['shipping_amount']) : 'Free'; ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax</span>
                    <span><?php echo format_price($order['tax_amount']); ?></span>
                </div>
                <?php if ($order['discount_amount'] > 0): ?>
                <div class="summary-row discount">
                    <span>Discount</span>
                    <span>-<?php echo format_price($order['discount_amount']); ?></span>
                </div>
                <?php endif; ?>
                <div class="summary-row total">
                    <span>Total</span>
                    <span><?php echo format_price($order['total_amount']); ?></span>
                </div>
            </div>

            <?php if ($order['notes']): ?>
            <div class="order-info-card">
                <h2>Order Notes</h2>
                <p><?php echo $order['notes']; ?></p>
            </div>
            <?php endif; ?>

            <a href="user-dashboard.php" class="btn btn-primary">Back to Dashboard</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
