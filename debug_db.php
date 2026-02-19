<?php
require_once 'config/config.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database: " . DB_NAME . PHP_EOL;
echo "Tables: " . PHP_EOL;
$result = $conn->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    echo "  - " . $row[0] . PHP_EOL;
}

echo PHP_EOL . "Projects table exists: ";
$check = $conn->query("DESCRIBE projects");
echo $check ? "YES" : "NO";
echo PHP_EOL;

echo "Projects count: ";
$count = $conn->query("SELECT COUNT(*) FROM projects");
echo $count->fetch_row()[0];
echo PHP_EOL;

// Check if user is logged in
session_start();
echo "Current user ID: " . ($_SESSION['user_id'] ?? 'NOT LOGGED IN') . PHP_EOL;
echo "User role: " . ($_SESSION['role'] ?? 'NONE') . PHP_EOL;

$conn->close();
?>
