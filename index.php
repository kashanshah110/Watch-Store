<?php
$page_title = 'Home';
require_once 'includes/config.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-slider">
        <div class="hero-slide active" style="background-image: url('images/hero/hero1.jpg');">
            <div class="hero-overlay"></div>
        </div>
        <div class="hero-slide" style="background-image: url('images/hero/hero2.jpg');">
            <div class="hero-overlay"></div>
        </div>
        <div class="hero-slide" style="background-image: url('images/hero/hero3.jpg');">
            <div class="hero-overlay"></div>
        </div>
    </div>
    
    <div class="container">
        <div class="hero-content">
            <p class="hero-subtitle">Discover Luxury</p>
            <h1 class="hero-title">Timeless Elegance for the Modern Gentleman</h1>
            <p class="hero-description">Explore our exclusive collection of premium timepieces from the world's most prestigious brands.</p>
            <div class="hero-buttons">
                <a href="shop.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
                <a href="about.php" class="btn btn-outline">
                    <i class="fas fa-info-circle"></i> Learn More
                </a>
            </div>
        </div>
    </div>
    
    <button class="hero-slider-arrow prev"><i class="fas fa-chevron-left"></i></button>
    <button class="hero-slider-arrow next"><i class="fas fa-chevron-right"></i></button>
    
    <div class="hero-slider-controls">
        <div class="hero-slider-dot active"></div>
        <div class="hero-slider-dot"></div>
        <div class="hero-slider-dot"></div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3>Free Shipping</h3>
                <p>On orders over PKR 50,000</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure Payment</h3>
                <p>100% secure checkout</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <i class="fas fa-undo"></i>
                </div>
                <h3>Easy Returns</h3>
                <p>30-day return policy</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Dedicated customer service</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Our Collection</p>
            <h2 class="section-title">Featured Products</h2>
        </div>
        
        <div class="products-grid">
            <?php
            $featured_query = "SELECT p.*, 
                              (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image,
                              c.name as category_name,
                              b.name as brand_name
                              FROM products p 
                              LEFT JOIN categories c ON p.category_id = c.id
                              LEFT JOIN brands b ON p.brand_id = b.id
                              WHERE p.is_featured = 1 AND p.stock > 0
                              ORDER BY p.created_at DESC 
                              LIMIT 8";
            $featured_result = $conn->query($featured_query);
            
            if ($featured_result && $featured_result->num_rows > 0):
                while ($product = $featured_result->fetch_assoc()):
            ?>
            <div class="product-card reveal">
                <div class="product-image">
                    <?php if ($product['image']): ?>
                        <img src="uploads/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <?php else: ?>
                        <img src="images/watches/placeholder.jpg" alt="<?php echo $product['name']; ?>">
                    <?php endif; ?>
                    
                    <div class="product-badges">
                        <?php if ($product['is_new']): ?>
                            <span class="product-badge new">New</span>
                        <?php endif; ?>
                        <?php if ($product['discount_price'] && $product['discount_price'] < $product['price']): ?>
                            <span class="product-badge sale">Sale</span>
                        <?php endif; ?>
                        <?php if ($product['is_limited_edition']): ?>
                            <span class="product-badge limited">Limited</span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" title="Add to Wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="product-action-btn" title="Quick View">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                
                <div class="product-info">
                    <p class="product-category"><?php echo $product['category_name']; ?></p>
                    <h3 class="product-title">
                        <a href="product.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a>
                    </h3>
                    <div class="product-rating">
                        <?php
                        $rating = round($product['rating']);
                        for ($i = 1; $i <= 5; $i++):
                            if ($i <= $rating):
                        ?>
                            <i class="fas fa-star"></i>
                        <?php else: ?>
                            <i class="far fa-star"></i>
                        <?php endif; endfor; ?>
                        <span>(<?php echo $product['reviews_count']; ?> reviews)</span>
                    </div>
                    <div class="product-price">
                        <?php if ($product['discount_price'] && $product['discount_price'] > 0 && $product['discount_price'] < $product['price']): ?>
                            <span class="current"><?php echo format_price($product['discount_price']); ?></span>
                            <span class="old"><?php echo format_price($product['price']); ?></span>
                        <?php else: ?>
                            <span class="current"><?php echo format_price($product['price']); ?></span>
                        <?php endif; ?>
                    </div>
                    <button class="product-add-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
            </div>
            <?php endwhile; else: ?>
            <p>No featured products available at the moment.</p>
            <?php endif; ?>
        </div>
        
        <div class="section-center">
            <a href="shop.php" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Browse By</p>
            <h2 class="section-title">Categories</h2>
        </div>
        
        <div class="categories-grid">
            <?php
            $categories_query = "SELECT * FROM categories ORDER BY name LIMIT 6";
            $categories_result = $conn->query($categories_query);
            
            if ($categories_result && $categories_result->num_rows > 0):
                while ($category = $categories_result->fetch_assoc()):
            ?>
            <div class="category-card reveal">
                <?php if ($category['image']): ?>
                    <img src="uploads/categories/<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>">
                <?php else: ?>
                    <img src="images/categories/<?php echo strtolower(str_replace(' ', '-', $category['name'])); ?>.jpg" alt="<?php echo $category['name']; ?>">
                <?php endif; ?>
                <div class="category-overlay">
                    <h3 class="category-name"><?php echo $category['name']; ?></h3>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<!-- New Arrivals Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Just Arrived</p>
            <h2 class="section-title">New Arrivals</h2>
        </div>
        
        <div class="products-grid">
            <?php
            $new_query = "SELECT p.*, 
                         (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image,
                         c.name as category_name
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id
                         WHERE p.is_new = 1 AND p.stock > 0
                         ORDER BY p.created_at DESC 
                         LIMIT 4";
            $new_result = $conn->query($new_query);
            
            if ($new_result && $new_result->num_rows > 0):
                while ($product = $new_result->fetch_assoc()):
            ?>
            <div class="product-card reveal">
                <div class="product-image">
                    <?php if ($product['image']): ?>
                        <img src="uploads/products/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <?php else: ?>
                        <img src="images/watches/placeholder.jpg" alt="<?php echo $product['name']; ?>">
                    <?php endif; ?>
                    
                    <div class="product-badges">
                        <span class="product-badge new">New</span>
                    </div>
                    
                    <div class="product-actions">
                        <button class="product-action-btn" onclick="addToWishlist(<?php echo $product['id']; ?>)" title="Add to Wishlist">
                            <i class="fas fa-heart"></i>
                        </button>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="product-action-btn" title="Quick View">
                            <i class="fas fa-eye"></i>
                        </a>
                    </div>
                </div>
                
                <div class="product-info">
                    <p class="product-category"><?php echo $product['category_name']; ?></p>
                    <h3 class="product-title">
                        <a href="product.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a>
                    </h3>
                    <div class="product-price">
                        <?php if ($product['discount_price'] && $product['discount_price'] > 0 && $product['discount_price'] < $product['price']): ?>
                            <span class="current"><?php echo format_price($product['discount_price']); ?></span>
                            <span class="old"><?php echo format_price($product['price']); ?></span>
                        <?php else: ?>
                            <span class="current"><?php echo format_price($product['price']); ?></span>
                        <?php endif; ?>
                    </div>
                    <button class="product-add-cart" onclick="addToCart(<?php echo $product['id']; ?>)">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<!-- Brands Section -->
<section class="section brands-section">
    <div class="container">
        <div class="section-header">
            <p class="section-subtitle">Trusted By</p>
            <h2 class="section-title">Our Brands</h2>
        </div>
        
        <div class="brands-grid">
            <?php
            $brands_query = "SELECT * FROM brands ORDER BY name LIMIT 10";
            $brands_result = $conn->query($brands_query);
            
            if ($brands_result && $brands_result->num_rows > 0):
                while ($brand = $brands_result->fetch_assoc()):
            ?>
            <div class="brand-item reveal">
                <?php if ($brand['logo']): ?>
                    <img src="uploads/brands/<?php echo $brand['logo']; ?>" alt="<?php echo $brand['name']; ?>">
                <?php else: ?>
                    <span><?php echo $brand['name']; ?></span>
                <?php endif; ?>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="section">
    <div class="container">
        <div class="newsletter-box">
            <div class="newsletter-content">
                <h2>Subscribe to Our Newsletter</h2>
                <p>Get exclusive offers, new arrivals, and watch news delivered to your inbox.</p>
                <form action="newsletter.php" method="POST" class="newsletter-form-large">
                    <input type="email" name="email" placeholder="Enter your email address" required>
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
