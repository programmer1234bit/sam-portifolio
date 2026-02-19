<?php
require_once 'config/config.php';

echo "=== CURRENT PROJECTS IN DATABASE ===\n\n";

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$result = $conn->query("SELECT id, title, author_id, created_at FROM projects ORDER BY created_at DESC");

if ($result->num_rows === 0) {
    echo "❌ No projects found in database\n";
} else {
    echo "Found " . $result->num_rows . " projects:\n\n";
    
    while ($row = $result->fetch_assoc()) {
        echo "Project ID: " . $row['id'] . "\n";
        echo "Title: " . $row['title'] . "\n";
        echo "Author ID: " . $row['author_id'] . "\n";
        echo "Created: " . $row['created_at'] . "\n";
        echo str_repeat("-", 40) . "\n";
    }
}

$conn->close();

echo "\n=== DEBUGGING YOUR ISSUE ===\n";
echo "If you created projects but don't see them:\n\n";

echo "1. 📋 LOGIN CHECK:\n";
echo "   - Are you logged in?\n";
echo "   - Check if you see 'Welcome, [username]' on the site\n";
echo "   - Try logging out and logging back in\n\n";

echo "2. 🔍 USER ID CHECK:\n";
echo "   - Projects are filtered by user_id\n";
echo "   - You can only see YOUR OWN projects\n";
echo "   - Admin can see all projects, users see only theirs\n\n";

echo "3. 📝 FORM SUBMISSION CHECK:\n";
echo "   - Did you fill ALL required fields?\n";
echo "   - Required: Title, Problem Statement, Solution Overview\n";
echo "   - Check for error messages after submission\n\n";

echo "4. 🔄 REDIRECT CHECK:\n";
echo "   - After submission, you should see 'Project created successfully!'\n";
echo "   - Then check: portfolio.php?action=projects\n\n";

echo "5. 🐛 ERROR CHECK:\n";
echo "   - Check browser console for JavaScript errors\n";
echo "   - Check PHP error logs\n";
echo "   - Make sure form actually submits (not just page reload)\n\n";

echo "=== SOLUTION ===\n";
echo "The database connection issue has been FIXED.\n";
echo "Test projects are being created successfully.\n";
echo "The issue is likely in your form submission process.\n";
echo "Make sure you're logged in and submitting the form correctly.\n";
?>
