<?php
// Test actual form submission process
require_once 'config/config.php';

echo "=== TESTING ACTUAL FORM SUBMISSION ===\n\n";

// Simulate the exact same process as project_form.php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "❌ NOT LOGGED IN - This is likely the issue!\n";
    echo "You must be logged in to create projects.\n";
    echo "Current session: " . print_r($_SESSION, true) . "\n";
    exit;
}

echo "✅ User is logged in: " . $_SESSION['username'] . " (ID: " . $_SESSION['user_id'] . ")\n";

// Simulate POST data (same as form submission)
$_POST = [
    'project_id' => '',
    'title' => 'Manual Form Test ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'This is a manual form test problem',
    'solution_overview' => 'This is a manual form test solution',
    'system_architecture' => '{"backend": "PHP", "database": "MySQL"}',
    'tech_stack' => '{"languages": ["PHP", "JavaScript"], "frameworks": ["Custom"]}',
    'github_url' => 'https://github.com/manual/test',
    'demo_url' => '',
    'live_preview_url' => '',
    'performance_metrics' => '{"response_time": "200ms"}',
    'challenges' => 'Manual test challenges',
    'lessons_learned' => 'Manual test lessons',
    'featured' => '0',
    'published' => '1'
];

echo "✅ POST data simulated\n";

// Simulate the exact logic from project_form.php
$data = [
    'id' => $_POST['project_id'] ?? null,
    'title' => $_POST['title'] ?? '',
    'problem_statement' => $_POST['problem_statement'] ?? '',
    'solution_overview' => $_POST['solution_overview'] ?? '',
    'system_architecture' => json_decode($_POST['system_architecture'] ?? '{}', true),
    'tech_stack' => json_decode($_POST['tech_stack'] ?? '{}', true),
    'github_url' => $_POST['github_url'] ?? '',
    'demo_url' => $_POST['demo_url'] ?? '',
    'live_preview_url' => $_POST['live_preview_url'] ?? '',
    'performance_metrics' => json_decode($_POST['performance_metrics'] ?? '{}', true),
    'challenges' => $_POST['challenges'] ?? '',
    'lessons_learned' => $_POST['lessons_learned'] ?? '',
    'featured' => isset($_POST['featured']),
    'published' => isset($_POST['published'])
];

echo "✅ Data processed like project_form.php\n";

// Include portfolio.php to get save_project function
include_once 'portfolio.php';

// Test the save
$result = save_project($data, $_SESSION['user_id']);

echo "📊 Save result: " . ($result ? "SUCCESS" : "FAILED") . "\n";

if ($result) {
    echo "✅ Project should now be visible in your portfolio!\n";
    echo "Go to: portfolio.php?action=projects\n";
} else {
    echo "❌ Save failed - check error logs\n";
}

echo "\n=== NEXT STEPS ===\n";
echo "1. Make sure you're logged in before creating projects\n";
echo "2. Use the web interface at: portfolio.php?action=create_project\n";
echo "3. Fill out ALL required fields (title, problem, solution)\n";
echo "4. Submit the form\n";
echo "5. Check: portfolio.php?action=projects\n";
?>
