<?php
require_once 'config/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

echo "=== USERS ===\n";
$res = $conn->query("SELECT id, username, role FROM users");
while ($row = $res->fetch_assoc()) {
    print_r($row);
}

echo "\n=== PROJECTS ===\n";
$res = $conn->query("SELECT id, title, author_id, created_at FROM projects ORDER BY created_at DESC");
while ($row = $res->fetch_assoc()) {
    print_r($row);
}

$conn->close();
?>