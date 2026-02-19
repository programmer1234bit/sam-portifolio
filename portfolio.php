<?php
// =========================================================================
// HELPER FUNCTIONS
// =========================================================================

function generate_slug($title)
{
    $slug = strtolower($title);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

function sanitize_input($input)
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function redirect($url, $message = '', $type = 'success')
{
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header("Location: $url");
    exit();
}

// =========================================================================
// PORTFOLIO.PHP - Strategic Technical Portfolio Management System
// Handles projects, case studies, services, and media management
// =========================================================================

session_start();
require_once 'config/config.php';

// Database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset(DB_CHARSET);

// Check authentication
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? 'guest';
$user_id = $_SESSION['user_id'] ?? null;

// Permission check
function has_permission($required_role)
{
    global $user_role;
    $roles = ['guest' => 0, 'user' => 1, 'admin' => 2];
    return ($roles[$user_role] ?? 0) >= $roles[$required_role];
}

// Redirect if not logged in
if (!$is_logged_in) {
    header("Location: login.php");
    exit();
}

// Handle actions
$action = $_GET['action'] ?? 'dashboard';

switch ($action) {
    case 'dashboard':
        require_once __DIR__ . '/views/portfolio_dashboard.php';
        break;

    case 'projects':
        require_once __DIR__ . '/views/projects_list.php';
        break;

    case 'create_project':
        if (has_permission('user')) {
            require_once __DIR__ . '/views/project_form.php';
        } else {
            header("Location: portfolio.php?action=dashboard");
        }
        break;

    case 'edit_project':
        if (has_permission('user')) {
            $project_id = $_GET['id'] ?? 0;
            require_once __DIR__ . '/views/project_form.php';
        } else {
            header("Location: portfolio.php?action=dashboard");
        }
        break;

    case 'delete_project':
        if (has_permission('user')) {
            $project_id = $_GET['id'] ?? 0;
            delete_project($project_id, $user_id);
        }
        header("Location: portfolio.php?action=projects");
        break;

    case 'case_studies':
        require_once __DIR__ . '/views/case_studies_list.php';
        break;

    case 'create_case_study':
        if (has_permission('user')) {
            require_once __DIR__ . '/views/case_study_form.php';
        } else {
            header("Location: portfolio.php?action=dashboard");
        }
        break;

    case 'edit_case_study':
        if (has_permission('user')) {
            $id = $_GET['id'] ?? 0;
            require_once __DIR__ . '/views/case_study_form.php';
        } else {
            header("Location: portfolio.php?action=dashboard");
        }
        break;

    case 'delete_case_study':
        if (has_permission('user')) {
            $id = $_GET['id'] ?? 0;
            delete_case_study($id, $user_id);
        }
        header("Location: portfolio.php?action=case_studies");
        break;

    case 'services':
        require_once __DIR__ . '/views/services_list.php';
        break;

    case 'create_service':
        if (has_permission('user')) {
            require_once __DIR__ . '/views/service_form.php';
        } else {
            header("Location: portfolio.php?action=dashboard");
        }
        break;

    case 'testimonials':
        require_once __DIR__ . '/views/testimonials_list.php';
        break;

    case 'create_testimonial':
        if (has_permission('user')) {
            require_once __DIR__ . '/views/testimonial_form.php';
        } else {
            header("Location: portfolio.php?action=dashboard");
        }
        break;

    case 'media':
        require_once __DIR__ . '/views/media_library.php';
        break;

    default:
        require_once __DIR__ . '/views/portfolio_dashboard.php';
        break;
}

// =========================================================================
// HELPER FUNCTIONS
// =========================================================================

function delete_project($project_id, $user_id)
{
    global $conn;

    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ? AND author_id = ?");
    $stmt->bind_param("ii", $project_id, $user_id);
    return $stmt->execute();
}

function get_user_projects($user_id, $limit = 10, $offset = 0)
{
    global $conn;
    $user_role = $_SESSION['role'] ?? 'guest';

    // Base query
    $sql = "
        SELECT p.*, u.username as author_name 
        FROM projects p 
        JOIN users u ON p.author_id = u.id 
    ";

    // Admins see everything, users only see their own
    if ($user_role !== 'admin') {
        $sql .= " WHERE p.author_id = ? ";
    }

    $sql .= " ORDER BY p.created_at DESC ";

    if ($limit !== -1) {
        $sql .= " LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        if ($user_role !== 'admin') {
            $stmt->bind_param("iii", $user_id, $limit, $offset);
        } else {
            $stmt->bind_param("ii", $limit, $offset);
        }
    } else {
        $stmt = $conn->prepare($sql);
        if ($user_role !== 'admin') {
            $stmt->bind_param("i", $user_id);
        }
    }

    if (isset($stmt)) {
        $stmt->execute();
        $results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        return $results;
    } else {
        $res = $conn->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}

function get_user_case_studies($user_id, $limit = 10, $offset = 0)
{
    global $conn;
    $user_role = $_SESSION['role'] ?? 'guest';

    $sql = "SELECT c.*, u.username as author_name FROM case_studies c JOIN users u ON c.author_id = u.id ";
    if ($user_role !== 'admin') {
        $sql .= " WHERE c.author_id = ? ";
    }
    $sql .= " ORDER BY c.created_at DESC ";

    if ($limit !== -1) {
        $sql .= " LIMIT ? OFFSET ?";
        $stmt = $conn->prepare($sql);
        if ($user_role !== 'admin') {
            $stmt->bind_param("iii", $user_id, $limit, $offset);
        } else {
            $stmt->bind_param("ii", $limit, $offset);
        }
    } else {
        $stmt = $conn->prepare($sql);
        if ($user_role !== 'admin') {
            $stmt->bind_param("i", $user_id);
        }
    }

    if (isset($stmt)) {
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $res = $conn->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }
}

function delete_case_study($id, $user_id)
{
    global $conn;
    $stmt = $conn->prepare("DELETE FROM case_studies WHERE id = ? AND author_id = ?");
    $stmt->bind_param("ii", $id, $user_id);
    return $stmt->execute();
}

function get_case_study($id, $user_id = null)
{
    global $conn;
    $sql = "SELECT * FROM case_studies WHERE id = ?";
    if ($user_id) {
        $sql .= " AND author_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id, $user_id);
    } else {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function save_case_study($data, $user_id)
{
    global $conn;
    $slug = generate_slug($data['title']);

    if (!empty($data['id'])) {
        $stmt = $conn->prepare("
            UPDATE case_studies SET 
                title = ?, slug = ?, context = ?, constraints = ?, 
                architecture_decisions = ?, trade_offs = ?, outcomes = ?, 
                performance_metrics = ?, project_id = ?, featured = ?, published = ?
            WHERE id = ? AND author_id = ?
        ");

        $metrics_json = json_encode($data['performance_metrics'] ?? []);
        $arch_json = json_encode($data['architecture_decisions'] ?? []);
        $project_id = !empty($data['project_id']) ? intval($data['project_id']) : null;
        $featured = !empty($data['featured']) ? 1 : 0;
        $published = !empty($data['published']) ? 1 : 0;

        $stmt->bind_param(
            "ssssssssiiiii",
            $data['title'],
            $slug,
            $data['context'],
            $data['constraints'],
            $arch_json,
            $data['trade_offs'],
            $data['outcomes'],
            $metrics_json,
            $project_id,
            $featured,
            $published,
            $data['id'],
            $user_id
        );
        return $stmt->execute();
    } else {
        $stmt = $conn->prepare("
            INSERT INTO case_studies (
                title, slug, context, constraints, architecture_decisions, 
                trade_offs, outcomes, performance_metrics, project_id, 
                featured, published, author_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $metrics_json = json_encode($data['performance_metrics'] ?? []);
        $arch_json = json_encode($data['architecture_decisions'] ?? []);
        $project_id = !empty($data['project_id']) ? intval($data['project_id']) : null;
        $featured = !empty($data['featured']) ? 1 : 0;
        $published = !empty($data['published']) ? 1 : 0;

        $stmt->bind_param(
            "ssssssssiiii",
            $data['title'],
            $slug,
            $data['context'],
            $data['constraints'],
            $arch_json,
            $data['trade_offs'],
            $data['outcomes'],
            $metrics_json,
            $project_id,
            $featured,
            $published,
            $user_id
        );
        return $stmt->execute();
    }
}
function get_project($project_id, $user_id = null)
{
    global $conn;

    $sql = "
        SELECT p.*, u.username as author_name, u.github_username
        FROM projects p 
        JOIN users u ON p.author_id = u.id 
        WHERE p.id = ?
    ";

    if ($user_id) {
        $sql .= " AND (p.published = TRUE OR p.author_id = ?)";
    } else {
        $sql .= " AND p.published = TRUE";
    }

    $stmt = $conn->prepare($sql);
    if ($user_id) {
        $stmt->bind_param("ii", $project_id, $user_id);
    } else {
        $stmt->bind_param("i", $project_id);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function get_project_media($project_id)
{
    global $conn;

    $stmt = $conn->prepare("
        SELECT * FROM project_media 
        WHERE project_id = ? 
        ORDER BY display_order ASC, created_at ASC
    ");
    $stmt->bind_param("i", $project_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_case_studies($user_id, $limit = 10, $offset = 0)
{
    global $conn;

    $stmt = $conn->prepare("
        SELECT cs.*, u.username as author_name 
        FROM case_studies cs 
        JOIN users u ON cs.author_id = u.id 
        WHERE cs.author_id = ? 
        ORDER BY cs.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("iii", $user_id, $limit, $offset);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_services($user_id, $limit = 10, $offset = 0)
{
    global $conn;

    $stmt = $conn->prepare("
        SELECT s.*, u.username as author_name 
        FROM services s 
        JOIN users u ON s.author_id = u.id 
        WHERE s.author_id = ? 
        ORDER BY s.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("iii", $user_id, $limit, $offset);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_testimonials($user_id, $limit = 10, $offset = 0)
{
    global $conn;

    $stmt = $conn->prepare("
        SELECT t.*, u.username as author_name 
        FROM testimonials t 
        JOIN users u ON t.author_id = u.id 
        WHERE t.author_id = ? 
        ORDER BY t.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $stmt->bind_param("iii", $user_id, $limit, $offset);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function save_project($data, $user_id)
{
    global $conn;

    $slug = strtolower($data['title']);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    if (!empty($data['id'])) {
        // Update existing project
        $stmt = $conn->prepare("
            UPDATE projects SET 
                title = ?, slug = ?, problem_statement = ?, solution_overview = ?, 
                system_architecture = ?, tech_stack = ?, github_url = ?, demo_url = ?,
                live_preview_url = ?, performance_metrics = ?, challenges = ?, 
                lessons_learned = ?, featured = ?, published = ?
            WHERE id = ? AND author_id = ?
        ");

        // Encode JSON fields to variables first
        $system_architecture_json = json_encode($data['system_architecture'] ?? []);
        $tech_stack_json = json_encode($data['tech_stack'] ?? []);
        $performance_metrics_json = json_encode($data['performance_metrics'] ?? []);

        $stmt->bind_param(
            "ssssssssssssiiii",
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
            $data['id'],
            $user_id
        );

        $result = $stmt->execute();
        if (!$result) {
            error_log("Update project failed: " . $stmt->error);
        }
        return $result;
    } else {
        // Create new project
        $stmt = $conn->prepare("
            INSERT INTO projects (
                title, slug, problem_statement, solution_overview, system_architecture,
                tech_stack, github_url, demo_url, live_preview_url, performance_metrics,
                challenges, lessons_learned, featured, published, author_id
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        // Encode JSON fields to variables first
        $system_architecture_json = json_encode($data['system_architecture'] ?? []);
        $tech_stack_json = json_encode($data['tech_stack'] ?? []);
        $performance_metrics_json = json_encode($data['performance_metrics'] ?? []);

        $stmt->bind_param(
            "ssssssssssssiii",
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

        $result = $stmt->execute();
        if (!$result) {
            error_log("Insert project failed: " . $stmt->error);
        } else {
            error_log("Project inserted successfully. ID: " . $conn->insert_id . " for User: " . $user_id);
        }
        return $result;
    }
}


// Don't close connection here - let the calling scripts handle it
// $conn->close();
?>