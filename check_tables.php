<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
if ($conn->connect_error)
    die("Failed: " . $conn->connect_error);

echo "TABLES:\n";
$res = $conn->query("SHOW TABLES");
while ($row = $res->fetch_row()) {
    echo $row[0] . "\n";
}
$conn->close();
?>