<?php
$page_title = 'Shop';
require_once 'includes/config.php';

// Get filter parameters
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$brand_id = isset($_GET['brand']) ? (int)$_GET['brand'] : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 0;

// Build query
$where = ["p.stock > 0"];
$params = [];
$types = "";

if ($category_id) {
    $where[] = "p.category_id = ?";
    $params[] = $category_id;
    $types .= "i";
}

if ($brand_id) {
    $where[] = "p.brand_id = ?";
    $params[] = $brand_id;
    $types .= "i";
}

if ($search) {
    $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ss";
}

if ($min_price > 0) {
    $where[] = "p.price >= ?";
    $params[] = $min_price;
    $types .= "d";
}

if ($max_price > 0) {
    $where[] = "p.price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

$where_clause = implode(" AND ", $where);

// Sorting
switch ($sort) {
    case 'price_low':
        $order_by = "p.price ASC";
        break;
    case 'price_high':
        $order_by = "p.price DESC";
        break;
    case 'rating':
        $order_by = "p.rating DESC";
        break;
    case 'bestselling':
        $order_by = "p.is_bestseller DESC, p.created_at DESC";
        break;
    case 'newest':
    default:
        $order_by = "p.created_at DESC";
        break;
}

// Get products
$query = "SELECT p.*, 
          (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image,
          c.name as category_name,
          b.name as brand_name,
          (SELECT COUNT(*) FROM reviews WHERE product_id = p.id) as review_count,
          (SELECT AVG(rating) FROM reviews WHERE product_id = p.id) as avg_rating
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id
          LEFT JOIN brands b ON p.brand_id = b.id
          WHERE $where_clause
          ORDER BY $order_by";

if (!empty($params)) {
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($query);
}

// Get categories for filter
$categories_query = "SELECT * FROM categories ORDER BY name";
$categories_result = $conn->query($categories_query);

// Get brands for filter
$brands_query = "SELECT * FROM brands ORDER BY name";
$brands_result = $conn->query($brands_query);

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="page-header-content">
            <h1 class="page-title">Shop</h1>
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Shop</span>
            </div>
        </div>
    </div>
</section>

<!-- Shop Section -->
<section class="section">
    <div class="container">
        <div class="shop-layout">
            <!-- Sidebar Filters -->
            <aside class="shop-sidebar">
                <div class="filter-widget">
                    <h3 class="filter-title">Categories</h3>
                    <ul class="filter-list">
                        <li>
                            <a href="shop.php" class="<?php echo !$category_id ? 'active' : ''; ?>">
                                All Categories
                            </a>
                        </li>
                        <?php while ($cat = $categories_result->fetch_assoc()): ?>
                        <li>
                            <a href="shop.php?category=<?php echo $cat['id']; ?>" class="<?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                                <?php echo $cat['name']; ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="filter-widget">
                    <h3 class="filter-title">Brands</h3>
                    <ul class="filter-list">
                        <li>
                            <a href="shop.php" class="<?php echo !$brand_id ? 'active' : ''; ?>">
                                All Brands
                            </a>
                        </li>
                        <?php 
                        $brands_result->data_seek(0);
                        while ($brand = $brands_result->fetch_assoc()): 
                        ?>
                        <li>
                            <a href="shop.php?brand=<?php echo $brand['id']; ?>" class="<?php echo $brand_id == $brand['id'] ? 'active' : ''; ?>">
                                <?php echo $brand['name']; ?>
                            </a>
                        </li>
                        <?php endwhile; ?>
                    </ul>
                </div>

                <div class="filter-widget">
                    <h3 class="filter-title">Price Range</h3>
                    <form action="shop.php" method="GET" class="price-filter">
                        <?php if ($category_id): ?>
                            <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                        <?php endif; ?>
                        <?php if ($brand_id): ?>
                            <input type="hidden" name="brand" value="<?php echo $brand_id; ?>">
                        <?php endif; ?>
                        <?php if ($search): ?>
                            <input type="hidden" name="search" value="<?php echo $search; ?>">
                        <?php endif; ?>
                        <div class="price-inputs">
                            <input type="number" name="min_price" placeholder="Min" value="<?php echo $min_price; ?>">
                            <span>-</span>
                            <input type="number" name="max_price" placeholder="Max" value="<?php echo $max_price; ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Apply</button>
                    </form>
                </div>
            </aside>

            <!-- Products Grid -->
            <div class="shop-main">
                <!-- Shop Toolbar -->
                <div class="shop-toolbar">
                    <div class="shop-results">
                        <span>Showing <?php echo $result->num_rows; ?> products</span>
                    </div>
                    <div class="shop-sort">
                        <form action="shop.php" method="GET" class="sort-form">
                            <?php if ($category_id): ?>
                                <input type="hidden" name="category" value="<?php echo $category_id; ?>">
                            <?php endif; ?>
                            <?php if ($brand_id): ?>
                                <input type="hidden" name="brand" value="<?php echo $brand_id; ?>">
                            <?php endif; ?>
                            <?php if ($search): ?>
                                <input type="hidden" name="search" value="<?php echo $search; ?>">
                            <?php endif; ?>
                            <?php if ($min_price): ?>
                                <input type="hidden" name="min_price" value="<?php echo $min_price; ?>">
                            <?php endif; ?>
                            <?php if ($max_price): ?>
                                <input type="hidden" name="max_price" value="<?php echo $max_price; ?>">
                            <?php endif; ?>
                            <select name="sort" onchange="this.form.submit()">
                                <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest</option>
                                <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="rating" <?php echo $sort == 'rating' ? 'selected' : ''; ?>>Rating</option>
                                <option value="bestselling" <?php echo $sort == 'bestselling' ? 'selected' : ''; ?>>Best Selling</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Products -->
                <div class="products-grid">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($product = $result->fetch_assoc()): ?>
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
                                    $avg_rating = $product['avg_rating'] ? round($product['avg_rating']) : 0;
                                    for ($i = 1; $i <= 5; $i++):
                                        if ($i <= $avg_rating):
                                    ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; endfor; ?>
                                    <span>(<?php echo $product['review_count'] ?? 0; ?>)</span>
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
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="no-products">
                            <i class="fas fa-search"></i>
                            <p>No products found matching your criteria.</p>
                            <a href="shop.php" class="btn btn-primary">View All Products</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
