<?php
// =========================================================================
// CASE STUDIES LIST VIEW
// =========================================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['role'] ?? 'guest';

// Pagination
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page - 1) * $limit;

// Get case studies
$case_studies = get_user_case_studies($user_id, $limit, $offset);
$total_case_studies = count(get_user_case_studies($user_id, -1));
$total_pages = ceil($total_case_studies / $limit);

$success_message = $_GET['success'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Studies - Sam Tech Hub</title>
    <style>
        :root {
            --glow-color: #00fffd;
            --dark-bg: #0a0a0a;
            --accent-color: #8a2be2;
            --text-primary: #ffffff;
            --text-secondary: #b0b0b0;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }

        .title {
            font-size: 2.5rem;
            color: var(--glow-color);
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: 1px solid var(--glow-color);
            background: transparent;
            color: var(--glow-color);
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--glow-color);
            color: var(--dark-bg);
            box-shadow: 0 0 15px var(--glow-color);
        }

        .btn-primary {
            background: var(--glow-color);
            color: var(--dark-bg);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 255, 253, 0.2);
            border-radius: 15px;
            padding: 1.5rem;
            transition: 0.3s;
        }

        .card:hover {
            border-color: var(--glow-color);
            transform: translateY(-5px);
        }

        .card-title {
            font-size: 1.5rem;
            color: var(--glow-color);
            margin-bottom: 1rem;
        }

        .card-desc {
            color: var(--text-secondary);
            margin-bottom: 1.5rem;
        }

        .card-actions {
            display: flex;
            gap: 1rem;
        }

        .success-msg {
            background: rgba(39, 174, 96, 0.2);
            border: 1px solid #27ae60;
            color: #27ae60;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <div class="container">
            <div class="header">
                <h1 class="title">Case Studies</h1>
                <a href="portfolio.php?action=create_case_study" class="btn btn-primary">+ New Case Study</a>
            </div>

            <?php if ($success_message): ?>
                <div class="success-msg">✅ <?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <?php if (empty($case_studies)): ?>
                <div style="text-align: center; padding: 4rem;">
                    <h2>No Case Studies Yet</h2>
                    <p>Click the button above to create your first case study.</p>
                </div>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($case_studies as $cs): ?>
                        <div class="card">
                            <h3 class="card-title"><?php echo htmlspecialchars($cs['title']); ?></h3>
                            <p class="card-desc"><?php echo htmlspecialchars(substr($cs['context'] ?? '', 0, 150)) . '...'; ?>
                            </p>
                            <div class="card-actions">
                                <a href="portfolio.php?action=edit_case_study&id=<?php echo $cs['id']; ?>" class="btn">✏️
                                    Edit</a>
                                <a href="portfolio.php?action=delete_case_study&id=<?php echo $cs['id']; ?>" class="btn"
                                    onclick="return confirm('Delete this case study?')">🗑️ Delete</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>