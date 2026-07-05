<?php
$page_title = 'Shopping Cart';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = get_user_id();

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.discount_price, p.stock,
              (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
              FROM cart c
              JOIN products p ON c.product_id = p.id
              WHERE c.user_id = ?";
$stmt = $conn->prepare($cart_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Calculate totals
$subtotal = 0;
$total_items = 0;
foreach ($cart_items as $item) {
    $price = $item['discount_price'] ?: $item['price'];
    $subtotal += $price * $item['quantity'];
    $total_items += $item['quantity'];
}

// Apply coupon discount if any
$discount = 0;
$applied_coupon = null;
if (isset($_SESSION['applied_coupon'])) {
    $applied_coupon = $_SESSION['applied_coupon'];
    if ($applied_coupon['discount_type'] == 'percentage') {
        $discount = $subtotal * ($applied_coupon['discount_value'] / 100);
    } else {
        $discount = $applied_coupon['discount_value'];
    }
    // Ensure discount doesn't exceed subtotal
    if ($discount > $subtotal) {
        $discount = $subtotal;
    }
}

$subtotal_after_discount = $subtotal - $discount;
$shipping = $subtotal_after_discount >= 5000 ? 0 : SHIPPING_COST;
$tax = $subtotal_after_discount * (TAX_RATE / 100);
$total = $subtotal_after_discount + $shipping + $tax;

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title">Shopping Cart</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Shopping Cart</span>
            </div>
        </div>
    </div>
</section>

<!-- Cart Section -->
<section class="section">
    <div class="container">
        <?php if (!empty($cart_items)): ?>
        <div class="cart-layout">
            <!-- Cart Items -->
            <div class="cart-items">
                <div class="cart-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td>
                                    <div class="cart-product">
                                        <?php if ($item['image']): ?>
                                            <img src="uploads/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                                        <?php else: ?>
                                            <img src="images/watches/placeholder.jpg" alt="<?php echo $item['name']; ?>">
                                        <?php endif; ?>
                                        <div class="cart-product-info">
                                            <h4><?php echo $item['name']; ?></h4>
                                            <p class="cart-stock">
                                                <?php if ($item['stock'] >= $item['quantity']): ?>
                                                    <span class="in-stock">In Stock</span>
                                                <?php else: ?>
                                                    <span class="out-of-stock">Only <?php echo $item['stock']; ?> available</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($item['discount_price'] && $item['discount_price'] > 0 && $item['discount_price'] < $item['price']): ?>
                                        <span class="cart-price"><?php echo format_price($item['discount_price']); ?></span>
                                        <span class="cart-old-price"><?php echo format_price($item['price']); ?></span>
                                    <?php else: ?>
                                        <span class="cart-price"><?php echo format_price($item['price']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="cart-quantity">
                                        <button onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">-</button>
                                        <input type="number" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" 
                                               onchange="updateCartQuantity(<?php echo $item['id']; ?>, this.value)">
                                        <button onclick="updateCartQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                    </div>
                                </td>
                                <td>
                                    <?php 
                                    $item_price = ($item['discount_price'] && $item['discount_price'] > 0 && $item['discount_price'] < $item['price']) ? $item['discount_price'] : $item['price'];
                                    ?>
                                    <span class="cart-total"><?php echo format_price($item_price * $item['quantity']); ?></span>
                                </td>
                                <td>
                                    <button class="cart-remove" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Coupon Code -->
                <div class="cart-coupon">
                    <h3>Coupon Code</h3>
                    <?php if (isset($_SESSION['coupon_error'])): ?>
                        <div class="alert alert-error" style="color: #f44336; margin-bottom: 10px;">
                            <?php echo $_SESSION['coupon_error']; unset($_SESSION['coupon_error']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['coupon_success'])): ?>
                        <div class="alert alert-success" style="color: #4CAF50; margin-bottom: 10px;">
                            <?php echo $_SESSION['coupon_success']; unset($_SESSION['coupon_success']); ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($applied_coupon): ?>
                        <div class="applied-coupon" style="background: rgba(76, 175, 80, 0.1); padding: 10px; border-radius: 5px; margin-bottom: 10px;">
                            <span style="color: #4CAF50;"><i class="fas fa-check"></i> Coupon Applied: <?php echo $applied_coupon['code']; ?></span>
                            <a href="remove-coupon.php" style="color: #f44336; margin-left: 10px; text-decoration: none;">Remove</a>
                        </div>
                    <?php endif; ?>
                    <?php if (!$applied_coupon): ?>
                    <form action="apply-coupon.php" method="POST" class="coupon-form">
                        <input type="text" name="coupon_code" placeholder="Enter coupon code" required>
                        <button type="submit" class="btn btn-primary">Apply Coupon</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <h3>Order Summary</h3>
                
                <div class="summary-row">
                    <span>Subtotal (<?php echo $total_items; ?> items)</span>
                    <span><?php echo format_price($subtotal); ?></span>
                </div>
                
                <?php if ($discount > 0): ?>
                <div class="summary-row" style="color: #4CAF50;">
                    <span>Discount (<?php echo $applied_coupon['code']; ?>)</span>
                    <span>-<?php echo format_price($discount); ?></span>
                </div>
                <?php endif; ?>
                
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?php echo $shipping > 0 ? format_price($shipping) : 'Free'; ?></span>
                </div>
                
                <div class="summary-row">
                    <span>Tax (5%)</span>
                    <span><?php echo format_price($tax); ?></span>
                </div>
                
                <?php if ($shipping > 0): ?>
                <div class="summary-info">
                    <i class="fas fa-info-circle"></i>
                    <span>Free shipping on orders over PKR 50,000</span>
                </div>
                <?php endif; ?>
                
                <div class="summary-total">
                    <span>Total</span>
                    <span><?php echo format_price($total); ?></span>
                </div>
                
                <a href="checkout.php" class="btn btn-primary btn-block">Proceed to Checkout</a>
                <a href="shop.php" class="btn btn-outline btn-block">Continue Shopping</a>
            </div>
        </div>
        <?php else: ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your cart is empty</h2>
            <p>Add some products to your cart to continue shopping.</p>
            <a href="shop.php" class="btn btn-primary">Start Shopping</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
