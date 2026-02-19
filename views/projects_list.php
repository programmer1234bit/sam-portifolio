<?php
// =========================================================================
// PROJECTS LIST VIEW - Display Technical Projects Portfolio
// =========================================================================

// Ensure session is started and user_id is available
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? 'guest';

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

// Get projects
$projects = get_user_projects($user_id, $limit, $offset);
$total_projects = count(get_user_projects($user_id, -1));
$total_pages = ceil($total_projects / $limit);

// Success message
$success_message = $_GET['success'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects Portfolio - Sam Tech Hub</title>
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

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .page-title {
            font-size: 3rem;
            background: linear-gradient(45deg, var(--glow-color), var(--accent-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            animation: glow-pulse 2s ease-in-out infinite alternate;
        }

        @keyframes glow-pulse {
            from {
                filter: drop-shadow(0 0 20px var(--glow-color));
            }

            to {
                filter: drop-shadow(0 0 30px var(--accent-color));
            }
        }

        .page-subtitle {
            color: var(--text-secondary);
            font-size: 1.2rem;
        }

        .actions-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .filter-controls {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .filter-select {
            padding: 0.5rem 1rem;
            background: rgba(0, 255, 253, 0.1);
            border: 1px solid rgba(0, 255, 253, 0.3);
            border-radius: 5px;
            color: var(--text-primary);
            font-size: 1rem;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: 1px solid var(--glow-color);
            background: transparent;
            color: var(--glow-color);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn:hover {
            background: var(--glow-color);
            color: var(--dark-bg);
            box-shadow: 0 0 15px var(--glow-color);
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
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .project-card::before {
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

        .project-card:hover {
            transform: translateY(-5px);
            border-color: var(--glow-color);
            box-shadow: 0 15px 30px rgba(0, 255, 253, 0.3);
        }

        .project-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0, 255, 253, 0.1);
        }

        .project-title {
            font-size: 1.5rem;
            color: var(--glow-color);
            margin-bottom: 0.5rem;
            text-shadow: 0 0 10px var(--glow-color);
        }

        .project-meta {
            color: var(--text-secondary);
            font-size: 0.9rem;
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .featured-badge {
            background: var(--accent-color);
            color: var(--text-primary);
            padding: 0.2rem 0.5rem;
            border-radius: 3px;
            font-size: 0.8rem;
            font-weight: bold;
        }

        .project-content {
            padding: 1.5rem;
        }

        .project-description {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .tech-badge {
            background: rgba(138, 43, 226, 0.2);
            border: 1px solid rgba(138, 43, 226, 0.4);
            color: var(--accent-color);
            padding: 0.3rem 0.6rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .project-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .action-btn {
            padding: 0.4rem 1rem;
            border: 1px solid var(--glow-color);
            background: transparent;
            color: var(--glow-color);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .action-btn:hover {
            background: var(--glow-color);
            color: var(--dark-bg);
            transform: translateY(-1px);
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .page-link {
            padding: 0.5rem 1rem;
            border: 1px solid rgba(0, 255, 253, 0.3);
            background: rgba(0, 255, 253, 0.1);
            color: var(--text-primary);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .page-link:hover,
        .page-link.current {
            background: var(--glow-color);
            color: var(--dark-bg);
            border-color: var(--glow-color);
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

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .actions-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-controls {
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <h1 class="page-title">Engineering Projects</h1>
                <p class="page-subtitle">Showcase your technical architecture and system design expertise</p>
            </div>

            <!-- Success Message -->
            <?php if ($success_message): ?>
                <div class="success-message">
                    ✅ <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <!-- Actions Bar -->
            <div class="actions-bar">
                <div class="filter-controls">
                    <select class="filter-select">
                        <option>All Projects</option>
                        <option>Featured Only</option>
                        <option>Published Only</option>
                        <option>Drafts Only</option>
                    </select>
                </div>
                <a href="portfolio.php?action=create_project" class="btn btn-primary">+ New Project</a>
            </div>

            <!-- Projects Grid -->
            <?php if (empty($projects)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🚀</div>
                    <div class="empty-title">No Projects Yet</div>
                    <p>Start building your portfolio by creating your first technical project.</p>
                    <br><br>
                    <a href="portfolio.php?action=create_project" class="btn btn-primary">Create Your First Project</a>
                </div>
            <?php else: ?>
                <div class="projects-grid">
                    <?php foreach ($projects as $project): ?>
                        <div class="project-card">
                            <div class="project-header">
                                <h3 class="project-title"><?php echo htmlspecialchars($project['title']); ?></h3>
                                <div class="project-meta">
                                    <span><?php echo date('M j, Y', strtotime($project['created_at'])); ?></span>
                                    <?php if ($project['featured']): ?>
                                        <span class="featured-badge">FEATURED</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="project-content">
                                <p class="project-description">
                                    <?php
                                    $description = $project['solution_overview'] ?? $project['problem_statement'] ?? 'No description available.';
                                    echo strlen($description) > 200 ? substr($description, 0, 200) . '...' : $description;
                                    ?>
                                </p>

                                <?php
                                $tech_stack = json_decode($project['tech_stack'] ?? '{}', true);
                                if (!empty($tech_stack) && isset($tech_stack['languages'])):
                                    ?>
                                    <div class="tech-stack">
                                        <?php
                                        $languages = array_slice($tech_stack['languages'], 0, 5);
                                        foreach ($languages as $tech):
                                            ?>
                                            <span class="tech-badge"><?php echo htmlspecialchars($tech); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="project-actions">
                                    <?php if ($project['github_url']): ?>
                                        <a href="<?php echo htmlspecialchars($project['github_url']); ?>" target="_blank"
                                            class="action-btn">📂 GitHub</a>
                                    <?php endif; ?>

                                    <?php if ($project['demo_url']): ?>
                                        <a href="<?php echo htmlspecialchars($project['demo_url']); ?>" target="_blank"
                                            class="action-btn">🎮 Demo</a>
                                    <?php endif; ?>

                                    <?php if ($project['live_preview_url']): ?>
                                        <a href="<?php echo htmlspecialchars($project['live_preview_url']); ?>" target="_blank"
                                            class="action-btn">🌐 Live</a>
                                    <?php endif; ?>

                                    <a href="portfolio.php?action=edit_project&id=<?php echo $project['id']; ?>"
                                        class="action-btn">✏️ Edit</a>
                                    <a href="portfolio.php?action=delete_project&id=<?php echo $project['id']; ?>"
                                        class="action-btn"
                                        onclick="return confirm('Are you sure you want to delete this project?')">🗑️ Delete</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>" class="page-link">← Previous</a>
                    <?php endif; ?>

                    <?php
                    for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++):
                        ?>
                        <a href="?page=<?php echo $i; ?>" class="page-link <?php echo $i == $page ? 'current' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>" class="page-link">Next →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>