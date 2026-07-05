<?php
$page_title = 'My Dashboard';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = get_user_id();

// Get user information
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($user_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get user's orders
$orders_query = "SELECT o.*, 
                 (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items,
                 (SELECT COUNT(*) FROM reviews r 
                  JOIN order_items oi ON r.product_id = oi.product_id 
                  WHERE oi.order_id = o.id AND r.user_id = ?) as reviews_count
                 FROM orders o 
                 WHERE o.user_id = ? 
                 ORDER BY o.created_at DESC LIMIT 5";
$stmt = $conn->prepare($orders_query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get wishlist count
$wishlist_query = "SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?";
$stmt = $conn->prepare($wishlist_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$wishlist_count = $stmt->get_result()->fetch_assoc()['count'];

// Handle profile update
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);
    $postal_code = sanitize($_POST['postal_code']);
    $country = 'Pakistan'; // Fixed to Pakistan
    
    $update_query = "UPDATE users SET name=?, phone=?, address=?, city=?, postal_code=?, country=? WHERE id=?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssssssi", $name, $phone, $address, $city, $postal_code, $country, $user_id);
    
    if ($stmt->execute()) {
        $success = 'Profile updated successfully!';
        // Refresh user data
        $user_query = "SELECT * FROM users WHERE id = ?";
        $stmt = $conn->prepare($user_query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
    } else {
        $error = 'Failed to update profile. Please try again.';
    }
}

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title">My Dashboard</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>My Dashboard</span>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Section -->
<section class="section">
    <div class="container">
        <div class="dashboard-layout">
            <!-- Sidebar -->
            <div class="dashboard-sidebar">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3><?php echo $user['name']; ?></h3>
                    <p><?php echo $user['email']; ?></p>
                </div>
                
                <ul class="dashboard-nav">
                    <li><a href="#profile" class="active"><i class="fas fa-user"></i> Profile</a></li>
                    <li><a href="#orders"><i class="fas fa-shopping-bag"></i> Orders</a></li>
                    <li><a href="wishlist.php"><i class="fas fa-heart"></i> Wishlist (<?php echo $wishlist_count; ?>)</a></li>
                    <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
                    <li><a href="#addresses"><i class="fas fa-map-marker-alt"></i> Addresses</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
            
            <!-- Main Content -->
            <div class="dashboard-content">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <!-- Profile Section -->
                <div class="dashboard-section" id="profile">
                    <h2>Profile Information</h2>
                    <form action="user-dashboard.php" method="POST" class="dashboard-form auth-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="name" name="name" value="<?php echo $user['name']; ?>" placeholder="Enter your full name" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" id="email" name="email" value="<?php echo $user['email']; ?>" readonly style="background-color: var(--bg-dark); opacity: 0.7; cursor: not-allowed;">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phone" name="phone" value="<?php echo $user['phone'] ?? ''; ?>" placeholder="Enter your phone number">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address</label>
                            <div class="input-wrapper">
                                <i class="fas fa-map-marker-alt"></i>
                                <input type="text" id="address" name="address" value="<?php echo $user['address'] ?? ''; ?>" placeholder="Enter your address">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-city"></i>
                                    <input type="text" id="city" name="city" value="<?php echo $user['city'] ?? ''; ?>" placeholder="Enter your city">
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="postal_code">Postal Code</label>
                                <div class="input-wrapper">
                                    <i class="fas fa-mail-bulk"></i>
                                    <input type="text" id="postal_code" name="postal_code" value="<?php echo $user['postal_code'] ?? ''; ?>" placeholder="Enter postal code">
                                </div>
                            </div>
                        </div>
                        
                        <input type="hidden" name="country" value="Pakistan">
                        
                        <button type="submit" class="btn">Update Profile</button>
                    </form>
                </div>
                
                <!-- Orders Section -->
                <div class="dashboard-section" id="orders">
                    <h2>Recent Orders</h2>
                    <?php if (!empty($orders)): ?>
                        <div class="orders-list">
                            <?php foreach ($orders as $order): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div class="order-number">
                                        <span>Order #<?php echo $order['order_number']; ?></span>
                                        <span class="order-date"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></span>
                                    </div>
                                    <span class="status <?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                                </div>
                                <div class="order-body">
                                    <div class="order-total">
                                        <span>Total:</span>
                                        <strong><?php echo format_price($order['total_amount']); ?></strong>
                                    </div>
                                    <div class="order-actions">
                                        <a href="order-details.php?order_id=<?php echo $order['id']; ?>" class="btn btn-outline btn-sm">View Details</a>
                                        <?php if ($order['status'] == 'delivered' && $order['reviews_count'] == 0): ?>
                                            <button class="btn btn-primary btn-sm" onclick="openReviewModal(<?php echo $order['id']; ?>)">
                                                <i class="fas fa-star"></i> Rate Products
                                            </button>
                                        <?php elseif ($order['reviews_count'] > 0): ?>
                                            <span class="reviewed-badge"><i class="fas fa-check"></i> Reviewed</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="#" class="btn btn-primary btn-block">View All Orders</a>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-shopping-bag"></i>
                            <h3>No orders yet</h3>
                            <p>You haven't placed any orders yet.</p>
                            <a href="shop.php" class="btn btn-primary">Start Shopping</a>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Addresses Section -->
                <div class="dashboard-section" id="addresses">
                    <h2>Shipping Address</h2>
                    <?php if ($user['address']): ?>
                        <div class="address-card">
                            <div class="address-info">
                                <h4><?php echo $user['name']; ?></h4>
                                <p><?php echo $user['address']; ?></p>
                                <p><?php echo $user['city']; ?>, <?php echo $user['postal_code']; ?></p>
                                <p><?php echo $user['country']; ?></p>
                                <p><i class="fas fa-phone"></i> <?php echo $user['phone'] ?? 'N/A'; ?></p>
                            </div>
                            <button class="btn btn-outline btn-sm">Edit</button>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-map-marker-alt"></i>
                            <h3>No address saved</h3>
                            <p>Add your shipping address for faster checkout.</p>
                            <button class="btn btn-primary">Add Address</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Review Modal -->
<div class="review-modal" id="reviewModal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Rate Products</h2>
            <button class="close-modal" onclick="closeReviewModal()">&times;</button>
        </div>
        <div class="modal-body" id="reviewModalBody">
            <!-- Products will be loaded here -->
        </div>
    </div>
</div>

<style>
    .order-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    
    .reviewed-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        background-color: rgba(76, 175, 80, 0.1);
        color: #4CAF50;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .review-modal {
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
    
    .review-modal.active {
        display: flex;
    }
    
    .review-modal .modal-content {
        background-color: var(--bg-card);
        border-radius: 10px;
        max-width: 600px;
        width: 90%;
        max-height: 90vh;
        overflow-y: auto;
    }
    
    .review-modal .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 25px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }
    
    .review-modal .modal-header h2 {
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        color: var(--white);
    }
    
    .review-modal .close-modal {
        background: none;
        border: none;
        color: var(--gray);
        font-size: 24px;
        cursor: pointer;
    }
    
    .review-modal .modal-body {
        padding: 25px;
    }
    
    .review-product-item {
        margin-bottom: 25px;
        padding-bottom: 25px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }
    
    .review-product-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .review-product-info {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-bottom: 15px;
    }
    
    .review-product-info img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 5px;
    }
    
    .review-product-info h4 {
        font-size: 16px;
        margin: 0 0 5px 0;
    }
    
    .star-rating {
        display: flex;
        gap: 5px;
        margin-bottom: 15px;
    }
    
    .star-rating .star {
        font-size: 24px;
        color: var(--gray);
        cursor: pointer;
        transition: color 0.3s ease;
    }
    
    .star-rating .star:hover,
    .star-rating .star.active {
        color: var(--gold);
    }
    
    .review-form textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid rgba(212, 175, 55, 0.3);
        background-color: var(--bg-dark);
        color: var(--white);
        border-radius: 5px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        resize: vertical;
        min-height: 80px;
    }
    
    .review-form textarea:focus {
        outline: none;
        border-color: var(--gold);
    }
    
    .review-submit-btn {
        width: 100%;
        padding: 12px;
        background-color: var(--gold);
        color: var(--bg-dark);
        border: none;
        border-radius: 5px;
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        margin-top: 15px;
    }
    
    .review-submit-btn:hover {
        background-color: #FFD700;
    }
