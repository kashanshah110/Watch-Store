<?php
require_once '../includes/config.php';

// Check if admin is logged in
if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Insert category if not exists
$category_check = $conn->query("SELECT id FROM categories WHERE name = 'Luxury Watches'");
if ($category_check->num_rows == 0) {
    $conn->query("INSERT INTO categories (name, description) VALUES ('Luxury Watches', 'Premium luxury timepieces for discerning collectors')");
    $category_id = $conn->insert_id;
} else {
    $category_id = $category_check->fetch_assoc()['id'];
}

// Insert brand if not exists
$brand_check = $conn->query("SELECT id FROM brands WHERE name = 'POEDAGAR'");
if ($brand_check->num_rows == 0) {
    $conn->query("INSERT INTO brands (name, description) VALUES ('POEDAGAR', 'Premium watch brand known for luxury timepieces')");
    $brand_id = $conn->insert_id;
} else {
    $brand_id = $brand_check->fetch_assoc()['id'];
}

// Insert product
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
    
    // Insert product image
    $image_query = "INSERT INTO product_images (product_id, image_path, is_primary) VALUES (?, ?, 1)";
    $stmt = $conn->prepare($image_query);
    $stmt->bind_param("is", $product_id, $image_path);
    $stmt->execute();
    
    echo "✓ Sample product added successfully!\n";
    echo "Product ID: $product_id\n";
    echo "Product Name: $product_name\n";
    echo "Price: $" . number_format($price, 2) . "\n";
    echo "Discount Price: $" . number_format($discount_price, 2) . "\n";
    echo "\nYou can now view the product at: http://localhost/watches/shop.php or http://localhost/watches/admin/products.php";
} else {
    echo "✗ Failed to add product: " . $stmt->error;
}
?>
