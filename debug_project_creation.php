<?php
// Debug the project creation process
require_once 'config/config.php';

echo "=== PROJECT CREATION DEBUG ===\n\n";

// Start session to simulate login
session_start();
$_SESSION['user_id'] = 1; // Admin user
$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';

echo "Current Session:\n";
echo "- User ID: " . $_SESSION['user_id'] . "\n";
echo "- Username: " . $_SESSION['username'] . "\n";
echo "- Role: " . $_SESSION['role'] . "\n\n";

// Test the save_project function directly
echo "=== TESTING save_project FUNCTION ===\n";

// Simulate form submission data
$form_data = [
    'title' => 'Debug Test Project ' . date('Y-m-d H:i:s'),
    'problem_statement' => 'This is a debug test problem statement',
    'solution_overview' => 'This is a debug test solution overview',
    'system_architecture' => ['backend' => 'PHP', 'database' => 'MySQL'],
    'tech_stack' => ['languages' => ['PHP', 'JavaScript'], 'frameworks' => ['Custom']],
    'github_url' => 'https://github.com/debug/test',
    'demo_url' => '',
    'live_preview_url' => '',
    'performance_metrics' => ['response_time' => '150ms'],
    'challenges' => 'Debug test challenges',
    'lessons_learned' => 'Debug test lessons learned',
    'featured' => false,
    'published' => true
];

echo "Form Data:\n";
foreach ($form_data as $key => $value) {
    if (is_array($value)) {
        echo "- $key: " . json_encode($value) . "\n";
    } else {
        echo "- $key: $value\n";
    }
}
echo "\n";

// Include portfolio.php to get the save_project function
include_once 'portfolio.php';

// Test the function
try {
    $result = save_project($form_data, $_SESSION['user_id']);
    echo "save_project result: " . ($result ? "SUCCESS" : "FAILED") . "\n";
    
    if ($result) {
        // Check if it was actually saved
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $result = $conn->query("SELECT * FROM projects ORDER BY id DESC LIMIT 1");
        $latest = $result->fetch_assoc();
        
        echo "\nLatest project in database:\n";
        echo "- ID: " . $latest['id'] . "\n";
        echo "- Title: " . $latest['title'] . "\n";
        echo "- Author ID: " . $latest['author_id'] . "\n";
        echo "- Created: " . $latest['created_at'] . "\n";
        
        $conn->close();
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== CHECKING PROJECT FORM PROCESS ===\n";

// Check if the project form exists and is accessible
if (file_exists('views/project_form.php')) {
    echo "✅ project_form.php exists\n";
    
    // Check the form processing logic
    $form_content = file_get_contents('views/project_form.php');
    
    if (strpos($form_content, 'if ($_SERVER[\'REQUEST_METHOD\'] === \'POST\')') !== false) {
        echo "✅ Form has POST processing logic\n";
    } else {
        echo "❌ Form missing POST processing logic\n";
    }
    
    if (strpos($form_content, 'save_project') !== false) {
        echo "✅ Form calls save_project function\n";
    } else {
        echo "❌ Form doesn't call save_project function\n";
    }
    
    if (strpos($form_content, 'header("Location:')') !== false) {
        echo "✅ Form has redirect logic\n";
    } else {
        echo "❌ Form missing redirect logic\n";
    }
} else {
    echo "❌ project_form.php not found\n";
}

echo "\n=== RECOMMENDATIONS ===\n";
echo "1. Check if you're actually submitting the form (POST request)\n";
echo "2. Verify you're logged in when creating projects\n";
echo "3. Check browser console for JavaScript errors\n";
echo "4. Look for PHP error logs\n";
echo "5. Test with the debug form data above\n";
?>
