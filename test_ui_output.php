<?php
session_start();
$_SESSION['user_id'] = 2;
$_SESSION['username'] = 'admin';
$_SESSION['role'] = 'admin';

require_once 'portfolio.php';

// Capture output of the projects action
ob_start();
$_GET['action'] = 'projects';
include 'portfolio.php';
$html = ob_get_clean();

// Save to file for inspection
file_put_contents('f:/xampp/htdocs/project/ui_output_admin.html', $html);
echo "HTML captured to ui_output_admin.html\n";

// Also check the $projects variable directly
global $projects;
echo "Projects count in variable: " . count($projects) . "\n";
?>