<?php
// =========================================================================
// PROJECT FORM VIEW - Create/Edit Technical Projects
// =========================================================================

// Ensure session is started and user_id is available
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? 'guest';

// Get existing project if editing
$project_id = $_GET['id'] ?? null;
$project = null;
$is_editing = false;

if ($project_id) {
    $project = get_project($project_id, $user_id);
    if ($project && $project['author_id'] == $user_id) {
        $is_editing = true;
    } else {
        header("Location: portfolio.php?action=projects");
        exit();
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    if (save_project($data, $user_id)) {
        $message = $is_editing ? 'Project updated successfully!' : 'Project created successfully!';
        header("Location: portfolio.php?action=projects&success=" . urlencode($message));
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_editing ? 'Edit Project' : 'Create Project'; ?> - Sam Tech Hub</title>
    <style>
        :root {
            --glow-color: #00fffd;
            --dark-bg: #0a0a0a;
            --darker-bg: #050505;
            --accent-color: #8a2be2;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            line-height: 1.6;
        }

        .form-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .form-title {
            font-size: 2.5rem;
            background: linear-gradient(45deg, var(--glow-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }

        .form-subtitle {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        .project-form {
            background: linear-gradient(135deg, rgba(0, 255, 253, 0.05), rgba(138, 43, 226, 0.05));
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 15px;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .project-form::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(from 180deg at 50% 50%,
                    var(--glow-color) 0%,
                    transparent 25%,
                    var(--glow-color) 50%,
                    transparent 75%,
                    var(--glow-color) 100%);
            background-size: 400% 400%;
            filter: blur(8px);
            animation: wave-shift 5s linear infinite;
            z-index: -1;
        }

        @keyframes wave-shift {
            0% {
                background-position: 0% 50%;
            }

            100% {
                background-position: 100% 50%;
            }
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            position: relative;
            z-index: 1;
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section.full-width {
            grid-column: 1 / -1;
        }

        .section-title {
            font-size: 1.3rem;
            color: var(--glow-color);
            margin-bottom: 1rem;
            text-shadow: 0 0 10px var(--glow-color);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(0, 255, 253, 0.3);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-input:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--glow-color);
            box-shadow: 0 0 15px rgba(0, 255, 253, 0.3);
            background: rgba(0, 0, 0, 0.7);
        }

        .form-textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .form-checkbox input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: var(--glow-color);
        }

        .json-editor {
            background: rgba(0, 0, 0, 0.8);
            border: 1px solid rgba(0, 255, 253, 0.3);
            border-radius: 8px;
            padding: 1rem;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            min-height: 150px;
            color: var(--glow-color);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }

        .btn {
            padding: 1rem 2rem;
            border: 1px solid var(--glow-color);
            background: transparent;
            color: var(--glow-color);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .btn:hover {
            background: var(--glow-color);
            color: var(--dark-bg);
            box-shadow: 0 0 20px var(--glow-color);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--glow-color);
            color: var(--dark-bg);
        }

        .btn-primary:hover {
            background: transparent;
            color: var(--glow-color);
        }

        .help-text {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-style: italic;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 1rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <div class="form-container">
            <!-- Form Header -->
            <div class="form-header">
                <h1 class="form-title"><?php echo $is_editing ? 'Edit Project' : 'Create New Project'; ?></h1>
                <p class="form-subtitle">Showcase your technical expertise and system architecture skills</p>
            </div>

            <!-- Project Form -->
            <form method="POST" class="project-form">
                <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">

                <div class="form-grid">
                    <!-- Basic Information -->
                    <div class="form-section">
                        <h2 class="section-title">📋 Basic Information</h2>

                        <div class="form-group">
                            <label class="form-label" for="title">Project Title *</label>
                            <input type="text" id="title" name="title" class="form-input"
                                value="<?php echo htmlspecialchars($project['title'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="problem_statement">Problem Statement *</label>
                            <textarea id="problem_statement" name="problem_statement" class="form-textarea"
                                required><?php echo htmlspecialchars($project['problem_statement'] ?? ''); ?></textarea>
                            <p class="help-text">What problem does this project solve? Be specific about the challenge.
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="solution_overview">Solution Overview *</label>
                            <textarea id="solution_overview" name="solution_overview" class="form-textarea"
                                required><?php echo htmlspecialchars($project['solution_overview'] ?? ''); ?></textarea>
                            <p class="help-text">High-level overview of your solution and approach.</p>
                        </div>
                    </div>

                    <!-- Technical Details -->
                    <div class="form-section">
                        <h2 class="section-title">🏗️ Technical Architecture</h2>

                        <div class="form-group">
                            <label class="form-label" for="system_architecture">System Architecture (JSON)</label>
                            <textarea id="system_architecture" name="system_architecture" class="json-editor"
                                placeholder='{"backend": "Node.js", "database": "PostgreSQL", "frontend": "React"}'><?php echo htmlspecialchars($project['system_architecture'] ?? ''); ?></textarea>
                            <p class="help-text">Describe your system architecture in JSON format for structured
                                display.</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="tech_stack">Technology Stack (JSON)</label>
                            <textarea id="tech_stack" name="tech_stack" class="json-editor"
                                placeholder='{"languages": ["JavaScript", "SQL"], "frameworks": ["Express", "React"], "databases": ["PostgreSQL"], "infrastructure": ["Docker", "AWS"]}'><?php echo htmlspecialchars($project['tech_stack'] ?? ''); ?></textarea>
                            <p class="help-text">List all technologies used in JSON format.</p>
                        </div>
                    </div>

                    <!-- Links and Demo -->
                    <div class="form-section">
                        <h2 class="section-title">🔗 Links & Demo</h2>

                        <div class="form-group">
                            <label class="form-label" for="github_url">GitHub Repository</label>
                            <input type="url" id="github_url" name="github_url" class="form-input"
                                value="<?php echo htmlspecialchars($project['github_url'] ?? ''); ?>"
                                placeholder="https://github.com/username/repo">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="demo_url">Demo URL</label>
                            <input type="url" id="demo_url" name="demo_url" class="form-input"
                                value="<?php echo htmlspecialchars($project['demo_url'] ?? ''); ?>"
                                placeholder="https://demo.example.com">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="live_preview_url">Live Preview</label>
                            <input type="url" id="live_preview_url" name="live_preview_url" class="form-input"
                                value="<?php echo htmlspecialchars($project['live_preview_url'] ?? ''); ?>"
                                placeholder="https://project.example.com">
                        </div>
                    </div>

                    <!-- Performance & Insights -->
                    <div class="form-section">
                        <h2 class="section-title">📊 Performance & Insights</h2>

                        <div class="form-group">
                            <label class="form-label" for="performance_metrics">Performance Metrics (JSON)</label>
                            <textarea id="performance_metrics" name="performance_metrics" class="json-editor"
                                placeholder='{"response_time": "200ms", "throughput": "1000 req/s", "uptime": "99.9%"}'><?php echo htmlspecialchars($project['performance_metrics'] ?? ''); ?></textarea>
                            <p class="help-text">Quantifiable performance metrics in JSON format.</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="challenges">Challenges Faced</label>
                            <textarea id="challenges" name="challenges"
                                class="form-textarea"><?php echo htmlspecialchars($project['challenges'] ?? ''); ?></textarea>
                            <p class="help-text">What technical challenges did you overcome?</p>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="lessons_learned">Lessons Learned</label>
                            <textarea id="lessons_learned" name="lessons_learned"
                                class="form-textarea"><?php echo htmlspecialchars($project['lessons_learned'] ?? ''); ?></textarea>
                            <p class="help-text">Key insights and takeaways from this project.</p>
                        </div>
                    </div>

                    <!-- Publishing Options -->
                    <div class="form-section full-width">
                        <h2 class="section-title">🚀 Publishing Options</h2>

                        <div class="form-checkbox">
                            <input type="checkbox" id="featured" name="featured" <?php echo ($project['featured'] ?? false) ? 'checked' : ''; ?>>
                            <label for="featured">Featured Project</label>
                        </div>

                        <div class="form-checkbox">
                            <input type="checkbox" id="published" name="published" <?php echo ($project['published'] ?? true) ? 'checked' : ''; ?>>
                            <label for="published">Published (visible to public)</label>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="portfolio.php?action=projects" class="btn">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <?php echo $is_editing ? 'Update Project' : 'Create Project'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>