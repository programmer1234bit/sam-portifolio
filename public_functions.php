<?php
// =========================================================================
// PUBLIC PORTFOLIO FUNCTIONS (No auth required)
// =========================================================================

require_once __DIR__ . '/config/config.php';

// Establish database connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset(DB_CHARSET);

function get_published_projects($limit = 50)
{
    global $conn;
    $sql = "SELECT p.*, u.username as author_name FROM projects p JOIN users u ON p.author_id = u.id WHERE p.published = 1 ORDER BY p.featured DESC, p.created_at DESC";
    if ($limit > 0) {
        $sql .= " LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
    } else {
        $stmt = $conn->prepare($sql);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function get_published_case_studies($limit = 50)
{
    global $conn;
    $sql = "SELECT c.*, u.username as author_name FROM case_studies c JOIN users u ON c.author_id = u.id WHERE c.published = 1 ORDER BY c.featured DESC, c.created_at DESC";
    if ($limit > 0) {
        $sql .= " LIMIT ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $limit);
    } else {
        $stmt = $conn->prepare($sql);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>