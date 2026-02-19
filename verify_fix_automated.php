<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "DEBUG: Starting script...\n";
require_once 'config/config.php';
echo "DEBUG: Config loaded.\n";
require_once 'portfolio.php';
echo "DEBUG: Portfolio loaded.\n";

echo "=== VERIFYING FIXES ===\n";

// 1. Verify get_user_projects with -1 limit
$user_id = 1; // Admin user
$all_projects = get_user_projects($user_id, -1);
echo "Total projects for user $user_id: " . count($all_projects) . "\n";

// 2. Verify save_project logic
$test_data = [
    'title' => 'Verification Test ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'Verifying the fix',
    'solution_overview' => 'Running automated verification',
    'system_architecture' => ['test' => 'arch'],
    'tech_stack' => ['test' => 'stack'],
    'github_url' => '',
    'demo_url' => '',
    'live_preview_url' => '',
    'performance_metrics' => ['test' => 'metrics'],
    'challenges' => 'none',
    'lessons_learned' => 'none',
    'featured' => 0,
    'published' => 1
];

echo "Attempting to save test project...\n";
if (save_project($test_data, $user_id)) {
    echo "✅ Project saved successfully!\n";

    // Check if it appears in list
    $updated_projects = get_user_projects($user_id, -1);
    $found = false;
    foreach ($updated_projects as $p) {
        if ($p['title'] === $test_data['title']) {
            $found = true;
            break;
        }
    }

    if ($found) {
        echo "✅ Project found in list!\n";
    } else {
        echo "❌ Project NOT found in list!\n";
    }
} else {
    echo "❌ Failed to save project!\n";
}

echo "=== VERIFICATION COMPLETE ===\n";
?>