<?php
require_once 'config/db.php';

// Check if admin already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'admin' LIMIT 1");
$stmt->execute();
if($stmt->fetch()) {
    die("Admin user already exists. Delete this file for security.");
}

// Create admin user
$name = "Administrator";
$email = "admin@example.com";
$password = "admin123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')");
if($stmt->execute([$name, $email, $hashed_password])) {
    echo "Admin user created successfully!<br>";
    echo "Email: admin@example.com<br>";
    echo "Password: admin123<br>";
    echo "<strong>Please delete this file (admin_create.php) after use for security.</strong>";
} else {
    echo "Failed to create admin user.";
}
?>