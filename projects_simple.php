<?php
// =========================================================================
// SIMPLE PROJECTS LIST - Bypass all session issues
// =========================================================================

require_once 'config/config.php';

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("❌ You must be logged in to view projects. <a href='login.php'>Login here</a>");
}

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Get user's projects
$stmt = $conn->prepare("
    SELECT * FROM projects 
    WHERE author_id = ? 
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$projects = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Projects - Sam Tech Hub</title>
    <style>
        :root {
            --glow-color: #00fffd;
            --dark-bg: #0a0a0a;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
            --accent-color: #8a2be2;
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
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .title {
            font-size: 3rem;
            color: var(--glow-color);
            margin-bottom: 1rem;
        }
        
        .user-info {
            background: rgba(138, 43, 226, 0.1);
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .actions {
            text-align: center;
            margin-bottom: 2rem;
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
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 255, 253, 0.4);
        }
        
        .success-message {
            background: rgba(39, 174, 96, 0.2);
            border: 1px solid #27ae60;
            color: #27ae60;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }
        
        .project-card {
            background: linear-gradient(135deg, rgba(0, 255, 253, 0.05), rgba(138, 43, 226, 0.05));
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 15px;
            padding: 2rem;
            transition: all 0.3s;
        }
        
        .project-card:hover {
            transform: translateY(-5px);
            border-color: var(--glow-color);
            box-shadow: 0 15px 30px rgba(0, 255, 253, 0.3);
        }
        
        .project-title {
            font-size: 1.5rem;
            color: var(--glow-color);
            margin-bottom: 1rem;
        }
        
        .project-meta {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .project-description {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        
        .project-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 0.5rem 1rem;
            border: 1px solid var(--glow-color);
            background: transparent;
            color: var(--glow-color);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .action-btn:hover {
            background: var(--glow-color);
            color: var(--dark-bg);
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }
        
        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="user-info">
            👤 Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong> (ID: <?php echo $_SESSION['user_id']; ?>)
        </div>
        
        <div class="header">
            <h1 class="title">🚀 My Projects</h1>
            <p>Manage your technical portfolio</p>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="success-message">
                ✅ <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="actions">
            <a href="create_project_simple.php" class="btn">+ Create New Project</a>
            <a href="portfolio.php" class="btn" style="background: transparent; color: var(--glow-color); border: 1px solid var(--glow-color);">← Portfolio Dashboard</a>
        </div>
        
        <?php if (empty($projects)): ?>
            <div class="empty-state">
                <div class="empty-icon">🚀</div>
                <div class="empty-title">No Projects Yet</div>
                <p>Start building your portfolio by creating your first technical project.</p>
                <br><br>
                <a href="create_project_simple.php" class="btn">Create Your First Project</a>
            </div>
        <?php else: ?>
            <div class="projects-grid">
                <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                        <div class="project-meta">
                            📅 Created: <?php echo date('M j, Y', strtotime($project['created_at'])); ?>
                            <?php if ($project['published']): ?>
                                • ✅ Published
                            <?php else: ?>
                                • 📝 Draft
                            <?php endif; ?>
                        </div>
                        <div class="project-description">
                            <?php 
                            $description = $project['solution_overview'] ?? $project['problem_statement'] ?? 'No description available.';
                            echo strlen($description) > 200 ? substr($description, 0, 200) . '...' : $description;
                            ?>
                        </div>
                        <div class="project-actions">
                            <?php if ($project['github_url']): ?>
                                <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank" class="action-btn">📂 GitHub</a>
                            <?php endif; ?>
                            
                            <?php if ($project['demo_url']): ?>
                                <a href="<?php echo htmlspecialchars($project['demo_url']); ?>" target="_blank" class="action-btn">🎮 Demo</a>
                            <?php endif; ?>
                            
                            <?php if ($project['live_preview_url']): ?>
                                <a href="<?php echo htmlspecialchars($project['live_preview_url']); ?>" target="_blank" class="action-btn">🌐 Live</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
