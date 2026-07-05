<?php
$page_title = 'Manage Coupons';
require_once '../includes/config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Handle coupon operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action == 'add' || $action == 'edit') {
        $code = strtoupper(sanitize($_POST['code']));
        $discount_type = sanitize($_POST['discount_type']);
        $discount_value = (float)$_POST['discount_value'];
        $min_purchase = (float)$_POST['min_purchase'];
        $max_discount = !empty($_POST['max_discount']) ? (float)$_POST['max_discount'] : null;
        $usage_limit = !empty($_POST['usage_limit']) ? (int)$_POST['usage_limit'] : null;
        $start_date = sanitize($_POST['start_date']);
        $end_date = sanitize($_POST['end_date']);
        $status = sanitize($_POST['status']);
        
        if ($action == 'add') {
            $query = "INSERT INTO coupons (code, discount_type, discount_value, min_purchase, max_discount, usage_limit, start_date, end_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssddissss", $code, $discount_type, $discount_value, $min_purchase, $max_discount, $usage_limit, $start_date, $end_date, $status);
            $stmt->execute();
        } elseif ($action == 'edit') {
            $coupon_id = (int)$_POST['coupon_id'];
            $query = "UPDATE coupons SET code=?, discount_type=?, discount_value=?, min_purchase=?, max_discount=?, usage_limit=?, start_date=?, end_date=?, status=? WHERE id=?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssddissssi", $code, $discount_type, $discount_value, $min_purchase, $max_discount, $usage_limit, $start_date, $end_date, $status, $coupon_id);
            $stmt->execute();
        }
        
        redirect('coupons.php');
    } elseif ($action == 'delete') {
        $coupon_id = (int)$_POST['coupon_id'];
        $conn->query("DELETE FROM coupons WHERE id = $coupon_id");
        redirect('coupons.php');
    }
}

// Get all coupons
$coupons = $conn->query("SELECT * FROM coupons ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Coupons - Luxury Watch Store</title>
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
            --warning: #FF9800;
            --info: #2196F3;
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
        
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .status.active {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }
        
        .status.inactive {
            background-color: rgba(158, 158, 158, 0.1);
            color: var(--gray);
        }
        
        .status.expired {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger);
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
        .form-group select {
            width: 100%;
            padding: 10px 15px;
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
            <li><a href="coupons.php" class="active"><i class="fas fa-tags"></i> Coupons</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Manage Coupons</h1>
            <button class="btn" onclick="openModal()">
                <i class="fas fa-plus"></i> Add Coupon
            </button>
        </div>
        
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Value</th>
                        <th>Min Purchase</th>
                        <th>Usage</th>
                        <th>Valid Until</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($coupons as $coupon): ?>
                    <tr>
                        <td><strong><?php echo $coupon['code']; ?></strong></td>
                        <td><?php echo ucfirst($coupon['discount_type']); ?></td>
                        <td><?php echo $coupon['discount_type'] == 'percentage' ? $coupon['discount_value'] . '%' : '$' . $coupon['discount_value']; ?></td>
                        <td>$<?php echo number_format($coupon['min_purchase'], 2); ?></td>
                        <td><?php echo $coupon['used_count'] . '/' . ($coupon['usage_limit'] ?: '∞'); ?></td>
                        <td><?php echo date('M d, Y', strtotime($coupon['end_date'])); ?></td>
                        <td><span class="status <?php echo $coupon['status']; ?>"><?php echo $coupon['status']; ?></span></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-sm" onclick="editCoupon(<?php echo $coupon['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteCoupon(<?php echo $coupon['id']; ?>)">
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
    
    <!-- Add/Edit Coupon Modal -->
    <div class="modal" id="couponModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add Coupon</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <form action="coupons.php" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="coupon_id" id="couponId">
                
                <div class="form-group">
                    <label for="code">Coupon Code</label>
                    <input type="text" id="code" name="code" placeholder="e.g., SAVE20" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="discount_type">Discount Type</label>
                        <select id="discount_type" name="discount_type">
                            <option value="percentage">Percentage</option>
                            <option value="fixed">Fixed Amount</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="discount_value">Discount Value</label>
                        <input type="number" id="discount_value" name="discount_value" step="0.01" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="min_purchase">Minimum Purchase</label>
                        <input type="number" id="min_purchase" name="min_purchase" step="0.01" value="0">
                    </div>
                    <div class="form-group">
                        <label for="max_discount">Maximum Discount</label>
                        <input type="number" id="max_discount" name="max_discount" step="0.01" placeholder="Optional">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="usage_limit">Usage Limit</label>
                        <input type="number" id="usage_limit" name="usage_limit" placeholder="Optional">
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" id="end_date" name="end_date" required>
                    </div>
                </div>
                
                <button type="submit" class="btn">Save Coupon</button>
            </form>
        </div>
    </div>
    
    <script>
        function openModal() {
            document.getElementById('couponModal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Add Coupon';
            document.getElementById('formAction').value = 'add';
            document.getElementById('couponId').value = '';
        }
        
        function closeModal() {
            document.getElementById('couponModal').classList.remove('active');
        }
        
        function editCoupon(id) {
            document.getElementById('couponModal').classList.add('active');
            document.getElementById('modalTitle').textContent = 'Edit Coupon';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('couponId').value = id;
            // Load coupon data (simplified - in production, fetch via AJAX)
        }
        
        function deleteCoupon(id) {
            if (confirm('Are you sure you want to delete this coupon?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="coupon_id" value="' + id + '">';
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        document.getElementById('couponModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
