<?php
$page_title = 'Manage Orders';
require_once '../includes/config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Handle order status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = sanitize($_POST['status']);
    
    if (in_array($new_status, ['pending', 'confirmed', 'packed', 'shipped', 'delivered', 'cancelled'])) {
        $query = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $new_status, $order_id);
        $stmt->execute();
    }
    
    redirect('orders.php');
}

// Get all orders with customer info and items
$orders = $conn->query("SELECT o.*, u.name as customer_name, u.email as customer_email 
                      FROM orders o 
                      LEFT JOIN users u ON o.user_id = u.id 
                      ORDER BY o.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Debug: Check if orders exist
if (empty($orders)) {
    echo "<script>alert('No orders found in database. Please create some test orders first.');</script>";
}

// Get order items for each order
$order_items = [];
foreach ($orders as $order) {
    $items_query = "SELECT oi.*, p.name as product_name, 
                    (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?";
    $stmt = $conn->prepare($items_query);
    $stmt->bind_param("i", $order['id']);
    $stmt->execute();
    $order_items[$order['id']] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Luxury Watch Store</title>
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
            --gray: #BDBDBD;
            --success: #4CAF50;
            --danger: #F44336;
            --warning: #FF9800;
            --info: #2196F3;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            color: var(--white);
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background-color: var(--bg-card);
            padding: 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-logo {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 20px;
            color: var(--white);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-logo i {
            color: var(--gold);
        }
        
        .nav-links {
            list-style: none;
        }
        
        .nav-links li {
            margin-bottom: 5px;
        }
        
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--gray);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            background-color: rgba(212, 175, 55, 0.1);
            color: var(--gold);
        }
        
        .nav-links a i {
            width: 20px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 30px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .header h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 28px;
        }
        
        .card {
            background-color: var(--bg-card);
            padding: 25px;
            border-radius: 10px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid rgba(212, 175, 55, 0.1);
        }
        
        .table th {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            color: var(--gray);
            text-transform: uppercase;
        }
        
        .table td {
            font-size: 14px;
        }
        
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .status.pending {
            background-color: rgba(255, 152, 0, 0.1);
            color: var(--warning);
        }
        
        .status.confirmed {
            background-color: rgba(33, 150, 243, 0.1);
            color: var(--info);
        }
        
        .status.packed {
            background-color: rgba(156, 39, 176, 0.1);
            color: #9C27B0;
        }
        
        .status.shipped {
            background-color: rgba(0, 188, 212, 0.1);
            color: #00BCD4;
        }
        
        .status.delivered {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }
        
        .status.cancelled {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger);
        }
        
        .status-select {
            padding: 5px 10px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            background-color: var(--bg-dark);
            color: var(--white);
            border-radius: 5px;
            font-size: 12px;
            cursor: pointer;
        }
        
        .status-select:focus {
            outline: none;
            border-color: var(--gold);
        }
        
        .view-details {
            color: var(--gold);
            text-decoration: none;
            font-weight: 500;
        }
        
        .view-details:hover {
            text-decoration: underline;
        }
        
        .order-details-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .order-details-modal.active {
            display: flex;
        }
        
        .modal-content {
            background-color: var(--bg-card);
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .modal-header h2 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 20px;
        }
        
        .close-modal {
            background: none;
            border: none;
            color: var(--gray);
            font-size: 24px;
            cursor: pointer;
        }
        
        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .info-item {
            background-color: var(--bg-dark);
            padding: 15px;
            border-radius: 8px;
        }
        
        .info-item label {
            display: block;
            color: var(--gray);
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .info-item span {
            font-weight: 500;
            color: var(--white);
        }
        
        .order-items {
            margin-top: 25px;
        }
        
        .order-items h3 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background-color: var(--bg-dark);
            border-radius: 8px;
            margin-bottom: 10px;
        }
        
        .order-item-info h4 {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .order-item-info p {
            color: var(--gray);
            font-size: 12px;
        }
        
        .order-item-total {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 16px;
            color: var(--gold);
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-logo">
            <i class="fas fa-clock"></i> Luxury Watch
        </div>
        <ul class="nav-links">
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
            <li><a href="reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
            <li><a href="coupons.php"><i class="fas fa-tags"></i> Coupons</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Manage Orders</h1>
        </div>
        
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?php echo $order['order_number']; ?></td>
                        <td>
                            <div>
                                <strong><?php echo $order['shipping_name']; ?></strong><br>
                                <small style="color: var(--gray);"><?php echo $order['shipping_email']; ?></small><br>
                                <small style="color: var(--gray);"><?php echo $order['shipping_phone']; ?></small>
                            </div>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td>PKR <?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <form action="orders.php" method="POST" style="display: inline;">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="packed" <?php echo $order['status'] == 'packed' ? 'selected' : ''; ?>>Packed</option>
                                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="order-view.php?order_id=<?php echo $order['id']; ?>" class="view-details">View Details</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Order Details Modal -->
    <div class="order-details-modal" id="orderModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Order Details</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div id="orderDetailsContent">
                <!-- Order details will be loaded here -->
            </div>
        </div>
    </div>
    
    <script>
        // Wait for DOM to be ready
        document.addEventListener('DOMContentLoaded', function() {
            // Pre-load order items data
            const orderItemsData = <?php echo json_encode($order_items); ?>;
            const ordersData = <?php echo json_encode($orders); ?>;
            
            console.log('Orders data loaded:', ordersData.length, 'orders');
            console.log('Order items loaded:', Object.keys(orderItemsData).length, 'orders with items');
            
            window.viewOrderDetails = function(orderId) {
                console.log('viewOrderDetails called with orderId:', orderId);
                
                const content = document.getElementById('orderDetailsContent');
                const modal = document.getElementById('orderModal');
                
                if (!content || !modal) {
                    console.error('Modal elements not found');
                    alert('Modal elements not found');
                    return;
                }
                
                // Convert orderId to number for proper comparison
                const orderIdNum = parseInt(orderId);
                
                console.log('Looking for order ID:', orderIdNum);
                console.log('Available order IDs:', ordersData.map(o => ({id: parseInt(o.id), order_number: o.order_number})));
                
                const order = ordersData.find(o => parseInt(o.id) === orderIdNum);
                const items = orderItemsData[orderIdNum] || [];
                
                if (!order) {
                    console.error('Order not found for ID:', orderIdNum);
                    content.innerHTML = '<p style="text-align: center; color: var(--red);">Order not found. Order ID: ' + orderIdNum + '<br><small>Available IDs: ' + ordersData.map(o => o.id).join(', ') + '</small></p>';
                    modal.classList.add('active');
                    return;
                }
                
                console.log('Order found:', order.order_number);
                console.log('Items found:', items.length);
                
                let itemsHtml = '';
                items.forEach(item => {
                    const imageUrl = item.image ? `../uploads/products/${item.image}` : '../images/watches/placeholder.jpg';
                    itemsHtml += `
                        <div class="order-item" style="display: flex; gap: 15px; align-items: center; padding: 10px; border-bottom: 1px solid rgba(212, 175, 55, 0.1);">
                            <img src="${imageUrl}" alt="${item.product_name}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                            <div class="order-item-info" style="flex: 1;">
                                <h4 style="margin: 0 0 5px 0; font-size: 14px;">${item.product_name}</h4>
                                <p style="margin: 0; color: var(--gray); font-size: 12px;">Quantity: ${item.quantity}</p>
                            </div>
                            <div class="order-item-total" style="font-weight: 600;">$${(item.price * item.quantity).toFixed(2)}</div>
                        </div>
                    `;
                });
                
                content.innerHTML = `
                    <div class="order-info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 25px;">
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Order Number</label>
                            <span style="font-weight: 500;">${order.order_number}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Order Date</label>
                            <span style="font-weight: 500;">${new Date(order.created_at).toLocaleDateString()}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Customer Name</label>
                            <span style="font-weight: 500;">${order.shipping_name}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Email</label>
                            <span style="font-weight: 500;">${order.shipping_email}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Phone</label>
                            <span style="font-weight: 500;">${order.shipping_phone}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Payment Method</label>
                            <span style="font-weight: 500;">${order.payment_method.replace('_', ' ')}</span>
                        </div>
                        <div class="info-item" style="grid-column: span 2;">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Shipping Address</label>
                            <span style="font-weight: 500;">${order.shipping_address}, ${order.shipping_city}, ${order.shipping_postal_code}, ${order.shipping_country}</span>
                        </div>
                    </div>
                    
                    <div class="order-items" style="margin-bottom: 25px;">
                        <h3 style="font-size: 16px; margin-bottom: 15px;">Order Items</h3>
                        ${itemsHtml || '<p style="color: var(--gray);">No items found</p>'}
                    </div>
                    
                    <div class="order-info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Subtotal</label>
                            <span style="font-weight: 500;">$${(order.total_amount - order.shipping_amount - order.tax_amount).toFixed(2)}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Shipping</label>
                            <span style="font-weight: 500;">${order.shipping_amount > 0 ? '$' + order.shipping_amount.toFixed(2) : 'Free'}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Tax</label>
                            <span style="font-weight: 500;">$${order.tax_amount.toFixed(2)}</span>
                        </div>
                        <div class="info-item">
                            <label style="display: block; color: var(--gray); font-size: 12px; margin-bottom: 5px;">Total</label>
                            <span style="color: var(--gold); font-size: 18px; font-weight: 600;">$${order.total_amount.toFixed(2)}</span>
                        </div>
                    </div>
                `;
                
                modal.classList.add('active');
                console.log('Modal opened');
            };
            
            window.closeModal = function() {
                const modal = document.getElementById('orderModal');
                if (modal) {
                    modal.classList.remove('active');
                    console.log('Modal closed');
                }
            };
            
            // Close modal on outside click
            const modal = document.getElementById('orderModal');
            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeModal();
                    }
                });
            }
        });
    </script>
</body>
</html>
