<?php
// Simple test to verify portfolio system is working
session_start();
require_once 'config/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h3>🔧 Testing Portfolio System...</h3>";

// Test database connection
echo "✅ Database connection successful<br>";

// Test if tables exist
$tables = ['users', 'projects', 'case_studies', 'services', 'testimonials'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "✅ Table '$table' exists<br>";
    } else {
        echo "❌ Table '$table' missing<br>";
    }
}

// Test if admin user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = 'admin'");
$stmt->execute();
if ($stmt->get_result()->num_rows > 0) {
    echo "✅ Admin user exists<br>";
} else {
    echo "❌ Admin user missing<br>";
}

echo "<br><h3>🎉 Portfolio System Test Complete!</h3>";
echo "<p><a href='index.php'>Go to Home Page</a></p>";
echo "<p><a href='portfolio.php'>Go to Portfolio Dashboard</a></p>";

$conn->close();
?>
