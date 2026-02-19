<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/config.php';
require_once 'portfolio.php';

echo "=== TESTING ADMIN SAVE (UID 2) ===\n";

$admin_id = 2; // Assuming admin is 2
$test_data = [
    'title' => 'Admin Test Project ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'Testing as admin',
    'solution_overview' => 'Verification',
    'system_architecture' => [],
    'tech_stack' => [],
    'github_url' => '',
    'demo_url' => '',
    'live_preview_url' => '',
    'performance_metrics' => [],
    'challenges' => '',
    'lessons_learned' => '',
    'featured' => 0,
    'published' => 1
];

if (save_project($test_data, $admin_id)) {
    echo "✅ Success! Project saved for admin.\n";
    $projects = get_user_projects($admin_id, -1);
    echo "Admin now has " . count($projects) . " projects.\n";
    foreach ($projects as $p) {
        echo "- {$p['title']} (ID: {$p['id']}, Author: {$p['author_id']})\n";
    }
} else {
    echo "❌ Failed to save project for admin.\n";
}
?>