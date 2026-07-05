<?php
$page_title = 'Manage Reviews';
require_once '../includes/config.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

// Handle review status updates
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $review_id = (int)$_POST['review_id'];
    $action = $_POST['action'];
    
    if ($action == 'approve') {
        $conn->query("UPDATE reviews SET status = 'approved' WHERE id = $review_id");
    } elseif ($action == 'reject') {
        $conn->query("UPDATE reviews SET status = 'rejected' WHERE id = $review_id");
    } elseif ($action == 'delete') {
        $conn->query("DELETE FROM reviews WHERE id = $review_id");
    } elseif ($action == 'reply') {
        $reply = sanitize($_POST['reply']);
        $stmt = $conn->prepare("UPDATE reviews SET admin_reply = ? WHERE id = ?");
        $stmt->bind_param("si", $reply, $review_id);
        $stmt->execute();
    }
    
    redirect('reviews.php');
}

// Get all reviews with product and user info
$reviews = $conn->query("SELECT r.*, p.name as product_name, u.name as user_name 
                        FROM reviews r 
                        LEFT JOIN products p ON r.product_id = p.id
                        LEFT JOIN users u ON r.user_id = u.id
                        ORDER BY r.created_at DESC")->fetch_all(MYSQLI_ASSOC);

// Get pending count
$pending_count = $conn->query("SELECT COUNT(*) as count FROM reviews WHERE status = 'pending'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - Luxury Watch Store</title>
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
        
        .rating-stars {
            color: var(--gold);
        }
        
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }
        
        .status.pending {
            background-color: rgba(255, 152, 0, 0.1);
            color: var(--warning);
        }
        
        .status.approved {
            background-color: rgba(76, 175, 80, 0.1);
            color: var(--success);
        }
        
        .status.rejected {
            background-color: rgba(244, 67, 54, 0.1);
            color: var(--danger);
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
        
        .btn-success {
            background-color: var(--success);
            color: var(--white);
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: var(--white);
        }
        
        .btn-info {
            background-color: var(--info);
            color: var(--white);
        }
        
        .review-modal {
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
        
        .review-modal.active {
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
        
        .review-detail {
            margin-bottom: 20px;
        }
        
        .review-detail label {
            display: block;
            color: var(--gray);
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .review-detail span {
            font-weight: 500;
            color: var(--white);
        }
        
        .review-content {
            background-color: var(--bg-dark);
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            line-height: 1.6;
        }
        
        .admin-reply {
            background-color: rgba(212, 175, 55, 0.1);
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            border-left: 3px solid var(--gold);
        }
        
        .reply-form {
            margin-top: 20px;
        }
        
        .reply-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(212, 175, 55, 0.3);
            background-color: var(--bg-dark);
            color: var(--white);
            border-radius: 5px;
            font-family: var(--font-body);
            resize: vertical;
        }
        
        .reply-form textarea:focus {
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
            <li><a href="reviews.php" class="active"><i class="fas fa-star"></i> Reviews <?php if ($pending_count > 0): ?><span style="background: var(--danger); color: white; padding: 2px 8px; border-radius: 10px; font-size: 10px;"><?php echo $pending_count; ?></span><?php endif; ?></a></li>
            <li><a href="coupons.php"><i class="fas fa-tags"></i> Coupons</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Manage Reviews</h1>
        </div>
        
        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total Reviews</h3>
                <div class="value"><?php echo count($reviews); ?></div>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <div class="value"><?php echo $pending_count; ?></div>
            </div>
        </div>
        
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?php echo $review['id']; ?></td>
                        <td><?php echo $review['product_name'] ?? 'N/A'; ?></td>
                        <td><?php echo $review['user_name'] ?? 'Guest'; ?></td>
                        <td>
                            <span class="rating-stars">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="fas fa-star" style="color: <?php echo $i <= $review['rating'] ? 'var(--gold)' : 'var(--gray)'; ?>"></i>
                                <?php endfor; ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($review['created_at'])); ?></td>
                        <td><span class="status <?php echo $review['status']; ?>"><?php echo $review['status']; ?></span></td>
                        <td>
                            <div class="table-actions">
                                <button class="btn btn-info" onclick="viewReview(<?php echo $review['id']; ?>)">View</button>
                                <?php if ($review['status'] == 'pending'): ?>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                    <button type="submit" class="btn btn-success">Approve</button>
                                </form>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="reject">
                                    <input type="hidden" name="review_id" value="<?php echo $review['id']; ?>">
                                    <button type="submit" class="btn btn-danger">Reject</button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Review Detail Modal -->
    <div class="review-modal" id="reviewModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Review Details</h2>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div id="reviewDetailsContent">
                <!-- Review details will be loaded here -->
            </div>
        </div>
    </div>
    
    <script>
        function viewReview(reviewId) {
            const content = document.getElementById('reviewDetailsContent');
            content.innerHTML = '<p style="text-align: center; color: var(--gray);">Loading review details...</p>';
            document.getElementById('reviewModal').classList.add('active');
            
            const reviews = <?php echo json_encode($reviews); ?>;
            const review = reviews.find(r => r.id == reviewId);
            
            if (review) {
                let starsHtml = '';
                for(let i=1; i<=5; i++) {
                    starsHtml += `<i class="fas fa-star" style="color: ${i <= review.rating ? 'var(--gold)' : 'var(--gray)'}"></i>`;
                }
                
                let replyHtml = '';
                if (review.admin_reply) {
                    replyHtml = `
                        <div class="admin-reply">
                            <label>Admin Reply</label>
                            <p>${review.admin_reply}</p>
                        </div>
                    `;
                }
                
                content.innerHTML = `
                    <div class="review-detail">
                        <label>Product</label>
                        <span>${review.product_name || 'N/A'}</span>
                    </div>
                    <div class="review-detail">
                        <label>User</label>
                        <span>${review.user_name || 'Guest'}</span>
                    </div>
                    <div class="review-detail">
                        <label>Rating</label>
                        <span class="rating-stars">${starsHtml}</span>
                    </div>
                    <div class="review-detail">
                        <label>Date</label>
                        <span>${new Date(review.created_at).toLocaleString()}</span>
                    </div>
                    <div class="review-content">
                        <label>Review</label>
                        <p>${review.review || 'No review text'}</p>
                    </div>
                    ${replyHtml}
                    <form method="POST" class="reply-form">
                        <input type="hidden" name="action" value="reply">
                        <input type="hidden" name="review_id" value="${review.id}">
                        <div style="margin-top: 15px;">
                            <label style="display: block; margin-bottom: 8px;">Admin Reply</label>
                            <textarea name="reply" rows="3" placeholder="Write your reply..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success" style="margin-top: 10px;">Send Reply</button>
                    </form>
                `;
            } else {
                content.innerHTML = '<p style="text-align: center; color: var(--danger);">Review not found. ID: ' + reviewId + '</p>';
                console.log('Looking for review ID:', reviewId);
                console.log('Available reviews:', reviews);
            }
        }
        
        function closeModal() {
            document.getElementById('reviewModal').classList.remove('active');
        }
        
        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
        
        document.getElementById('reviewModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
