<?php
// =========================================================================
// SIMPLE PROJECT CREATION - Bypass all session issues
// =========================================================================

require_once 'config/config.php';

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("❌ You must be logged in to create projects. <a href='login.php'>Login here</a>");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validate required fields
    $title = trim($_POST['title'] ?? '');
    $problem = trim($_POST['problem_statement'] ?? '');
    $solution = trim($_POST['solution_overview'] ?? '');

    if (empty($title) || empty($problem) || empty($solution)) {
        die("❌ Please fill in all required fields: Title, Problem Statement, and Solution Overview.");
    }

    // Database connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("❌ Database connection failed: " . $conn->connect_error);
    }

    // Create slug
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    // Prepare and execute insert
    $stmt = $conn->prepare("
        INSERT INTO projects (
            title, slug, problem_statement, solution_overview, 
            github_url, demo_url, live_preview_url,
            challenges, lessons_learned, published, author_id, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $github_url = $_POST['github_url'] ?? '';
    $demo_url = $_POST['demo_url'] ?? '';
    $live_preview_url = $_POST['live_preview_url'] ?? '';
    $challenges = $_POST['challenges'] ?? '';
    $lessons_learned = $_POST['lessons_learned'] ?? '';
    $published = isset($_POST['published']) ? 1 : 0;

    $stmt->bind_param(
        "sssssssssii",
        $title,
        $slug,
        $problem,
        $solution,
        $github_url,
        $demo_url,
        $live_preview_url,
        $challenges,
        $lessons_learned,
        $published,
        $_SESSION['user_id']
    );

    if ($stmt->execute()) {
        $project_id = $conn->insert_id;
        $conn->close();

        // Success - redirect to projects list
        header("Location: portfolio.php?action=projects&success=Project created successfully!");
        exit();
    } else {
        $error = $stmt->error;
        $conn->close();
        die("❌ Failed to create project: " . $error);
    }
}

// Show form
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Project - Sam Tech Hub</title>
    <style>
        :root {
            --glow-color: #00fffd;
            --dark-bg: #0a0a0a;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            line-height: 1.6;
            margin: 0;
            padding: 2rem;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(0, 255, 253, 0.05);
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 10px;
            padding: 2rem;
        }

        .title {
            font-size: 2rem;
            color: var(--glow-color);
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 253, 0.3);
            border-radius: 5px;
            color: var(--text-primary);
            font-size: 1rem;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: var(--glow-color);
            box-shadow: 0 0 10px rgba(0, 255, 253, 0.3);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .required {
            color: #ff6b6b;
        }

        .btn {
            background: var(--glow-color);
            color: var(--dark-bg);
            border: none;
            padding: 1rem 2rem;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 255, 253, 0.4);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 2rem;
            color: var(--text-secondary);
            text-decoration: none;
        }

        .back-link:hover {
            color: var(--glow-color);
        }

        .user-info {
            background: rgba(138, 43, 226, 0.1);
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 2rem;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="user-info">
            👤 Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> (ID:
            <?php echo $_SESSION['user_id']; ?>)
        </div>

        <h1 class="title">🚀 Create New Project</h1>

        <form method="POST">
            <div class="form-group">
                <label for="title">Project Title <span class="required">*</span></label>
                <input type="text" id="title" name="title" required placeholder="Enter your project title">
            </div>

            <div class="form-group">
                <label for="problem_statement">Problem Statement <span class="required">*</span></label>
                <textarea id="problem_statement" name="problem_statement" required
                    placeholder="What problem does this project solve?"></textarea>
            </div>

            <div class="form-group">
                <label for="solution_overview">Solution Overview <span class="required">*</span></label>
                <textarea id="solution_overview" name="solution_overview" required
                    placeholder="How did you solve this problem?"></textarea>
            </div>

            <div class="form-group">
                <label for="github_url">GitHub URL</label>
                <input type="url" id="github_url" name="github_url" placeholder="https://github.com/username/repo">
            </div>

            <div class="form-group">
                <label for="demo_url">Demo URL</label>
                <input type="url" id="demo_url" name="demo_url" placeholder="https://demo.example.com">
            </div>

            <div class="form-group">
                <label for="live_preview_url">Live Preview URL</label>
                <input type="url" id="live_preview_url" name="live_preview_url"
                    placeholder="https://project.example.com">
            </div>

            <div class="form-group">
                <label for="challenges">Challenges Faced</label>
                <textarea id="challenges" name="challenges" placeholder="What challenges did you overcome?"></textarea>
            </div>

            <div class="form-group">
                <label for="lessons_learned">Lessons Learned</label>
                <textarea id="lessons_learned" name="lessons_learned"
                    placeholder="What did you learn from this project?"></textarea>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="published" checked>
                    Published (visible to others)
                </label>
            </div>

            <button type="submit" class="btn">🚀 Create Project</button>
        </form>

        <a href="portfolio.php?action=projects" class="back-link">← Back to Projects</a>
    </div>
</body>

</html>