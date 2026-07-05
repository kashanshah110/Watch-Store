<?php
require_once '../includes/config.php';

echo "<h2>Setting Up Database with Sample Data...</h2>";

// Step 1: Add Categories
$categories = [
    ['name' => 'Luxury Watches', 'description' => 'Premium luxury timepieces for discerning collectors'],
    ['name' => 'Sports Watches', 'description' => 'Durable watches for active lifestyles'],
    ['name' => 'Dress Watches', 'description' => 'Elegant timepieces for formal occasions'],
    ['name' => 'Smart Watches', 'description' => 'Modern smartwatches with advanced features']
];

foreach ($categories as $cat) {
    $check = $conn->query("SELECT id FROM categories WHERE name = '{$cat['name']}'");
    if ($check->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $cat['name'], $cat['description']);
        $stmt->execute();
        echo "✓ Added category: {$cat['name']}<br>";
    } else {
        echo "✓ Category exists: {$cat['name']}<br>";
    }
}

// Step 2: Add Brands
$brands = [
    ['name' => 'POEDAGAR', 'description' => 'Premium watch brand known for luxury timepieces'],
    ['name' => 'Rolex Style', 'description' => 'Classic luxury watch designs'],
    ['name' => 'Omega Style', 'description' => 'Swiss-inspired precision timepieces'],
    ['name' => 'TAG Heuer Style', 'description' => 'Sporty and elegant watch designs']
];

foreach ($brands as $brand) {
    $check = $conn->query("SELECT id FROM brands WHERE name = '{$brand['name']}'");
    if ($check->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO brands (name, description) VALUES (?, ?)");
        $stmt->bind_param("ss", $brand['name'], $brand['description']);
        $stmt->execute();
        echo "✓ Added brand: {$brand['name']}<br>";
    } else {
        echo "✓ Brand exists: {$brand['name']}<br>";
    }
}

// Step 3: Get category and brand IDs
$category = $conn->query("SELECT id FROM categories WHERE name = 'Luxury Watches'")->fetch_assoc();
$category_id = $category['id'];

$brand = $conn->query("SELECT id FROM brands WHERE name = 'POEDAGAR'")->fetch_assoc();
$brand_id = $brand['id'];

// Step 4: Add Sample Product
$image_path = 'images/watches/POEDAGAR-Top-Brand-Luxury-Mens-Watches-Luminous-Waterproof-Stainless-Steel-Watch-Men-Date-Calendar-Business-Quartz-Wristwatch_d069966a-9085-4912-889a-d205f02c51e3.672da074b006c70bf69bc2cf.avif';

$product_query = "INSERT INTO products (name, description, price, discount_price, category_id, brand_id, stock, color, strap_material, dial_size, water_resistance, warranty, rating, reviews_count, is_featured, is_new, is_bestseller) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$product_name = "POEDAGAR Luxury Men's Watch";
$description = "Experience the pinnacle of luxury with this exquisite POEDAGAR timepiece. Featuring a luminous dial, waterproof stainless steel construction, and a sophisticated date calendar function. This business quartz wristwatch combines elegance with precision engineering, making it the perfect accessory for the modern gentleman.";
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
    
    // Step 5: Add product image
    $image_query = "INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)";
    $stmt = $conn->prepare($image_query);
    $stmt->bind_param("is", $product_id, $image_path);
    
    if ($stmt->execute()) {
        echo "✓ Product image added successfully<br>";
    } else {
        echo "✗ Failed to add product image: " . $stmt->error . "<br>";
    }
    
    echo "<br><strong>✓ Setup Complete!</strong><br>";
    echo "<br>View the product at: <a href='../shop.php'>Shop Page</a><br>";
    echo "Manage products at: <a href='products.php'>Admin Products</a><br>";
    echo "<br>You can now add more products through the admin panel!";
} else {
    echo "✗ Failed to add product: " . $stmt->error . "<br>";
}
?>
