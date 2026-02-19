<?php
// Debug session and user ID issues
session_start();

echo "=== SESSION DEBUG ===\n";
echo "Session ID: " . session_id() . "\n";
echo "Session data: " . print_r($_SESSION, true) . "\n\n";

echo "=== USER ID ANALYSIS ===\n";
echo "Current user_id: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "Current username: " . ($_SESSION['username'] ?? 'NOT SET') . "\n";
echo "Current role: " . ($_SESSION['role'] ?? 'NOT SET') . "\n\n";

require_once 'config/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

echo "=== ALL PROJECTS IN DATABASE ===\n";
$result = $conn->query("SELECT id, title, author_id FROM projects ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    $owner = $row['author_id'] == ($_SESSION['user_id'] ?? -1) ? "YOUR PROJECT" : "NOT YOURS";
    echo "ID: {$row['id']}, Title: {$row['title']}, Author: {$row['author_id']} - $owner\n";
}

echo "\n=== PROJECTS YOU SHOULD SEE ===\n";
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT id, title FROM projects WHERE author_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo "❌ You have 0 projects in the database\n";
        echo "This means your projects are either:\n";
        echo "1. Not being saved with your user_id\n";
        echo "2. Being saved with a different user_id\n";
        echo "3. Not being saved at all (despite success message)\n";
    } else {
        echo "✅ You should see these projects:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- {$row['title']}\n";
        }
    }
} else {
    echo "❌ You are not logged in - no user_id set\n";
}

$conn->close();

echo "\n=== THE PROBLEM ===\n";
echo "The success message appears because save_project() returns true\n";
echo "But projects don't show because get_user_projects() filters by YOUR user_id\n";
echo "If projects are saved with wrong user_id, you won't see them\n";
?>
