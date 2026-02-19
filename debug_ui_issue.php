<?php
// Debug why projects aren't showing in UI despite being created
require_once 'config/config.php';

echo "=== DEBUGGING UI DISPLAY ISSUE ===\n\n";

// Simulate the exact same flow as the web interface
session_start();
$_SESSION['user_id'] = 1; // Admin user
$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';

echo "1. SESSION STATUS:\n";
echo "   - Logged in: " . (isset($_SESSION['user_id']) ? "YES" : "NO") . "\n";
echo "   - User ID: " . $_SESSION['user_id'] . "\n";
echo "   - Username: " . $_SESSION['username'] . "\n\n";

echo "2. DATABASE PROJECTS:\n";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result = $conn->query("SELECT id, title, author_id FROM projects ORDER BY created_at DESC");

while ($row = $result->fetch_assoc()) {
    $is_mine = $row['author_id'] == $_SESSION['user_id'] ? "YES" : "NO";
    echo "   - ID: {$row['id']}, Title: {$row['title']}, Mine: $is_mine\n";
}

echo "\n3. TESTING get_user_projects FUNCTION:\n";

// Include portfolio.php to get the function
include_once 'portfolio.php';

// Test the exact same call as projects_list.php
$projects = get_user_projects($_SESSION['user_id'], 12, 0);

echo "   - Function returned: " . count($projects) . " projects\n";

if (empty($projects)) {
    echo "   - ❌ EMPTY RESULT - This is the problem!\n";
} else {
    echo "   - ✅ Projects found:\n";
    foreach ($projects as $project) {
        echo "     * {$project['title']}\n";
    }
}

echo "\n4. TESTING SQL QUERY DIRECTLY:\n";

// Test the exact query that get_user_projects uses
$stmt = $conn->prepare("
    SELECT p.*, u.username as author_name 
    FROM projects p 
    JOIN users u ON p.author_id = u.id 
    WHERE p.author_id = ? 
    ORDER BY p.created_at DESC 
    LIMIT 12 OFFSET 0
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$direct_result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

echo "   - Direct query returned: " . count($direct_result) . " projects\n";

if (empty($direct_result)) {
    echo "   - ❌ DIRECT QUERY ALSO EMPTY\n";
} else {
    echo "   - ✅ Direct query found:\n";
    foreach ($direct_result as $project) {
        echo "     * {$project['title']}\n";
    }
}

$conn->close();

echo "\n=== DIAGNOSIS ===\n";
echo "If get_user_projects() returns empty but direct query works:\n";
echo "→ Problem is in the function itself\n\n";

echo "If both return empty:\n";
echo "→ Problem is with user_id or session\n\n";

echo "If both return results:\n";
echo "→ Problem is in the UI display logic\n\n";

echo "=== NEXT STEPS ===\n";
echo "1. Test this script to see where the issue is\n";
echo "2. Check browser console for JavaScript errors\n";
echo "3. View page source to see if projects are in HTML but hidden\n";
echo "4. Check CSS display properties\n";
?>
