<?php
$page_title = 'Newsletter';
require_once 'includes/config.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    
    if (empty($email)) {
        $error = 'Please enter your email address';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        // Check if email already exists
        $check_query = "SELECT id FROM newsletter WHERE email = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'This email is already subscribed to our newsletter';
        } else {
            // Insert new subscriber
            $insert_query = "INSERT INTO newsletter (email) VALUES (?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("s", $email);
            
            if ($stmt->execute()) {
                $success = 'Thank you for subscribing to our newsletter!';
            } else {
                $error = 'Failed to subscribe. Please try again.';
            }
        }
    }
    
    // If it's an AJAX request, return JSON
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        if ($error) {
            echo json_encode(['success' => false, 'message' => $error]);
        } else {
            echo json_encode(['success' => true, 'message' => $success]);
        }
        exit;
    }
}

// Redirect back to home page if not AJAX
redirect('index.php');
?>
