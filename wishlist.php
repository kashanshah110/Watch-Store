<?php
$page_title = 'My Wishlist';
require_once 'includes/config.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$user_id = get_user_id();

// Get wishlist items
$wishlist_query = "SELECT w.*, p.name, p.price, p.discount_price, p.stock,
                  (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                  FROM wishlist w
                  JOIN products p ON w.product_id = p.id
                  WHERE w.user_id = ?
                  ORDER BY w.created_at DESC";
$stmt = $conn->prepare($wishlist_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$wishlist_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title">My Wishlist</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>My Wishlist</span>
            </div>
        </div>
    </div>
</section>

<!-- Wishlist Section -->
<section class="section">
    <div class="container">
        <?php if (!empty($wishlist_items)): ?>
        <div class="products-grid">
            <?php foreach ($wishlist_items as $item): ?>
            <div class="product-card reveal">
                <div class="product-image">
                    <?php if ($item['image']): ?>
                        <img src="uploads/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                    <?php else: ?>
                        <img src="images/watches/placeholder.jpg" alt="<?php echo $item['name']; ?>">
                    <?php endif; ?>
                    
                    <div class="product-badges">
                        <?php if ($item['stock'] <= 0): ?>
                            <span class="product-badge" style="background-color: var(--danger);">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="removeFromWishlist(<?php echo $item['id']; ?>)" title="Remove from Wishlist">
                            <i class="fas fa-trash"></i>
                        </button>
                        <a href="product.php?id=<?php echo $item['product_id']; ?>" class="product-action-btn" title="View Details">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                
                <div class="product-info">
                    <h3 class="product-title">
                        <a href="product.php?id=<?php echo $item['product_id']; ?>"><?php echo $item['name']; ?></a>
                    </h3>
                    <div class="product-price">
                        <span class="current"><?php echo format_price($item['discount_price'] ?: $item['price']); ?></span>
                        <?php if ($item['discount_price'] && $item['discount_price'] < $item['price']): ?>
                            <span class="old"><?php echo format_price($item['price']); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($item['stock'] > 0): ?>
                    <button class="product-add-cart" onclick="addToCart(<?php echo $item['product_id']; ?>)">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <?php else: ?>
                    <button class="product-add-cart" disabled>
                        <i class="fas fa-times"></i> Out of Stock
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-wishlist">
            <i class="fas fa-heart"></i>
            <h2>Your wishlist is empty</h2>
            <p>Save your favorite watches by clicking the heart icon on any product.</p>
            <a href="shop.php" class="btn btn-primary">Browse Products</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
