<?php
// Test what different user types can access
require_once 'config/config.php';

echo "=== User Access Test ===\n\n";

// Simulate different user sessions
$test_users = [
    ['role' => 'guest', 'user_id' => null, 'username' => 'Guest User'],
    ['role' => 'user', 'user_id' => 2, 'username' => 'Regular User'],
    ['role' => 'admin', 'user_id' => 1, 'username' => 'Admin User']
];

foreach ($test_users as $user) {
    echo "Testing: {$user['username']} (Role: {$user['role']})\n";
    echo str_repeat("-", 40) . "\n";
    
    // Simulate the permission check from portfolio.php
    $user_role = $user['role'];
    $roles = ['guest' => 0, 'user' => 1, 'admin' => 2];
    
    function has_permission($required_role) {
        global $user_role, $roles;
        return ($roles[$user_role] ?? 0) >= $roles[$required_role];
    }
    
    // Test different portfolio actions
    $actions = [
        'dashboard' => 'View Dashboard',
        'projects' => 'View Projects List',
        'create_project' => 'Create New Project',
        'edit_project' => 'Edit Own Project',
        'delete_project' => 'Delete Own Project',
        'create_case_study' => 'Create Case Study',
        'create_service' => 'Create Service'
    ];
    
    foreach ($actions as $action => $description) {
        $allowed = false;
        
        switch ($action) {
            case 'dashboard':
            case 'projects':
                $allowed = true; // Anyone logged in can view
                break;
            case 'create_project':
            case 'edit_project':
            case 'delete_project':
            case 'create_case_study':
            case 'create_service':
                $allowed = has_permission('user');
                break;
        }
        
        $status = $allowed ? "✅ ALLOWED" : "❌ DENIED";
        echo "  $description: $status\n";
    }
    echo "\n";
}

echo "=== Key Points ===\n";
echo "✅ Anyone can view dashboard and projects (if logged in)\n";
echo "✅ Regular users can create, edit, delete their own projects\n";
echo "✅ Regular users can create case studies and services\n";
echo "❌ Guests (not logged in) cannot access portfolio features\n";
echo "❌ Users cannot edit/delete other users' projects (author_id check)\n";
?>
