<?php
// =========================================================================
// SETUP_PORTFOLIO.PHP - Portfolio Database Setup Script
// Creates tables for strategic technical portfolio system
// =========================================================================

require_once 'config/config.php';

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database if not exists
    $conn->query("CREATE DATABASE IF NOT EXISTS `sam_tech_hub` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db(DB_NAME);
    
    // Read and execute portfolio schema
    $sql = file_get_contents('config/portfolio_schema.sql');
    
    // Split SQL statements and execute
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^--/', $statement)) {
            if (!$conn->query($statement)) {
                echo "Error executing: " . $statement . "<br>";
                echo "Error: " . $conn->error . "<br><br>";
            } else {
                echo "✅ Successfully executed: " . substr($statement, 0, 50) . "...<br>";
            }
        }
    }
    
    echo "<br><h3>🎉 Portfolio Database Setup Complete!</h3>";
    echo "<p>Your strategic technical portfolio system is now ready.</p>";
    echo "<p><a href='portfolio.php'>Go to Portfolio Dashboard</a></p>";
    
} catch (Exception $e) {
    die("❌ Setup failed: " . $e->getMessage());
}

$conn->close();
?>
