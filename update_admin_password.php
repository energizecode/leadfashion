<?php
require_once 'config.php';
require_once 'includes/db.php';

// Update admin password to 'admin123'
$new_hash = password_hash('admin123', PASSWORD_DEFAULT);

$sql = "UPDATE admin_users SET password = ? WHERE username = 'admin'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $new_hash);

if ($stmt->execute()) {
    echo "Admin password updated successfully to 'admin123'" . PHP_EOL;
} else {
    echo "Error updating password: " . $conn->error . PHP_EOL;
}
?>