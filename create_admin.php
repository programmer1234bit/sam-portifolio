<?php
require_once 'config/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$check = $conn->query("SELECT * FROM users WHERE username = 'admin'");
if ($check->num_rows === 0) {
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $admin_user, $admin_email, $password, $admin_role);
    
    $admin_user = "admin";
    $admin_email = "admin@test.com";
    $admin_role = "admin";
    
    $stmt->execute();
    echo "✅ Admin user created successfully!\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "Role: admin\n";
} else {
    echo "✅ Admin user already exists\n";
    $user = $check->fetch_assoc();
    echo "Username: " . $user['username'] . "\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Role: " . $user['role'] . "\n";
}

$conn->close();
?>
