<?php
$page_title = 'Order Details';
require_once '../includes/config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$order_id = (int)$_GET['order_id'] ?? 0;

if (!$order_id) {
    redirect('orders.php');
}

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
    redirect('orders.php');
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Luxury Watch Store</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --bg-dark: #0D0D0D;
            --bg-card: #1A1A1A;
            --gold: #D4AF37;
            --white: #FFFFFF;
            --gray: #888888;
            --success: #4CAF50;
            --danger: #F44336;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: var(--white);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            color: var(--gold);
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: rgba(212, 175, 55, 0.1);
            color: var(--gold);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            background-color: rgba(212, 175, 55, 0.2);
        }
        
        .card {
            background-color: var(--bg-card);
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 20px;
        }
        
        .card h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--gold);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-item label {
            color: var(--gray);
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .info-item span {
            font-weight: 500;
        }
        
        .order-items {
            margin-top: 20px;
        }
        
        .order-item {
            display: flex;
            gap: 15px;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        .order-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .order-item-info {
            flex: 1;
        }
        
        .order-item-info h4 {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .order-item-info p {
            color: var(--gray);
            font-size: 12px;
            margin: 0;
        }
        
        .order-item-total {
            font-weight: 600;
            font-size: 16px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        .summary-row.total {
            border-bottom: none;
            margin-top: 10px;
            padding-top: 15px;
            font-size: 18px;
            font-weight: 600;
        }
        
        .summary-row.total span:last-child {
            color: var(--gold);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Order Details</h1>
            <a href="orders.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
        
        <div class="card">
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
                    <span><?php echo ucfirst($order['status']); ?></span>
                </div>
                <div class="info-item">
                    <label>Payment Method</label>
                    <span><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Customer Information</h2>
            <div class="info-grid">
                <div class="info-item">
                    <label>Customer Name</label>
                    <span><?php echo $order['shipping_name']; ?></span>
                </div>
                <div class="info-item">
                    <label>Email</label>
                    <span><?php echo $order['shipping_email']; ?></span>
                </div>
                <div class="info-item">
                    <label>Phone</label>
                    <span><?php echo $order['shipping_phone']; ?></span>
                </div>
                <div class="info-item">
                    <label>Shipping Address</label>
                    <span><?php echo $order['shipping_address']; ?>, <?php echo $order['shipping_city']; ?>, <?php echo $order['shipping_postal_code']; ?>, <?php echo $order['shipping_country']; ?></span>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2>Order Items (<?php echo count($order_items); ?>)</h2>
            <div class="order-items">
                <?php foreach ($order_items as $item): ?>
                <div class="order-item">
                    <?php if ($item['image']): ?>
                        <img src="../uploads/products/<?php echo $item['image']; ?>" alt="<?php echo $item['product_name']; ?>">
                    <?php else: ?>
                        <img src="../images/watches/placeholder.jpg" alt="<?php echo $item['product_name']; ?>">
                    <?php endif; ?>
                    <div class="order-item-info">
                        <h4><?php echo $item['product_name']; ?></h4>
                        <p>Quantity: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div class="order-item-total">PKR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="card">
            <h2>Order Summary</h2>
            <div class="summary-row">
                <span>Subtotal</span>
                <span>PKR <?php echo number_format($order['total_amount'] - $order['shipping_amount'] - $order['tax_amount'], 2); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping</span>
                <span><?php echo $order['shipping_amount'] > 0 ? 'PKR ' . number_format($order['shipping_amount'], 2) : 'Free'; ?></span>
            </div>
            <div class="summary-row">
                <span>Tax</span>
                <span>PKR <?php echo number_format($order['tax_amount'], 2); ?></span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span>PKR <?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>
        
        <?php if ($order['notes']): ?>
        <div class="card">
            <h2>Order Notes</h2>
            <p><?php echo $order['notes']; ?></p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
