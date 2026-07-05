<?php
$page_title = 'Site Settings';
require_once '../includes/config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$success = '';
$error = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $site_name = isset($_POST['site_name']) ? sanitize($_POST['site_name']) : SITE_NAME;
    $site_email = isset($_POST['site_email']) ? sanitize($_POST['site_email']) : ADMIN_EMAIL;
    $site_phone = isset($_POST['site_phone']) ? sanitize($_POST['site_phone']) : (defined('SITE_PHONE') ? SITE_PHONE : '');
    $site_address = isset($_POST['site_address']) ? sanitize($_POST['site_address']) : (defined('SITE_ADDRESS') ? SITE_ADDRESS : '');
    $shipping_cost = isset($_POST['shipping_cost']) ? (float)$_POST['shipping_cost'] : (defined('SHIPPING_COST') ? SHIPPING_COST : 500);
    $tax_rate = isset($_POST['tax_rate']) ? (float)$_POST['tax_rate'] : (defined('TAX_RATE') ? TAX_RATE : 5);
    $currency = 'PKR'; // Fixed to PKR
    
    // Update config file (simplified - in production, use database)
    $config_content = "<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'watchstore');

// Site Configuration
define('SITE_NAME', '$site_name');
define('SITE_URL', 'http://localhost/watches');
define('ADMIN_EMAIL', '$site_email');
define('SITE_PHONE', '$site_phone');
define('SITE_ADDRESS', '$site_address');
define('SHIPPING_COST', $shipping_cost);
define('TAX_RATE', $tax_rate);
define('CURRENCY', '$currency');

// Create database connection
\$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (\$conn->connect_error) {
    die(\"Connection failed: \" . \$conn->connect_error);
}

// Set charset
\$conn->set_charset(\"utf8mb4\");

// Start session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper functions
function sanitize(\$data) {
    global \$conn;
    return mysqli_real_escape_string(\$conn, htmlspecialchars(trim(\$data)));
}

function redirect(\$url) {
    header(\"Location: \$url\");
    exit();
}

function is_logged_in() {
    return isset(\$_SESSION['user_id']);
}

function is_admin_logged_in() {
    return isset(\$_SESSION['admin_id']);
}

function get_user_id() {
    return \$_SESSION['user_id'] ?? null;
}

function format_price(\$price) {
    return '$currency' . number_format(\$price, 2);
}

function generate_order_number() {
    return 'ORD-' . strtoupper(uniqid());
}

function send_email(\$to, \$subject, \$message) {
    \$headers = \"From: \" . ADMIN_EMAIL . \"\\r\\n\";
    \$headers .= \"Content-Type: text/html; charset=UTF-8\\r\\n\";
    return mail(\$to, \$subject, \$message, \$headers);
}
?>";
    
    if (file_put_contents('../includes/config.php', $config_content)) {
        $success = 'Settings updated successfully!';
    } else {
        $error = 'Failed to update settings. Please check file permissions.';
    }
}

// Get current settings
$current_settings = [
    'site_name' => SITE_NAME,
    'site_email' => ADMIN_EMAIL,
    'site_phone' => defined('SITE_PHONE') ? SITE_PHONE : '',
    'site_address' => defined('SITE_ADDRESS') ? SITE_ADDRESS : '',
    'shipping_cost' => defined('SHIPPING_COST') ? SHIPPING_COST : 15,
    'tax_rate' => defined('TAX_RATE') ? TAX_RATE : 10,
    'currency' => defined('CURRENCY') ? CURRENCY : '$'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Luxury Watch Store</title>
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
        
        .card {
            background-color: var(--bg-card);
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .card h2 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--white);
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success);
            border: 1px solid var(--success);
        }
        
        .alert-error {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger);
            border: 1px solid var(--danger);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--gray);
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            background-color: var(--bg-dark);
            color: var(--white);
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--gold);
        }
        
        .btn {
            padding: 12px 24px;
            background-color: var(--gold);
            color: var(--bg-dark);
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background-color: #FFD700;
        }
        
        .settings-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        
        .info-item {
            background-color: var(--bg-dark);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .info-item label {
            display: block;
            color: var(--gray);
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .info-item span {
            font-weight: 500;
            color: var(--white);
            font-size: 16px;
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
            <li><a href="products.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="messages.php"><i class="fas fa-envelope"></i> Messages</a></li>
            <li><a href="reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
            <li><a href="coupons.php"><i class="fas fa-tags"></i> Coupons</a></li>
            <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Site Settings</h1>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="settings-grid">
            <div class="card">
                <h2><i class="fas fa-info-circle"></i> General Settings</h2>
                <form action="settings.php" method="POST">
                    <div class="form-group">
                        <label for="site_name">Site Name</label>
                        <input type="text" id="site_name" name="site_name" value="<?php echo $current_settings['site_name']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="site_email">Admin Email</label>
                        <input type="email" id="site_email" name="site_email" value="<?php echo $current_settings['site_email']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="site_phone">Site Phone</label>
                        <input type="tel" id="site_phone" name="site_phone" value="<?php echo $current_settings['site_phone']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="site_address">Site Address</label>
                        <input type="text" id="site_address" name="site_address" value="<?php echo $current_settings['site_address']; ?>">
                    </div>
                    
                    <button type="submit" class="btn">Save Settings</button>
                </form>
            </div>
            
            <div class="card">
                <h2><i class="fas fa-dollar-sign"></i> Payment & Shipping</h2>
                <form action="settings.php" method="POST">
                    <div class="form-group">
                        <label for="shipping_cost">Default Shipping Cost</label>
                        <input type="number" id="shipping_cost" name="shipping_cost" step="0.01" value="<?php echo $current_settings['shipping_cost']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tax_rate">Tax Rate (%)</label>
                        <input type="number" id="tax_rate" name="tax_rate" step="0.01" value="<?php echo $current_settings['tax_rate']; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="currency">Currency</label>
                        <input type="text" id="currency" name="currency" value="PKR" readonly style="background-color: rgba(255,255,255,0.1); cursor: not-allowed;">
                        <small style="color: var(--gray);">Currency is fixed to PKR for Pakistan</small>
                    </div>
                    
                    <button type="submit" class="btn">Save Settings</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <h2><i class="fas fa-server"></i> System Information</h2>
            <div class="settings-grid">
                <div>
                    <div class="info-item">
                        <label>PHP Version</label>
                        <span><?php echo phpversion(); ?></span>
                    </div>
                    <div class="info-item">
                        <label>MySQL Version</label>
                        <span><?php echo $conn->server_info; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Server Time</label>
                        <span><?php echo date('Y-m-d H:i:s'); ?></span>
                    </div>
                </div>
                <div>
                    <div class="info-item">
                        <label>Database Host</label>
                        <span><?php echo DB_HOST; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Database Name</label>
                        <span><?php echo DB_NAME; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Site URL</label>
                        <span><?php echo SITE_URL; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
