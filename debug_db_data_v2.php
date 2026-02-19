<?php
require_once 'config/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "--- USERS ---\n";
$res = $conn->query("SELECT id, username, email, role FROM users");
while ($row = $res->fetch_assoc()) {
    echo "ID: {$row['id']} | Username: {$row['username']} | Role: {$row['role']}\n";
}

echo "\n--- PROJECTS ---\n";
$res = $conn->query("SELECT id, title, author_id, published, created_at FROM projects");
while ($row = $res->fetch_assoc()) {
    echo "ID: {$row['id']} | Title: {$row['title']} | Author: {$row['author_id']} | Pub: {$row['published']} | At: {$row['created_at']}\n";
}

$conn->close();
?>