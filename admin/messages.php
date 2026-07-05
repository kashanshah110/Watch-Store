<?php
$page_title = 'Manage Messages';
require_once '../includes/config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Handle message status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $message_id = (int)$_POST['message_id'];
    $action = $_POST['action'];
    
    if ($action == 'mark_read') {
        $conn->query("UPDATE contact_messages SET status = 'read' WHERE id = $message_id");
    } elseif ($action == 'mark_replied') {
        $conn->query("UPDATE contact_messages SET status = 'replied' WHERE id = $message_id");
    } elseif ($action == 'delete') {
        $conn->query("DELETE FROM contact_messages WHERE id = $message_id");
    }
    
    redirect('messages.php');
}

// Get all messages
$messages = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Get unread count
$unread_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Messages - Luxury Watch Store</title>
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
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: var(--bg-card);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 10px;
        }
        
        .stat-card .value {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 32px;
            color: var(--gold);
        }
        
        .card {
            background-color: var(--bg-card);
            padding: 25px;
            border-radius: 10px;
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
        
        .status.unread {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger);
        }
        
        .status.read {
            background-color: rgba(33, 150, 243, 0.1);
            color: var(--info);
        }
        
        .status.replied {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }
        
        .table-actions {
            display: flex;
            gap: 8px;
        }
        
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-info {
            background-color: var(--info);
            color: var(--white);
        }
        
        .btn-success {
            background-color: var(--success);
            color: var(--white);
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }
        
        .message-modal {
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
        
        .message-modal.active {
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
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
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
        
        .message-detail {
            margin-bottom: 20px;
        }
        
        .message-detail label {
            display: block;
            color: var(--gray);
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .message-detail span {
            font-weight: 500;
            color: var(--white);
        }
        
        .message-content {
            background-color: var(--bg-dark);
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            line-height: 1.6;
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
            <li><a href="messages.php" class="active"><i class="fas fa-envelope"></i> Messages <?php if ($unread_count > 0): ?><span style="background: var(--danger); color: white; padding: 2px 8px; border-radius: 10px; font-size: 10px;"><?php echo $unread_count; ?></span><?php endif; ?></a></li>
            <li><a href="reviews.php"><i class="fas fa-star"></i> Reviews</a></li>
            <li><a href="coupons.php"><i class="fas fa-tags"></i> Coupons</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Manage Messages</h1>
        </div>
        
        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total Messages</h3>
                <div class="value"><?php echo count($messages); ?></div>
            </div>
            <div class="stat-card">
                <h3>Unread</h3>
                <div class="value"><?php echo $unread_count; ?></div>
            </div>
        </div>
        
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $message): ?>
                    <tr>
                        <td><?php echo $message['id']; ?></td>
                        <td><?php echo $message['name']; ?></td>
                        <td><?php echo $message['email']; ?></td>
                        <td><?php echo substr($message['subject'], 0, 30) . '...'; ?></td>
                        <td><?php echo date('M d, Y', strtotime($message['created_at'])); ?></td>
                        <td><span class="status <?php echo $message['status']; ?>"><?php echo $message['status']; ?></span></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-info" onclick="viewMessage(<?php echo $message['id']; ?>)">View</button>
                                <?php if ($message['status'] == 'unread'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="mark_read">
                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                    <button type="submit" class="btn btn-success">Read</button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Message Detail Modal -->
    <div class="message-modal" id="messageModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Message Details</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div id="messageDetailsContent">
                <!-- Message details will be loaded here -->
            </div>
        </div>
    </div>
    
    <script>
        function viewMessage(messageId) {
            const content = document.getElementById('messageDetailsContent');
            content.innerHTML = '<p style="text-align: center; color: var(--gray);">Loading message details...</p>';
            document.getElementById('messageModal').classList.add('active');
            
            // Find message data (in production, fetch via AJAX)
            const messages = <?php echo json_encode($messages); ?>;
            const message = messages.find(m => m.id === messageId);
            
            if (message) {
                content.innerHTML = `
                    <div class="message-detail">
                        <label>Name</label>
                        <span>${message.name}</span>
                    </div>
                    <div class="message-detail">
                        <label>Email</label>
                        <span>${message.email}</span>
                    </div>
                    <div class="message-detail">
                        <label>Phone</label>
                        <span>${message.phone || 'N/A'}</span>
                    </div>
                    <div class="message-detail">
                        <label>Subject</label>
                        <span>${message.subject}</span>
                    </div>
                    <div class="message-detail">
                        <label>Date</label>
                        <span>${new Date(message.created_at).toLocaleString()}</span>
                    </div>
                    <div class="message-content">
                        <label>Message</label>
                        <p>${message.message}</p>
                    </div>
                `;
            }
        }
        
        function closeModal() {
            document.getElementById('messageModal').classList.remove('active');
        }
        
        document.getElementById('messageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
