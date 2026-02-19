<?php
// Debug the save_project function specifically
require_once 'config/config.php';

echo "=== DEBUGGING save_project FUNCTION ===\n\n";

// Start session
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset(DB_CHARSET);

echo "1. DATABASE CONNECTION:\n";
echo "   - Connected: " . ($conn->connect_error ? "NO" : "YES") . "\n";
echo "   - Error: " . ($conn->connect_error ?? "None") . "\n\n";

// Test data
$test_data = [
    'title' => 'Debug Save Function Test ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'Test problem statement',
    'solution_overview' => 'Test solution overview',
    'system_architecture' => ['backend' => 'PHP'],
    'tech_stack' => ['languages' => ['PHP']],
    'github_url' => 'https://github.com/debug/save',
    'demo_url' => '',
    'live_preview_url' => '',
    'performance_metrics' => ['response_time' => '300ms'],
    'challenges' => 'Test challenges',
    'lessons_learned' => 'Test lessons',
    'featured' => false,
    'published' => true
];

echo "2. TEST DATA:\n";
echo "   - Title: " . $test_data['title'] . "\n";
echo "   - User ID: " . $_SESSION['user_id'] . "\n\n";

// Create slug (like save_project does)
$slug = strtolower($test_data['title']);
$slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
$slug = trim($slug, '-');

echo "3. SLUG GENERATION:\n";
echo "   - Generated slug: $slug\n\n";

// Prepare JSON fields
$system_architecture_json = json_encode($test_data['system_architecture'] ?? []);
$tech_stack_json = json_encode($test_data['tech_stack'] ?? []);
$performance_metrics_json = json_encode($test_data['performance_metrics'] ?? []);

echo "4. JSON ENCODING:\n";
echo "   - System architecture: " . $system_architecture_json . "\n";
echo "   - Tech stack: " . $tech_stack_json . "\n";
echo "   - Performance metrics: " . $performance_metrics_json . "\n\n";

// Test the exact INSERT query from save_project
echo "5. TESTING INSERT QUERY:\n";

$stmt = $conn->prepare("
    INSERT INTO projects (
        title, slug, problem_statement, solution_overview, system_architecture,
        tech_stack, github_url, demo_url, live_preview_url, performance_metrics,
        challenges, lessons_learned, featured, published, author_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if ($stmt === false) {
    echo "   - ❌ Prepare failed: " . $conn->error . "\n";
    $conn->close();
    exit;
}

echo "   - ✅ Query prepared successfully\n";

// Bind parameters
$bind_result = $stmt->bind_param(
    "sssssssssssssii",
    $test_data['title'], $slug, $test_data['problem_statement'], $test_data['solution_overview'],
    $system_architecture_json, $tech_stack_json,
    $test_data['github_url'], $test_data['demo_url'], $test_data['live_preview_url'],
    $performance_metrics_json, $test_data['challenges'],
    $test_data['lessons_learned'], $test_data['featured'], $test_data['published'], $_SESSION['user_id']
);

if ($bind_result === false) {
    echo "   - ❌ Bind failed: " . $stmt->error . "\n";
    $conn->close();
    exit;
}

echo "   - ✅ Parameters bound successfully\n";

// Execute
$execute_result = $stmt->execute();

if ($execute_result === false) {
    echo "   - ❌ Execute failed: " . $stmt->error . "\n";
    echo "   - Error number: " . $stmt->errno . "\n";
} else {
    echo "   - ✅ Execute successful\n";
    echo "   - Insert ID: " . $conn->insert_id . "\n";
    echo "   - Affected rows: " . $stmt->affected_rows . "\n";
}

$conn->close();

echo "\n=== ANALYSIS ===\n";
if ($execute_result === false) {
    echo "❌ The INSERT query is failing - this is why projects aren't saved\n";
    echo "Check the database schema and query structure\n";
} elseif ($conn->insert_id == 0) {
    echo "⚠️  Query succeeds but insert_id is 0 - possible issue\n";
} else {
    echo "✅ Everything working correctly\n";
}
?>
