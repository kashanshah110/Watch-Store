<?php
$page_title = 'Manage Products';
require_once '../includes/config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Get categories and brands for dropdowns
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetch_all(MYSQLI_ASSOC);
$brands = $conn->query("SELECT * FROM brands ORDER BY name")->fetch_all(MYSQLI_ASSOC);

// Handle product operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add' || $action == 'edit') {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $price = (float)$_POST['price'];
        $discount_price = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $category_id = (int)$_POST['category_id'];
        $brand_id = (int)$_POST['brand_id'];
        $stock = (int)$_POST['stock'];
        $color = sanitize($_POST['color'] ?? '');
        $strap_material = sanitize($_POST['strap_material'] ?? '');
        $dial_size = sanitize($_POST['dial_size'] ?? '');
        $water_resistance = sanitize($_POST['water_resistance'] ?? '');
        $warranty = sanitize($_POST['warranty'] ?? '');
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        $is_new = isset($_POST['is_new']) ? 1 : 0;
        $is_bestseller = isset($_POST['is_bestseller']) ? 1 : 0;
        $is_limited_edition = isset($_POST['is_limited_edition']) ? 1 : 0;
        
        if ($action == 'add') {
            // Handle null values for category and brand
            $category_sql = $category_id ? "'$category_id'" : 'NULL';
            $brand_sql = $brand_id ? "'$brand_id'" : 'NULL';
            $discount_sql = $discount_price ? "'$discount_price'" : 'NULL';
            
            $query = "INSERT INTO products (name, description, price, discount_price, category_id, brand_id, stock, color, strap_material, dial_size, water_resistance, warranty, is_featured, is_new, is_bestseller, is_limited_edition) VALUES ('$name', '$description', '$price', $discount_sql, $category_sql, $brand_sql, '$stock', '$color', '$strap_material', '$dial_size', '$water_resistance', '$warranty', '$is_featured', '$is_new', '$is_bestseller', '$is_limited_edition')";
            
            if ($conn->query($query)) {
                $product_id = $conn->insert_id;
            } else {
                echo "Error adding product: " . $conn->error;
                exit;
            }
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image_name = time() . '_' . $_FILES['image']['name'];
                $target = '../uploads/products/' . $image_name;
                move_uploaded_file($_FILES['image']['tmp_name'], $target);
                
                $img_query = "INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)";
                $stmt = $conn->prepare($img_query);
                $stmt->bind_param("is", $product_id, $image_name);
                $stmt->execute();
            }
        } elseif ($action == 'edit') {
            $product_id = (int)$_POST['product_id'];
            // Handle null values for category and brand
            $category_sql = $category_id ? "'$category_id'" : 'NULL';
            $brand_sql = $brand_id ? "'$brand_id'" : 'NULL';
            $discount_sql = $discount_price ? "'$discount_price'" : 'NULL';
            
            $query = "UPDATE products SET name='$name', description='$description', price='$price', discount_price=$discount_sql, category_id=$category_sql, brand_id=$brand_sql, stock='$stock', color='$color', strap_material='$strap_material', dial_size='$dial_size', water_resistance='$water_resistance', warranty='$warranty', is_featured='$is_featured', is_new='$is_new', is_bestseller='$is_bestseller', is_limited_edition='$is_limited_edition' WHERE id='$product_id'";
            $conn->query($query);
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image_name = time() . '_' . $_FILES['image']['name'];
                $target = '../uploads/products/' . $image_name;
                move_uploaded_file($_FILES['image']['tmp_name'], $target);
                
                $img_query = "UPDATE product_images SET image_path='$image_name' WHERE product_id='$product_id' AND is_primary=1";
                $conn->query($img_query);
            }
        }
        
        redirect('products.php');
    } elseif ($action == 'delete') {
        $product_id = (int)$_POST['product_id'];
        $conn->query("DELETE FROM products WHERE id = $product_id");
        redirect('products.php');
    }
}

