<?php
// Test the login flow
session_start();

echo "=== Current Session Status ===\n";
echo "User ID: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "Username: " . ($_SESSION['username'] ?? 'NOT SET') . "\n";
echo "Role: " . ($_SESSION['role'] ?? 'NOT SET') . "\n";

if ($_SESSION['user_id']) {
    echo "\n=== User is logged in ===\n";
    echo "You should be able to see and create projects.\n";
    echo "Try accessing: portfolio.php?action=projects\n";
    echo "Try creating: portfolio.php?action=create_project\n";
} else {
    echo "\n=== User is NOT logged in ===\n";
    echo "You need to login first.\n";
    echo "Login credentials:\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "Go to: login.php\n";
}

echo "\n=== Database Projects ===\n";
require_once 'config/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result = $conn->query("SELECT id, title, author_id FROM projects");
echo "Total projects: " . $result->num_rows . "\n";
while ($row = $result->fetch_assoc()) {
    echo "- Project ID: " . $row['id'] . ", Title: " . $row['title'] . ", Author: " . $row['author_id'] . "\n";
}
$conn->close();
?>
