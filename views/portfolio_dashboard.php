<?php
// =========================================================================
// PORTFOLIO DASHBOARD VIEW - Strategic Engineering Portfolio
// =========================================================================

// Ensure session is started and user_id is available
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? 'guest';

// Calculate portfolio metrics
$projects_count = count(get_user_projects($user_id));
$case_studies_count = count(get_case_studies($user_id));
$services_count = count(get_services($user_id));
$testimonials_count = count(get_testimonials($user_id));

// Get recent items
$recent_projects = get_user_projects($user_id, 5);
$recent_case_studies = get_case_studies($user_id, 3);
$recent_services = get_services($user_id, 3);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Dashboard - Sam Tech Hub</title>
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

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .dashboard-title {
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

        .dashboard-subtitle {
            color: var(--text-secondary);
            font-size: 1.2rem;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .metric-card {
            background: linear-gradient(135deg, rgba(0, 255, 253, 0.1), rgba(138, 43, 226, 0.1));
            border: 1px solid rgba(0, 255, 253, 0.3);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .metric-card::before {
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

        .metric-card:hover {
            transform: translateY(-5px);
            border-color: var(--glow-color);
            box-shadow: 0 15px 30px rgba(0, 255, 253, 0.3);
        }

        .metric-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--glow-color);
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .metric-label {
            color: var(--text-secondary);
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            z-index: 1;
        }

        .content-sections {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .content-section {
            background: rgba(0, 255, 253, 0.05);
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 10px;
            padding: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.5rem;
            color: var(--glow-color);
            text-shadow: 0 0 10px var(--glow-color);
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
            font-size: 0.9rem;
        }

        .btn:hover {
            background: var(--glow-color);
            color: var(--dark-bg);
            box-shadow: 0 0 15px var(--glow-color);
            transform: translateY(-2px);
        }

        .content-list {
            list-style: none;
        }

        .content-item {
            background: rgba(138, 43, 226, 0.1);
            border-left: 3px solid var(--accent-color);
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 0 5px 5px 0;
            transition: all 0.3s;
        }

        .content-item:hover {
            background: rgba(138, 43, 226, 0.2);
            transform: translateX(5px);
        }

        .content-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .content-meta {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 3rem;
        }

        .quick-action-card {
            background: linear-gradient(135deg, var(--darker-bg), var(--dark-bg));
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s;
        }

        .quick-action-card:hover {
            border-color: var(--glow-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 255, 253, 0.2);
        }

        .action-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--glow-color);
        }

        .action-title {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .action-description {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .dashboard-title {
                font-size: 2rem;
            }

            .metrics-grid,
            .content-sections,
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <div class="dashboard-container">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <h1 class="dashboard-title">Engineering Portfolio Dashboard</h1>
                <p class="dashboard-subtitle">Manage your technical projects, case studies, and professional services
                </p>
            </div>

            <!-- Portfolio Metrics -->
            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-number"><?php echo $projects_count; ?></div>
                    <div class="metric-label">Projects</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number"><?php echo $case_studies_count; ?></div>
                    <div class="metric-label">Case Studies</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number"><?php echo $services_count; ?></div>
                    <div class="metric-label">Services</div>
                </div>
                <div class="metric-card">
                    <div class="metric-number"><?php echo $testimonials_count; ?></div>
                    <div class="metric-label">Testimonials</div>
                </div>
            </div>

            <!-- Recent Content -->
            <div class="content-sections">
                <!-- Recent Projects -->
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Recent Projects</h2>
                        <a href="portfolio.php?action=projects" class="btn">View All</a>
                    </div>
                    <ul class="content-list">
                        <?php if (empty($recent_projects)): ?>
                            <li class="content-item">
                                <div class="content-title">No projects yet</div>
                                <div class="content-meta">Start building your portfolio</div>
                            </li>
                        <?php else: ?>
                            <?php foreach ($recent_projects as $project): ?>
                                <li class="content-item">
                                    <div class="content-title"><?php echo htmlspecialchars($project['title']); ?></div>
                                    <div class="content-meta">
                                        Created: <?php echo date('M j, Y', strtotime($project['created_at'])); ?>
                                        <?php if ($project['featured']): ?> • Featured<?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <!-- Recent Case Studies -->
                <div class="content-section">
                    <div class="section-header">
                        <h2 class="section-title">Recent Case Studies</h2>
                        <a href="portfolio.php?action=case_studies" class="btn">View All</a>
                    </div>
                    <ul class="content-list">
                        <?php if (empty($recent_case_studies)): ?>
                            <li class="content-item">
                                <div class="content-title">No case studies yet</div>
                                <div class="content-meta">Document your technical analysis</div>
                            </li>
                        <?php else: ?>
                            <?php foreach ($recent_case_studies as $case_study): ?>
                                <li class="content-item">
                                    <div class="content-title"><?php echo htmlspecialchars($case_study['title']); ?></div>
                                    <div class="content-meta">
                                        Created: <?php echo date('M j, Y', strtotime($case_study['created_at'])); ?>
                                        <?php if ($case_study['featured']): ?> • Featured<?php endif; ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="quick-action-card">
                    <div class="action-icon">🚀</div>
                    <div class="action-title">New Project</div>
                    <div class="action-description">Showcase your technical work</div>
                    <a href="portfolio.php?action=create_project" class="btn" style="margin-top: 1rem;">Create
                        Project</a>
                </div>
                <div class="quick-action-card">
                    <div class="action-icon">🧠</div>
                    <div class="action-title">Case Study</div>
                    <div class="action-description">Document technical analysis</div>
                    <a href="portfolio.php?action=create_case_study" class="btn" style="margin-top: 1rem;">Write Case
                        Study</a>
                </div>
                <div class="quick-action-card">
                    <div class="action-icon">💼</div>
                    <div class="action-title">Service</div>
                    <div class="action-description">Offer professional services</div>
                    <a href="portfolio.php?action=create_service" class="btn" style="margin-top: 1rem;">Add Service</a>
                </div>
                <div class="quick-action-card">
                    <div class="action-icon">📊</div>
                    <div class="action-title">Analytics</div>
                    <div class="action-description">View portfolio performance</div>
                    <a href="portfolio.php?action=analytics" class="btn" style="margin-top: 1rem;">View Analytics</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>