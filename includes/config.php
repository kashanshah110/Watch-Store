<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'watchstore');

// Site Configuration
define('SITE_NAME', 'SK watches');
define('SITE_URL', 'http://localhost/watches');
define('ADMIN_EMAIL', 'info@luxurywatch.pk');
define('SITE_PHONE', '03295782050');
define('SITE_ADDRESS', 'dhok ahemd shah post office mujhid gangal tehsil and district rawalpindi');
define('SHIPPING_COST', 200);
define('TAX_RATE', 3);
define('CURRENCY', 'PKR');

// Create database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Start session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper functions
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function format_price($price) {
    return 'PKR' . number_format($price, 2);
}

function generate_order_number() {
    return 'ORD-' . strtoupper(uniqid());
}

function send_email($to, $subject, $message) {
    $headers = "From: " . ADMIN_EMAIL . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    return mail($to, $subject, $message, $headers);
}
?>