</style>

<script>
function openReviewModal(orderId) {
    const modal = document.getElementById('reviewModal');
    const modalBody = document.getElementById('reviewModalBody');
    
    modalBody.innerHTML = '<p style="text-align: center; color: var(--gray);">Loading products...</p>';
    modal.classList.add('active');
    
    fetch('api/get-order-products.php?order_id=' + orderId)
        .then(response => response.json())
        .then(data => {
            console.log('Response:', data);
            if (data.success) {
                let html = '';
                data.products.forEach((product, index) => {
                    html += `
                        <div class="review-product-item">
                            <div class="review-product-info">
                                <img src="${product.image ? 'uploads/products/' + product.image : 'images/watches/placeholder.jpg'}" alt="${product.name}">
                                <div>
                                    <h4>${product.name}</h4>
                                    <p style="color: var(--gray); font-size: 12px;">Quantity: ${product.quantity}</p>
                                </div>
                            </div>
                            <div class="review-form">
                                <div class="star-rating" data-product-id="${product.product_id}">
                                    <span class="star" data-rating="1">★</span>
                                    <span class="star" data-rating="2">★</span>
                                    <span class="star" data-rating="3">★</span>
                                    <span class="star" data-rating="4">★</span>
                                    <span class="star" data-rating="5">★</span>
                                </div>
                                <textarea placeholder="Share your experience with this product..." class="review-text" data-product-id="${product.product_id}"></textarea>
                            </div>
                        </div>
                    `;
                });
                html += '<button class="review-submit-btn" onclick="submitReviews(' + orderId + ')">Submit Reviews</button>';
                modalBody.innerHTML = html;
                
                // Initialize star ratings
                document.querySelectorAll('.star-rating').forEach(rating => {
                    const stars = rating.querySelectorAll('.star');
                    stars.forEach(star => {
                        star.addEventListener('click', function() {
                            const ratingValue = this.dataset.rating;
                            stars.forEach(s => {
                                if (s.dataset.rating <= ratingValue) {
                                    s.classList.add('active');
                                } else {
                                    s.classList.remove('active');
                                }
                            });
                            rating.dataset.selectedRating = ratingValue;
                        });
                    });
                });
            } else {
                modalBody.innerHTML = '<p style="text-align: center; color: var(--red);">' + (data.message || 'Error loading products') + '</p>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            modalBody.innerHTML = '<p style="text-align: center; color: var(--red);">Error loading products. Please try again.</p>';
        });
}

function closeReviewModal() {
    document.getElementById('reviewModal').classList.remove('active');
}

function submitReviews(orderId) {
    console.log('Submitting reviews for order:', orderId);
    const reviews = [];
    let hasError = false;
    
    document.querySelectorAll('.star-rating').forEach(rating => {
        const productId = rating.dataset.productId;
        const selectedRating = rating.dataset.selectedRating;
        const textarea = document.querySelector(`.review-text[data-product-id="${productId}"]`);
        const comment = textarea ? textarea.value : '';
        
        console.log('Product:', productId, 'Rating:', selectedRating);
        
        if (!selectedRating) {
            hasError = true;
            return;
        }
        
        reviews.push({
            product_id: productId,
            rating: selectedRating,
            comment: comment
        });
    });
    
    if (hasError) {
        alert('Please rate all products before submitting.');
        return;
    }
    
    if (reviews.length === 0) {
        alert('No products to review.');
        return;
    }
    
    console.log('Reviews to submit:', reviews);
    
    const formData = new FormData();
    formData.append('order_id', orderId);
    formData.append('reviews', JSON.stringify(reviews));
    
    fetch('api/submit-reviews.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Submit response:', data);
        if (data.success) {
            alert('Thank you for your reviews!');
            closeReviewModal();
            location.reload();
        } else {
            alert(data.message || 'Error submitting reviews. Please try again.');
        }
    })
    .catch(error => {
        console.error('Submit error:', error);
        alert('Error submitting reviews. Please try again.');
    });
}

// Close modal on outside click
document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReviewModal();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