// Get all products
$products = $conn->query("SELECT p.*, c.name as category_name, b.name as brand_name, 
                         (SELECT image_path FROM product_images WHERE product_id = p.id AND is_primary = 1 LIMIT 1) as image
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id
                         LEFT JOIN brands b ON p.brand_id = b.id
                         ORDER BY p.created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Luxury Watch Store</title>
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
        
        .btn {
            padding: 10px 20px;
            background-color: var(--gold);
            color: var(--bg-dark);
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn:hover {
            background-color: #FFD700;
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }
        
        .btn-danger:hover {
            background-color: #d32f2f;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        .card {
            background-color: var(--bg-card);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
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
        
        .product-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .table-actions {
            display: flex;
            gap: 8px;
        }
        
        .modal {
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
        
        .modal.active {
            display: flex;
        }
        
        .modal-content {
            background-color: var(--bg-card);
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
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
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--gray);
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            background-color: var(--bg-dark);
            color: var(--white);
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--gold);
        }
        
        .checkbox-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray);
            font-size: 14px;
            cursor: pointer;
        }
        
        .checkbox-group input {
            cursor: pointer;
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
            <li><a href="products.php" class="active"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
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
            <h1>Manage Products</h1>
            <button class="btn" onclick="openModal()">
                <i class="fas fa-plus"></i> Add Product
            </button>
        </div>
        
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <?php if ($product['image']): ?>
                                <img src="../uploads/products/<?php echo $product['image']; ?>" alt="" class="product-thumb">
                            <?php else: ?>
                                <div class="product-thumb" style="background: var(--bg-dark); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-image" style="color: var(--gray);"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $product['name']; ?></td>
                        <td><?php echo $product['category_name'] ?? 'N/A'; ?></td>
                        <td><?php echo $product['brand_name'] ?? 'N/A'; ?></td>
                        <td>PKR <?php echo number_format($product['price'], 2); ?></td>
                        <td><?php echo $product['stock']; ?></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-sm" onclick="editProduct(<?php echo $product['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteProduct(<?php echo $product['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Add/Edit Product Modal -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Product</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <form action="products.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="product_id" id="productId">
                
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Original Price *</label>
                        <input type="number" step="0.01" name="price" required>
                    </div>
                    <div class="form-group">
                        <label>Discount Price (Sale Price)</label>
                        <input type="number" step="0.01" name="discount_price">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Brand</label>
                        <select name="brand_id">
                            <option value="">Select Brand</option>
                            <?php foreach ($brands as $brand): ?>
                                <option value="<?php echo $brand['id']; ?>"><?php echo $brand['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" name="stock" value="0">
                    </div>
                    <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="image" accept="image/*">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color">
                    </div>
                    <div class="form-group">
                        <label>Strap Material</label>
                        <input type="text" name="strap_material">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Dial Size</label>
                        <input type="text" name="dial_size">
                    </div>
                    <div class="form-group">
                        <label>Water Resistance</label>
                        <input type="text" name="water_resistance">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Warranty</label>
                    <input type="text" name="warranty">
                </div>
                
                <div class="form-group">
                    <label>Product Flags</label>
                    <div class="checkbox-group">
                        <label><input type="checkbox" name="is_featured"> Featured</label>
                        <label><input type="checkbox" name="is_new"> New</label>
                        <label><input type="checkbox" name="is_bestseller"> Best Seller</label>
                        <label><input type="checkbox" name="is_limited_edition"> Limited Edition</label>
                    </div>
                </div>
                
                <button type="submit" class="btn">Save Product</button>
            </form>
        </div>
    </div>
    
    <script>
        function openModal() {
            document.getElementById('productModal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Add Product';
            document.getElementById('formAction').value = 'add';
            document.getElementById('productId').value = '';
        }
        
        function closeModal() {
            document.getElementById('productModal').classList.remove('active');
        }
        
        function editProduct(id) {
            document.getElementById('productModal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Edit Product';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('productId').value = id;
            // Load product data (simplified - in production, fetch via AJAX)
        }
        
        function deleteProduct(id) {
            if (confirm('Are you sure you want to delete this product?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="product_id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        // Close modal on outside click
        document.getElementById('productModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
