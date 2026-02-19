<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== UPDATE VERIFICATION ===\n";

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sam_tech_hub');
define('DB_CHARSET', 'utf8mb4');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("DB Connection failed\n");
}

function generate_slug($title)
{
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

// Minimal save_project to test bind_param fix for UPDATE
function test_update_project($data, $user_id)
{
    global $conn;
    $slug = generate_slug($data['title']);

    $stmt = $conn->prepare("
        UPDATE projects SET 
            title = ?, slug = ?, problem_statement = ?, solution_overview = ?, 
            system_architecture = ?, tech_stack = ?, github_url = ?, demo_url = ?,
            live_preview_url = ?, performance_metrics = ?, challenges = ?, 
            lessons_learned = ?, featured = ?, published = ?
        WHERE id = ? AND author_id = ?
    ");

    $system_architecture_json = json_encode($data['system_architecture'] ?? []);
    $tech_stack_json = json_encode($data['tech_stack'] ?? []);
    $performance_metrics_json = json_encode($data['performance_metrics'] ?? []);

    // THE FIX WE ARE TESTING: 16 placeholders -> 16 vars (12s, 4i)
    $stmt->bind_param(
        "ssssssssssssiiii",
        $data['title'],
        $slug,
        $data['problem_statement'],
        $data['solution_overview'],
        $system_architecture_json,
        $tech_stack_json,
        $data['github_url'],
        $data['demo_url'],
        $data['live_preview_url'],
        $performance_metrics_json,
        $data['challenges'],
        $data['lessons_learned'],
        $data['featured'],
        $data['published'],
        $data['id'],
        $user_id
    );

    return $stmt->execute();
}

$test_data = [
    'id' => 1, // Assumes there is a project with ID 1
    'title' => 'Update Test ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'Verifying fix',
    'solution_overview' => 'Direct DB test',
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

if (test_update_project($test_data, 1)) {
    echo "✅ SUCCESS: Update execution worked with 16 parameters!\n";
} else {
    echo "❌ FAILURE: " . $conn->error . "\n";
}

$conn->close();
?>