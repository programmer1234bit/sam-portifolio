<?php
require_once 'config/config.php';
require_once 'portfolio.php';

echo "=== DEBUG get_user_projects ===\n";

$uid = 2; // Admin
echo "Testing for UID: $uid\n";

$projects = get_user_projects($uid, 5, 0);
echo "Result count: " . count($projects) . "\n";

if (!empty($projects)) {
    foreach ($projects as $p) {
        echo "- ID: {$p['id']}, Title: {$p['title']}, Author: {$p['author_id']}, Name: {$p['author_name']}\n";
    }
} else {
    echo "❌ Function returned empty array.\n";

    // Test JOIN manually
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $res = $conn->query("SELECT p.*, u.username as author_name FROM projects p JOIN users u ON p.author_id = u.id WHERE p.author_id = $uid");
    echo "Manual JOIN count: " . $res->num_rows . "\n";
    if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            echo "  - Manual Match: {$row['title']}\n";
        }
    }
}
?>