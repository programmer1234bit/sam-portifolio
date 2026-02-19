<?php
// Simulate the exact web interface project creation process
echo "=== SIMULATING WEB INTERFACE PROJECT CREATION ===\n\n";

// Step 1: Simulate login (like auth.php does)
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';

echo "1. LOGIN SIMULATION:\n";
echo "   - Session started: YES\n";
echo "   - User ID: " . $_SESSION['user_id'] . "\n";
echo "   - Username: " . $_SESSION['username'] . "\n\n";

// Step 2: Simulate accessing portfolio.php?action=create_project
echo "2. ACCESSING PROJECT FORM:\n";

// Include portfolio.php (this is what portfolio.php does)
require_once 'config/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset(DB_CHARSET);

// Check authentication (like portfolio.php does)
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? 'guest';
$user_id = $_SESSION['user_id'] ?? null;

echo "   - Is logged in: " . ($is_logged_in ? "YES" : "NO") . "\n";
echo "   - User role: $user_role\n";
echo "   - User ID: $user_id\n";

// Permission check
$roles = ['guest' => 0, 'user' => 1, 'admin' => 2];
$has_permission = ($roles[$user_role] ?? 0) >= $roles['user'];
echo "   - Has permission to create: " . ($has_permission ? "YES" : "NO") . "\n\n";

// Step 3: Simulate form submission
echo "3. SIMULATING FORM SUBMISSION:\n";

// Simulate POST data (exactly like the web form)
$_POST = [
    'project_id' => '',
    'title' => 'Web Interface Test ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'This is a web interface test problem',
    'solution_overview' => 'This is a web interface test solution',
    'system_architecture' => '{"backend": "PHP", "database": "MySQL"}',
    'tech_stack' => '{"languages": ["PHP", "JavaScript"], "frameworks": ["Custom"]}',
    'github_url' => 'https://github.com/web/test',
    'demo_url' => '',
    'live_preview_url' => '',
    'performance_metrics' => '{"response_time": "250ms"}',
    'challenges' => 'Web interface test challenges',
    'lessons_learned' => 'Web interface test lessons',
    'featured' => '0',
    'published' => '1'
];

// Process data exactly like project_form.php does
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

echo "   - Form data processed: YES\n";
echo "   - Title: " . $data['title'] . "\n";
echo "   - User ID for save: $user_id\n\n";

// Step 4: Save the project
echo "4. SAVING PROJECT:\n";

include_once 'portfolio.php';
$result = save_project($data, $user_id);

echo "   - Save result: " . ($result ? "SUCCESS" : "FAILED") . "\n";

if ($result) {
    $project_id = $conn->insert_id;
    echo "   - Project ID: $project_id\n";
    echo "   - Author ID: $user_id\n\n";
    
    // Step 5: Test if project appears in list
    echo "5. TESTING PROJECT RETRIEVAL:\n";
    
    // Test get_user_projects with current session
    $projects = get_user_projects($user_id, 12, 0);
    echo "   - Projects retrieved: " . count($projects) . "\n";
    
    // Find our new project
    $found = false;
    foreach ($projects as $project) {
        if ($project['id'] == $project_id) {
            echo "   - ✅ New project found: " . $project['title'] . "\n";
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        echo "   - ❌ New project NOT found in list!\n";
    }
}

$conn->close();

echo "\n=== CONCLUSION ===\n";
echo "If this simulation works perfectly, then:\n";
echo "1. ✅ The backend logic is correct\n";
echo "2. ❌ The issue is in your actual web session\n";
echo "3. ❌ Or there's a JavaScript/UI issue\n\n";

echo "TROUBLESHOOTING STEPS:\n";
echo "1. Clear browser cookies/session\n";
echo "2. Log out and log back in\n";
echo "3. Check browser console for errors\n";
echo "4. Make sure you're actually logged in when creating projects\n";
?>
