<?php
session_start();
require_once 'config/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

echo "<h1>Session Diagnostic</h1>";
echo "<pre>";
echo "Current Session Data:\n";
print_r($_SESSION);

if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    echo "\nYour User ID: $uid\n";

    $res = $conn->query("SELECT * FROM users WHERE id = $uid");
    $user = $res->fetch_assoc();
    echo "DB User Data:\n";
    print_r($user);

    echo "\nProjects owned by you (author_id = $uid):\n";
    $res = $conn->query("SELECT id, title, author_id FROM projects WHERE author_id = $uid");
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            echo "- ID: {$row['id']}, Title: {$row['title']}\n";
        }
    } else {
        echo "❌ No projects found for your ID.\n";
    }
} else {
    echo "❌ You are not logged in!\n";
}

echo "\nTotal projects in DB:\n";
$res = $conn->query("SELECT count(*) as total FROM projects");
$row = $res->fetch_assoc();
echo "Count: " . $row['total'] . "\n";

echo "</pre>";
?>