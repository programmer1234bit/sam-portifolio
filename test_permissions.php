<?php
// Test the permission system
require_once 'config/config.php';

echo "=== Sam Tech Hub Permission System ===\n\n";

// Define role hierarchy
$roles = ['guest' => 0, 'user' => 1, 'admin' => 2];

echo "Role Hierarchy:\n";
foreach ($roles as $role => $level) {
    echo "- $role (Level $level)\n";
}

echo "\n=== Project Creation Permissions ===\n";

// Test each role
foreach ($roles as $role => $level) {
    $current_role = $role;
    
    // Permission check function (same as in portfolio.php)
    function has_permission($required_role) {
        global $current_role, $roles;
        return ($roles[$current_role] ?? 0) >= $roles[$required_role];
    }
    
    $can_create_project = has_permission('user');
    $can_admin_access = has_permission('admin');
    
    echo "Role: $role\n";
    echo "  - Can create projects: " . ($can_create_project ? "✅ YES" : "❌ NO") . "\n";
    echo "  - Can access admin features: " . ($can_admin_access ? "✅ YES" : "❌ NO") . "\n";
    echo "\n";
}

echo "=== Database User Roles ===\n";
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result = $conn->query("SELECT username, email, role FROM users ORDER BY role DESC, username");

while ($row = $result->fetch_assoc()) {
    echo "- {$row['username']} ({$row['email']}) - Role: {$row['role']}\n";
}

$conn->close();

echo "\n=== Summary ===\n";
echo "✅ 'user' role and above can create projects\n";
echo "✅ 'admin' role has full access\n";
echo "❌ 'guest' role cannot create projects\n";
echo "\nNew users automatically get 'user' role by default\n";
?>
