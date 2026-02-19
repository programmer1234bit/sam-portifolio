<?php
require_once 'config/config.php';

echo "=== Sam Tech Hub Permission System ===\n\n";

// Role hierarchy from portfolio.php
$roles = ['guest' => 0, 'user' => 1, 'admin' => 2];

echo "Role Hierarchy:\n";
foreach ($roles as $role => $level) {
    echo "- $role (Level $level)\n";
}

echo "\n=== Who Can Create Projects? ===\n";
echo "Required permission: 'user' role (Level 1 or higher)\n\n";

foreach ($roles as $role => $level) {
    $can_create = $level >= $roles['user'];
    echo "✅ $role: " . ($can_create ? "CAN CREATE projects" : "CANNOT CREATE projects") . "\n";
}

echo "\n=== Current Users in Database ===\n";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result = $conn->query("SELECT username, email, role FROM users ORDER BY role DESC, username");

while ($row = $result->fetch_assoc()) {
    $level = $roles[$row['role']] ?? 0;
    $can_create = $level >= $roles['user'];
    echo "- {$row['username']} ({$row['role']}) - " . ($can_create ? "✅ Can create" : "❌ Cannot create") . " projects\n";
}

$conn->close();

echo "\n=== Summary ===\n";
echo "🔹 Admin users: Can create projects (Level 2)\n";
echo "🔹 Regular users: Can create projects (Level 1) - DEFAULT for new signups\n";
echo "🔹 Guests: Cannot create projects (Level 0)\n";
echo "\n✅ YES - Non-admin users CAN create projects!\n";
echo "✅ New users automatically get 'user' role and can create projects immediately\n";
?>
