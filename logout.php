<?php
// =========================================================================
// logout.php - Simple script to end the user session.
// =========================================================================
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to the home page as a guest
header("Location: index.php");
exit();
?>