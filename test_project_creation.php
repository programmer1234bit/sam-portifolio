<?php
require_once 'config/config.php';

// Start session
session_start();
$_SESSION['user_id'] = 1; // Admin user ID
$_SESSION['role'] = 'admin';

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Test project data
$test_data = [
    'title' => 'Test Project ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'This is a test problem statement',
    'solution_overview' => 'This is a test solution overview',
    'system_architecture' => ['backend' => 'PHP', 'database' => 'MySQL'],
    'tech_stack' => ['languages' => ['PHP', 'JavaScript'], 'frameworks' => ['Custom']],
    'github_url' => 'https://github.com/test/project',
    'demo_url' => '',
    'live_preview_url' => '',
    'performance_metrics' => ['response_time' => '100ms'],
    'challenges' => 'Test challenges',
    'lessons_learned' => 'Test lessons learned',
    'featured' => false,
    'published' => true
];

// Insert test project
$stmt = $conn->prepare("
    INSERT INTO projects (
        title, slug, problem_statement, solution_overview, system_architecture,
        tech_stack, github_url, demo_url, live_preview_url, performance_metrics,
        challenges, lessons_learned, featured, published, author_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$slug = strtolower($test_data['title']);
$slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
$slug = trim($slug, '-');

$system_architecture_json = json_encode($test_data['system_architecture']);
$tech_stack_json = json_encode($test_data['tech_stack']);
$performance_metrics_json = json_encode($test_data['performance_metrics']);

$stmt->bind_param(
    "sssssssssssssii",
    $test_data['title'], $slug, $test_data['problem_statement'], $test_data['solution_overview'],
    $system_architecture_json, $tech_stack_json,
    $test_data['github_url'], $test_data['demo_url'], $test_data['live_preview_url'],
    $performance_metrics_json, $test_data['challenges'],
    $test_data['lessons_learned'], $test_data['featured'], $test_data['published'], $_SESSION['user_id']
);

if ($stmt->execute()) {
    echo "✅ Test project created successfully!\n";
    echo "Project ID: " . $conn->insert_id . "\n";
    echo "Title: " . $test_data['title'] . "\n";
    
    // Verify it was inserted
    $count = $conn->query("SELECT COUNT(*) FROM projects");
    echo "Total projects in database: " . $count->fetch_row()[0] . "\n";
    
    // Get the project
    $result = $conn->query("SELECT * FROM projects ORDER BY id DESC LIMIT 1");
    $project = $result->fetch_assoc();
    echo "Latest project: " . $project['title'] . " (Author ID: " . $project['author_id'] . ")\n";
    
} else {
    echo "❌ Failed to create test project: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>
