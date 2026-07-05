<?php
require_once '../includes/config.php';

echo "<h2>Adding Sample Product...</h2>";

// Step 1: Add category if not exists
$category_check = $conn->query("SELECT id FROM categories WHERE name = 'Luxury Watches'");
if ($category_check->num_rows == 0) {
    $conn->query("INSERT INTO categories (name, description) VALUES ('Luxury Watches', 'Premium luxury timepieces for discerning collectors')");
    $category_id = $conn->insert_id;
    echo "✓ Created category: Luxury Watches<br>";
} else {
    $category_id = $category_check->fetch_assoc()['id'];
    echo "✓ Category already exists: Luxury Watches<br>";
}

// Step 2: Add brand if not exists
$brand_check = $conn->query("SELECT id FROM brands WHERE name = 'POEDAGAR'");
if ($brand_check->num_rows == 0) {
    $conn->query("INSERT INTO brands (name, description) VALUES ('POEDAGAR', 'Premium watch brand known for luxury timepieces')");
    $brand_id = $conn->insert_id;
    echo "✓ Created brand: POEDAGAR<br>";
} else {
    $brand_id = $brand_check->fetch_assoc()['id'];
    echo "✓ Brand already exists: POEDAGAR<br>";
}

// Step 3: Add product
$image_path = 'images/watches/POEDAGAR-Top-Brand-Luxury-Mens-Watches-Luminous-Waterproof-Stainless-Steel-Watch-Men-Date-Calendar-Business-Quartz-Wristwatch_d069966a-9085-4912-889a-d205f02c51e3.672da074b006c70bf69bc2cf.avif';

$product_query = "INSERT INTO products (name, description, price, discount_price, category_id, brand_id, stock, color, strap_material, dial_size, water_resistance, warranty, rating, reviews_count, is_featured, is_new, is_bestseller) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$product_name = "POEDAGAR Luxury Men's Watch";
$description = "Experience the pinnacle of luxury with this exquisite POEDAGAR timepiece. Featuring a luminous dial, waterproof stainless steel construction, and a sophisticated date calendar function. This business quartz wristwatch combines elegance with precision engineering, making it the perfect accessory for the modern gentleman. The luminous hands and markers ensure visibility in any lighting condition, while the premium stainless steel strap provides both comfort and durability.";
$price = 299.99;
$discount_price = 249.99;
$stock = 50;
$color = "Silver/Black";
$strap_material = "Stainless Steel";
$dial_size = "42mm";
$water_resistance = "30M";
$warranty = "2 Years";
$rating = 4.5;
$reviews_count = 12;
$is_featured = 1;
$is_new = 1;
$is_bestseller = 0;

$stmt = $conn->prepare($product_query);
$stmt->bind_param("ssddiisssssddiii", $product_name, $description, $price, $discount_price, $category_id, $brand_id, $stock, $color, $strap_material, $dial_size, $water_resistance, $warranty, $rating, $reviews_count, $is_featured, $is_new, $is_bestseller);

if ($stmt->execute()) {
    $product_id = $conn->insert_id;
    echo "✓ Product added successfully! Product ID: $product_id<br>";
    
    // Step 4: Add product image
    $image_query = "INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)";
    $stmt = $conn->prepare($image_query);
    $stmt->bind_param("is", $product_id, $image_path);
    
    if ($stmt->execute()) {
        echo "✓ Product image added successfully<br>";
    } else {
        echo "✗ Failed to add product image: " . $stmt->error . "<br>";
    }
    
    echo "<br><strong>Success!</strong> Sample product has been added to the database.<br>";
    echo "<br>View the product at: <a href='../shop.php'>Shop Page</a><br>";
    echo "Manage products at: <a href='products.php'>Admin Products</a><br>";
} else {
    echo "✗ Failed to add product: " . $stmt->error . "<br>";
}
?>
