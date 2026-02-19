<?php
require_once 'config/config.php';

echo "=== SAM TECH HUB - PROJECT CREATION PERMISSIONS ===\n\n";

echo "📋 ROLE HIERARCHY:\n";
echo "1. Guest (Level 0) - Not logged in\n";
echo "2. User (Level 1) - Regular registered user\n";
echo "3. Admin (Level 2) - Administrator\n\n";

echo "🔐 PROJECT CREATION RULES:\n";
echo "✅ REQUIRED: 'user' role or higher (Level 1+)\n";
echo "✅ REGULAR USERS: CAN create projects\n";
echo "✅ ADMIN USERS: CAN create projects\n";
echo "❌ GUESTS: CANNOT create projects\n\n";

echo "👥 CURRENT USERS:\n";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result = $conn->query("SELECT username, role FROM users ORDER BY role DESC");

while ($row = $result->fetch_assoc()) {
    $can_create = $row['role'] !== 'guest';
    echo "- {$row['username']} ({$row['role']}): " . ($can_create ? "✅ CAN create projects" : "❌ CANNOT create projects") . "\n";
}

$conn->close();

echo "\n🎯 ANSWER TO YOUR QUESTION:\n";
echo "YES! Non-admin users CAN create projects.\n";
echo "New users automatically get 'user' role and can immediately:\n";
echo "• Create new projects\n";
echo "• Edit their own projects\n";
echo "• Delete their own projects\n";
echo "• Create case studies\n";
echo "• Create services\n\n";

echo "🔒 SECURITY NOTES:\n";
echo "• Users can only edit/delete THEIR OWN projects (author_id check)\n";
echo "• Cannot access other users' content\n";
echo "• Must be logged in to access portfolio features\n";
?>
