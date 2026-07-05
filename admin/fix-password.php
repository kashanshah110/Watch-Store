<?php
require_once '../includes/config.php';

// Generate the correct password hash for "admin123"
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

echo "Generated hash for 'admin123': " . $hashed_password . "\n\n";

// Update the admin password in the database
$update_query = "UPDATE admin SET password = ? WHERE username = 'admin'";
$stmt = $conn->prepare($update_query);
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "✓ Admin password updated successfully!\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "\nYou can now login at: http://localhost/watches/admin/login.php";
} else {
    echo "✗ Failed to update password: " . $stmt->error;
}
?>
