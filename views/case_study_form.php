<?php
// =========================================================================
// CASE STUDY FORM VIEW - Corrected Schema
// =========================================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id = $_SESSION['user_id'] ?? null;

$id = $_GET['id'] ?? null;
$case_study = null;
$is_editing = false;

if ($id) {
    $case_study = get_case_study($id, $user_id);
    if ($case_study) {
        $is_editing = true;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id' => $_POST['id'] ?? null,
        'title' => $_POST['title'] ?? '',
        'context' => $_POST['context'] ?? '',
        'constraints' => $_POST['constraints'] ?? '',
        'architecture_decisions' => explode(',', $_POST['architecture_decisions'] ?? ''),
        'trade_offs' => $_POST['trade_offs'] ?? '',
        'outcomes' => $_POST['outcomes'] ?? '',
        'performance_metrics' => explode(',', $_POST['performance_metrics'] ?? ''),
        'project_id' => $_POST['project_id'] ?? '',
        'featured' => isset($_POST['featured']),
        'published' => isset($_POST['published'])
    ];

    if (save_case_study($data, $user_id)) {
        header("Location: portfolio.php?action=case_studies&success=Case study saved!");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $is_editing ? 'Edit' : 'Create'; ?> Case Study - Sam Tech Hub</title>
    <style>
        :root {
            --glow-color: #00fffd;
            --dark-bg: #0a0a0a;
            --text-primary: #ffffff;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: var(--dark-bg);
            color: var(--text-primary);
            padding: 2rem;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--glow-color);
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(0, 255, 253, 0.3);
            color: #fff;
            border-radius: 8px;
            font-size: 1rem;
        }

        textarea {
            resize: vertical;
        }

        .btn {
            padding: 1rem 2.5rem;
            background: var(--glow-color);
            color: #000;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
        }

        .btn:hover {
            box-shadow: 0 0 20px var(--glow-color);
            transform: translateY(-2px);
        }

        .checkbox-group {
            display: flex;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox-item input {
            width: auto;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <div class="container">
            <h1><?php echo $is_editing ? 'Edit' : 'Create'; ?> Case Study</h1>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $case_study['id'] ?? ''; ?>">

                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars($case_study['title'] ?? ''); ?>"
                        required placeholder="e.g. Scaling Microservices for High-Traffic E-commerce">
                </div>

                <div class="form-group">
                    <label>Context</label>
                    <textarea name="context" rows="4"
                        placeholder="Describe the background and problem..."><?php echo htmlspecialchars($case_study['context'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Constraints</label>
                    <textarea name="constraints" rows="3"
                        placeholder="Time, budget, or technical limitations..."><?php echo htmlspecialchars($case_study['constraints'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Architecture Decisions (comma separated)</label>
                    <input type="text" name="architecture_decisions"
                        value="<?php echo htmlspecialchars(implode(',', json_decode($case_study['architecture_decisions'] ?? '[]', true))); ?>"
                        placeholder="e.g. Event Sourcing, CQRS, Reactivity">
                </div>

                <div class="form-group">
                    <label>Trade-offs</label>
                    <textarea name="trade_offs" rows="3"
                        placeholder="What was sacrificed and why?"><?php echo htmlspecialchars($case_study['trade_offs'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Outcomes</label>
                    <textarea name="outcomes" rows="3"
                        placeholder="Business or technical results..."><?php echo htmlspecialchars($case_study['outcomes'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Performance Metrics (comma separated)</label>
                    <input type="text" name="performance_metrics"
                        value="<?php echo htmlspecialchars(implode(',', json_decode($case_study['performance_metrics'] ?? '[]', true))); ?>"
                        placeholder="e.g. 50% CPU reduction, 200ms latency improvement">
                </div>

                <div class="form-group">
                    <label>Project ID (Optional)</label>
                    <input type="number" name="project_id"
                        value="<?php echo htmlspecialchars($case_study['project_id'] ?? ''); ?>"
                        placeholder="Link to an existing project ID">
                </div>

                <div class="checkbox-group">
                    <div class="checkbox-item">
                        <input type="checkbox" name="featured" id="featured" <?php echo ($case_study['featured'] ?? false) ? 'checked' : ''; ?>>
                        <label for="featured">Featured</label>
                    </div>
                    <div class="checkbox-item">
                        <input type="checkbox" name="published" id="published" <?php echo ($case_study['published'] ?? true) ? 'checked' : ''; ?>>
                        <label for="published">Published</label>
                    </div>
                </div>

                <button type="submit" class="btn"><?php echo $is_editing ? 'Update' : 'Create'; ?> Case Study</button>
                <a href="portfolio.php?action=case_studies"
                    style="color: #ccc; margin-left: 1.5rem; text-decoration: none;">Cancel</a>
            </form>
        </div>
    </div>
</body>

</html>