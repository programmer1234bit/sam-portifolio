<?php
session_start();

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Return token as JSON
header('Content-Type: application/json');
echo json_encode(['token' => $_SESSION['csrf_token']]);
?>
