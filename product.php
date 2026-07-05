<?php
$page_title = 'Product Details';
require_once 'includes/config.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('shop.php');
}

$product_id = (int)$_GET['id'];

// Get product details
$query = "SELECT p.*, 
          c.name as category_name,
          b.name as brand_name
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id
          LEFT JOIN brands b ON p.brand_id = b.id
          WHERE p.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    redirect('shop.php');
}

// Get product images
$images_query = "SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC";
$images_stmt = $conn->prepare($images_query);
$images_stmt->bind_param("i", $product_id);
$images_stmt->execute();
$images = $images_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get product reviews
$reviews_query = "SELECT r.*, u.name as user_name 
                  FROM reviews r 
                  LEFT JOIN users u ON r.user_id = u.id 
                  WHERE r.product_id = ? AND r.status = 'approved'
                  ORDER BY r.created_at DESC";
$reviews_stmt = $conn->prepare($reviews_query);
$reviews_stmt->bind_param("i", $product_id);
$reviews_stmt->execute();
$reviews = $reviews_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get related products
$related_query = "SELECT p.*, 
                 (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                 FROM products p 
                 WHERE p.category_id = ? AND p.id != ? AND p.stock > 0
                 ORDER BY RAND() 
                 LIMIT 4";
$related_stmt = $conn->prepare($related_query);
$related_stmt->bind_param("ii", $product['category_id'], $product_id);
$related_stmt->execute();
$related_products = $related_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title"><?php echo $product['name']; ?></h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <a href="shop.php">Shop</a>
                <span>/</span>
                <span><?php echo $product['name']; ?></span>
            </div>
        </div>
    </div>
</section>

<!-- Product Details Section -->
<section class="section">
    <div class="container">
        <div class="product-details">
            <!-- Product Gallery -->
            <div class="product-gallery">
                <div class="main-image">
                    <?php if (!empty($images)): ?>
                        <img src="uploads/products/<?php echo $images[0]['image_path']; ?>" alt="<?php echo $product['name']; ?>" id="mainProductImage">
                    <?php else: ?>
                        <img src="images/watches/placeholder.jpg" alt="<?php echo $product['name']; ?>" id="mainProductImage">
                    <?php endif; ?>
                </div>
                <?php if (count($images) > 1): ?>
                <div class="thumbnail-images">
                    <?php foreach ($images as $index => $img): ?>
                        <img src="uploads/products/<?php echo $img['image_path']; ?>" 
                             alt="Thumbnail <?php echo $index + 1; ?>" 
                             class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>"
                             onclick="changeMainImage(this)">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div class="product-info-section">
                <div class="product-badges-large">
                    <?php if ($product['is_new']): ?>
                        <span class="product-badge new">New Arrival</span>
                    <?php endif; ?>
                    <?php if ($product['is_limited_edition']): ?>
                        <span class="product-badge limited">Limited Edition</span>
                    <?php endif; ?>
                    <?php if ($product['is_bestseller']): ?>
                        <span class="product-badge" style="background-color: var(--gold); color: var(--bg-dark);">Best Seller</span>
                    <?php endif; ?>
                </div>

                <h2 class="product-title-large"><?php echo $product['name']; ?></h2>
                
                <div class="product-meta">
                    <span class="product-brand">Brand: <?php echo $product['brand_name']; ?></span>
                    <span class="product-category">Category: <?php echo $product['category_name']; ?></span>
                </div>

                <div class="product-rating-large">
                    <?php
                    $rating = round($product['rating']);
                    for ($i = 1; $i <= 5; $i++):
                        if ($i <= $rating):
                    ?>
                        <i class="fas fa-star"></i>
                    <?php else: ?>
                        <i class="far fa-star"></i>
                    <?php endif; endfor; ?>
                    <span>(<?php echo $product['reviews_count']; ?> Reviews)</span>
                </div>

                <div class="product-price-large">
                    <?php if ($product['discount_price'] && $product['discount_price'] > 0 && $product['discount_price'] < $product['price']): ?>
                        <span class="current"><?php echo format_price($product['discount_price']); ?></span>
                        <span class="old"><?php echo format_price($product['price']); ?></span>
                        <span class="discount">
                            <?php 
                            $discount = round((($product['price'] - $product['discount_price']) / $product['price']) * 100);
                            echo $discount . '% OFF';
                            ?>
                        </span>
                    <?php else: ?>
                        <span class="current"><?php echo format_price($product['price']); ?></span>
                    <?php endif; ?>
                </div>

                <div class="product-stock">
                    <?php if ($product['stock'] > 0): ?>
                        <span class="in-stock"><i class="fas fa-check-circle"></i> In Stock (<?php echo $product['stock']; ?> available)</span>
                    <?php else: ?>
                        <span class="out-of-stock"><i class="fas fa-times-circle"></i> Out of Stock</span>
                    <?php endif; ?>
                </div>

                <p class="product-description-short"><?php echo substr($product['description'], 0, 200) . '...'; ?></p>

                <!-- Product Options -->
                <div class="product-options">
                    <?php if ($product['color']): ?>
                    <div class="option-group">
                        <label>Color:</label>
                        <span><?php echo $product['color']; ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($product['strap_material']): ?>
                    <div class="option-group">
                        <label>Strap Material:</label>
                        <span><?php echo $product['strap_material']; ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if ($product['dial_size']): ?>
                    <div class="option-group">
                        <label>Dial Size:</label>
                        <span><?php echo $product['dial_size']; ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Quantity -->
                <div class="quantity-selector">
                    <label>Quantity:</label>
                    <div class="quantity-controls">
                        <button onclick="decreaseQuantity()">-</button>
                        <input type="number" id="productQuantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                        <button onclick="increaseQuantity()">+</button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="product-actions-large">
                    <?php if ($product['stock'] > 0): ?>
                    <button class="btn btn-primary btn-large" onclick="addToCart(<?php echo $product['id']; ?>, getQuantity())">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <button class="btn btn-primary btn-large" onclick="buyNow(<?php echo $product['id']; ?>)">
                        <i class="fas fa-bolt"></i> Buy Now
                    </button>
                    <?php else: ?>
                    <button class="btn btn-outline btn-large" disabled>
                        <i class="fas fa-times"></i> Out of Stock
                    </button>
                    <?php endif; ?>
                    <button class="btn btn-outline btn-large" onclick="addToWishlist(<?php echo $product['id']; ?>)">
                        <i class="fas fa-heart"></i>
                    </button>
                </div>

                <!-- Share -->
                <div class="product-share">
                    <span>Share:</span>
                    <a href="#" onclick="shareOnFacebook()"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" onclick="shareOnTwitter()"><i class="fab fa-twitter"></i></a>
                    <a href="#" onclick="shareOnPinterest()"><i class="fab fa-pinterest"></i></a>
                    <a href="#" onclick="shareOnWhatsApp()"><i class="fab fa-whatsapp"></i></a>
                    <a href="#" onclick="copyLink()"><i class="fas fa-link"></i></a>
                </div>

                <!-- Specifications -->
                <div class="product-specs">
                    <h3>Specifications</h3>
                    <table>
                        <?php if ($product['water_resistance']): ?>
                        <tr>
                            <td>Water Resistance</td>
                            <td><?php echo $product['water_resistance']; ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($product['warranty']): ?>
                        <tr>
                            <td>Warranty</td>
                            <td><?php echo $product['warranty']; ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td>Brand</td>
                            <td><?php echo $product['brand_name']; ?></td>
                        </tr>
                        <tr>
                            <td>Category</td>
                            <td><?php echo $product['category_name']; ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Description & Reviews -->
<section class="section">
    <div class="container">
        <div class="product-tabs">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="showTab('description')">Description</button>
                <button class="tab-btn" onclick="showTab('reviews')">Reviews (<?php echo count($reviews); ?>)</button>
            </div>

            <div class="tab-content">
                <div id="description" class="tab-pane active">
                    <h3>Product Description</h3>
                    <p><?php echo nl2br($product['description']); ?></p>
                </div>

                <div id="reviews" class="tab-pane">
                    <h3>Customer Reviews</h3>
                    
                    <?php if (!empty($reviews)): ?>
                        <?php foreach ($reviews as $review): ?>
                        <div class="review-item">
                            <div class="review-header">
                                <div class="review-author">
                                    <i class="fas fa-user-circle"></i>
                                    <span><?php echo $review['user_name']; ?></span>
                                </div>
                                <div class="review-date">
                                    <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                </div>
                            </div>
                            <div class="review-rating">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="<?php echo $i <= $review['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="review-text"><?php echo nl2br($review['review']); ?></p>
                            <?php if ($review['admin_reply']): ?>
                            <div class="admin-reply">
                                <strong>Admin Reply:</strong>
                                <p><?php echo nl2br($review['admin_reply']); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-reviews">No reviews yet. Be the first to review this product!</p>
                    <?php endif; ?>

                    <?php if (is_logged_in()): ?>
                    <div class="review-form">
                        <h4>Write a Review</h4>
                        <form action="add-review.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                            <div class="form-group">
                                <label>Rating</label>
                                <select name="rating" required>
                                    <option value="5">5 Stars - Excellent</option>
                                    <option value="4">4 Stars - Good</option>
                                    <option value="3">3 Stars - Average</option>
                                    <option value="2">2 Stars - Poor</option>
                                    <option value="1">1 Star - Very Poor</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Your Review</label>
                                <textarea name="review" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                    <?php else: ?>
                    <p class="login-to-review"><a href="login.php">Login</a> to write a review.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">You May Also Like</p>
            <h2 class="section-title">Related Products</h2>
        </div>
        
        <div class="products-grid">
            <?php foreach ($related_products as $related): ?>
            <div class="product-card reveal">
                <div class="product-image">
                    <?php if ($related['image']): ?>
                        <img src="uploads/products/<?php echo $related['image']; ?>" alt="<?php echo $related['name']; ?>">
                    <?php else: ?>
                        <img src="images/watches/placeholder.jpg" alt="<?php echo $related['name']; ?>">
                    <?php endif; ?>
                    
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="addToWishlist(<?php echo $related['id']; ?>)">
                            <i class="fas fa-heart"></i>
                        </button>
                        <a href="product.php?id=<?php echo $related['id']; ?>" class="product-action-btn">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                
                <div class="product-info">
                    <h3 class="product-title">
                        <a href="product.php?id=<?php echo $related['id']; ?>"><?php echo $related['name']; ?></a>
                    </h3>
                    <div class="product-price">
                        <span class="current"><?php echo format_price($related['discount_price'] ?: $related['price']); ?></span>
                    </div>
                    <button class="product-add-cart" onclick="addToCart(<?php echo $related['id']; ?>)">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
function changeMainImage(thumbnail) {
    document.getElementById('mainProductImage').src = thumbnail.src.replace('uploads/products/', 'uploads/products/');
    document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
    thumbnail.classList.add('active');
}

function getQuantity() {
    return parseInt(document.getElementById('productQuantity').value);
}

function increaseQuantity() {
    const input = document.getElementById('productQuantity');
    const max = parseInt(input.max);
    if (input.value < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decreaseQuantity() {
    const input = document.getElementById('productQuantity');
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function buyNow(productId) {
    addToCart(productId, getQuantity());
    setTimeout(() => {
        window.location.href = 'checkout.php';
    }, 500);
}

function showTab(tabId) {
    document.querySelectorAll('.tab-pane').forEach(pane => pane.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.getElementById(tabId).classList.add('active');
    event.target.classList.add('active');
}

function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(document.title);
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank');
}

function shareOnPinterest() {
    const url = encodeURIComponent(window.location.href);
    const img = encodeURIComponent(document.getElementById('mainProductImage').src);
    window.open(`https://pinterest.com/pin/create/button/?url=${url}&media=${img}`, '_blank');
}

function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(document.title);
    window.open(`https://wa.me/?text=${text} ${url}`, '_blank');
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href);
    showNotification('Link copied to clipboard!', 'success');
}
</script>

<?php include 'includes/footer.php'; ?>
