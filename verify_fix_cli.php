<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== CLI VERIFICATION ===\n";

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

// Minimal save_project to test bind_param fix
function test_save_project($data, $user_id)
{
    global $conn;
    $slug = generate_slug($data['title']);

    $stmt = $conn->prepare("
        INSERT INTO projects (
            title, slug, problem_statement, solution_overview, system_architecture,
            tech_stack, github_url, demo_url, live_preview_url, performance_metrics,
            challenges, lessons_learned, featured, published, author_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $system_architecture_json = json_encode($data['system_architecture'] ?? []);
    $tech_stack_json = json_encode($data['tech_stack'] ?? []);
    $performance_metrics_json = json_encode($data['performance_metrics'] ?? []);

    // THE FIX WE ARE TESTING: 15 types, 15 vars (13 strings, 2 ints)
    // Actually in portfolio.php we used "sssssssssssssii" which is 13s and 2i = 15.
    $stmt->bind_param(
        "sssssssssssssii",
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
        $user_id
    );

    return $stmt->execute();
}

$test_data = [
    'title' => 'CLI Verification ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'Verifying fix in CLI',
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

if (test_save_project($test_data, 1)) {
    echo "✅ SUCCESS: Database execution worked with 15 parameters!\n";
} else {
    echo "❌ FAILURE: " . $conn->error . "\n";
}

$conn->close();
?>