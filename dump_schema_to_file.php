<?php
require_once 'config/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

ob_start();

echo "--- projects SCHEMA ---\n";
$res = $conn->query("DESCRIBE projects");
while ($row = $res->fetch_assoc()) {
    print_r($row);
}

echo "\n--- users SCHEMA ---\n";
$res = $conn->query("DESCRIBE users");
while ($row = $res->fetch_assoc()) {
    print_r($row);
}

$output = ob_get_clean();
file_put_contents('schema_output.txt', $output);
echo "Schema written to schema_output.txt\n";

$conn->close();
?>