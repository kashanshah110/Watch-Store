<?php
$page_title = 'Checkout';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = get_user_id();

// Verify user is logged in
if (!$user_id) {
    redirect('login.php?redirect=checkout.php');
}

// Get cart items for THIS user only
$cart_query = "SELECT c.*, p.name, p.price, p.discount_price, p.stock,
              (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
              FROM cart c
              JOIN products p ON c.product_id = p.id
              WHERE c.user_id = ?";
$stmt = $conn->prepare($cart_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (empty($cart_items)) {
    redirect('cart.php');
}

// Get user information
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Verify user exists
if (!$user) {
    session_destroy();
    redirect('login.php?redirect=checkout.php');
}

// Calculate totals
$subtotal = 0;
$total_items = 0;
foreach ($cart_items as $item) {
    $price = $item['discount_price'] ?: $item['price'];
    $subtotal += $price * $item['quantity'];
    $total_items += $item['quantity'];
}

$shipping = $subtotal >= 5000 ? 0 : SHIPPING_COST;
$tax = $subtotal * (TAX_RATE / 100);
$total = $subtotal + $shipping + $tax;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_name = sanitize($_POST['shipping_name']);
    $shipping_email = sanitize($_POST['shipping_email']);
    $shipping_phone = sanitize($_POST['shipping_phone']);
    $shipping_address = sanitize($_POST['shipping_address']);
    $shipping_city = sanitize($_POST['shipping_city']);
    $shipping_postal_code = sanitize($_POST['shipping_postal_code']);
    $shipping_country = sanitize($_POST['shipping_country']);
    $payment_method = sanitize($_POST['payment_method']);
    $notes = sanitize($_POST['notes'] ?? '');
    
    // Debug: Log user_id
    error_log("Checkout - User ID: " . $user_id . ", Session ID: " . session_id());
    
    if (empty($shipping_name) || empty($shipping_email) || empty($shipping_phone) || 
        empty($shipping_address) || empty($shipping_city) || empty($shipping_postal_code) || 
        empty($shipping_country) || empty($payment_method)) {
        $error = 'Please fill in all required fields';
    } else {
        // Generate order number
        $order_number = generate_order_number();
        
        // Insert order with explicit user_id
        $order_query = "INSERT INTO orders (user_id, order_number, total_amount, shipping_amount, tax_amount, 
                        payment_method, shipping_name, shipping_email, shipping_phone, shipping_address, 
                        shipping_city, shipping_postal_code, shipping_country, notes, status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt = $conn->prepare($order_query);
        $stmt->bind_param("isdddsssssssss", $user_id, $order_number, $total, $shipping, $tax, 
                          $payment_method, $shipping_name, $shipping_email, $shipping_phone, 
                          $shipping_address, $shipping_city, $shipping_postal_code, $shipping_country, $notes);
        
        if ($stmt->execute()) {
            $order_id = $conn->insert_id;
            error_log("Order created - ID: " . $order_id . ", User ID: " . $user_id);
            
            // Insert order items
            foreach ($cart_items as $item) {
                $price = $item['discount_price'] ?: $item['price'];
                $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price, discount_price) 
                              VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($item_query);
                $stmt->bind_param("iiidd", $order_id, $item['product_id'], $item['quantity'], $price, $item['discount_price']);
                $stmt->execute();
                
                // Update product stock
                $stock_update = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stmt = $conn->prepare($stock_update);
                $stmt->bind_param("ii", $item['quantity'], $item['product_id']);
                $stmt->execute();
            }
            
            // Clear cart
            $clear_cart = "DELETE FROM cart WHERE user_id = ?";
            $stmt = $conn->prepare($clear_cart);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            
            // Insert payment record
            $payment_query = "INSERT INTO payments (order_id, amount, payment_method, status) 
                             VALUES (?, ?, ?, 'pending')";
            $stmt = $conn->prepare($payment_query);
            $stmt->bind_param("ids", $order_id, $total, $payment_method);
            $stmt->execute();
            
            redirect('order-success.php?order_id=' . $order_id);
        } else {
            $error = 'Failed to place order. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title">Checkout</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <a href="cart.php">Cart</a>
                <span>/</span>
                <span>Checkout</span>
            </div>
        </div>
    </div>
</section>

<!-- Checkout Section -->
<section class="section">
    <div class="container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="checkout-layout">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <h2>Shipping Information</h2>
                
                <form action="checkout.php" method="POST" class="checkout-details auth-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="shipping_name">Full Name <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="shipping_name" name="shipping_name" 
                                       value="<?php echo $user['name'] ?? ''; ?>" placeholder="Enter your full name" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="shipping_email">Email <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="shipping_email" name="shipping_email" 
                                       value="<?php echo $user['email'] ?? ''; ?>" placeholder="Enter your email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="shipping_phone">Phone <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="shipping_phone" name="shipping_phone" 
                                       value="<?php echo $user['phone'] ?? ''; ?>" placeholder="Enter your phone number" required>
                            </div>
                        </div>
                        <input type="hidden" name="shipping_country" value="Pakistan">
                    </div>
                    
                    <div class="form-group">
                        <label for="shipping_address">Address <span>*</span></label>
                        <div class="input-wrapper">
                            <i class="fas fa-map-marker-alt"></i>
                            <input type="text" id="shipping_address" name="shipping_address" 
                                   value="<?php echo $user['address'] ?? ''; ?>" placeholder="Enter your address" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="shipping_city">City <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-city"></i>
                                <input type="text" id="shipping_city" name="shipping_city" 
                                       value="<?php echo $user['city'] ?? 'Islamabad'; ?>" placeholder="Enter your city" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="shipping_postal_code">Postal Code <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-mail-bulk"></i>
                                <input type="text" id="shipping_postal_code" name="shipping_postal_code" 
                                       value="<?php echo $user['postal_code'] ?? ''; ?>" placeholder="Enter postal code" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Order Notes (Optional)</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Any special instructions for your order"></textarea>
                    </div>
                    
                    <h2>Payment Method</h2>
                    
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" checked onchange="toggleCardFields(this)">
                            <div class="payment-card">
                                <i class="fas fa-money-bill-wave"></i>
                                <div>
                                    <span>Cash on Delivery</span>
                                    <small>Pay when you receive your order</small>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="credit_card" onchange="toggleCardFields(this)">
                            <div class="payment-card">
                                <i class="fas fa-credit-card"></i>
                                <div>
                                    <span>Credit Card</span>
                                    <small>Visa, MasterCard, Amex</small>
                                </div>
                            </div>
                        </label>
                        
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="debit_card" onchange="toggleCardFields(this)">
                            <div class="payment-card">
                                <i class="fas fa-credit-card"></i>
                                <div>
                                    <span>Debit Card</span>
                                    <small>Visa, MasterCard</small>
                                </div>
                            </div>
                        </label>
                    </div>
                    
                    <div id="card-fields" style="display: none; margin-top: 20px;">
                        <h3>Card Details</h3>
                        <div class="form-group">
                            <label for="card_number">Card Number <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-credit-card"></i>
                                <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="card_name">Cardholder Name <span>*</span></label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="card_name" name="card_name" placeholder="Name on card">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="card_expiry">Expiry Date <span>*</span></label>
                                <div class="input-wrapper">
                                    <i class="fas fa-calendar"></i>
                                    <input type="text" id="card_expiry" name="card_expiry" placeholder="MM/YY" maxlength="5">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="card_cvv">CVV <span>*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="card_cvv" name="card_cvv" placeholder="123" maxlength="4">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Place Order</button>
                </form>
            </div>
            
            <!-- Order Summary -->
            <div class="checkout-summary">
                <h2>Order Summary</h2>
                
                <div class="order-items">
                    <?php foreach ($cart_items as $item): ?>
                    <div class="order-item">
                        <?php if ($item['image']): ?>
                            <img src="uploads/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        <?php else: ?>
                            <img src="images/watches/placeholder.jpg" alt="<?php echo $item['name']; ?>">
                        <?php endif; ?>
                        <div class="order-item-info">
                            <h4><?php echo $item['name']; ?></h4>
                            <p>Qty: <?php echo $item['quantity']; ?></p>
                        </div>
                        <div class="order-item-price">
                            <?php echo format_price(($item['discount_price'] ?: $item['price']) * $item['quantity']); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Subtotal (<?php echo $total_items; ?> items)</span>
                        <span><?php echo format_price($subtotal); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span><?php echo $shipping > 0 ? format_price($shipping) : 'Free'; ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Tax (<?php echo TAX_RATE; ?>%)</span>
                        <span><?php echo format_price($tax); ?></span>
                    </div>
                    
                    <?php if ($shipping > 0): ?>
                    <div class="summary-info">
                        <i class="fas fa-info-circle"></i>
                        <span>Free shipping on orders over PKR 5000</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span><?php echo format_price($total); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleCardFields(radio) {
    const cardFields = document.getElementById('card-fields');
    if (radio.value === 'credit_card' || radio.value === 'debit_card') {
        cardFields.style.display = 'block';
    } else {
        cardFields.style.display = 'none';
    }
}

// Format card number with spaces
document.getElementById('card_number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
    let formatted = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formatted;
});

// Format expiry date
document.getElementById('card_expiry').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2);
    }
    e.target.value = value;
});
</script>

<?php include 'includes/footer.php'; ?>
