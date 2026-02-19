<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
if ($conn->connect_error)
    die("Failed: " . $conn->connect_error);

$res = $conn->query("DESCRIBE case_studies");
$fp = fopen('f:/xampp\htdocs/project/schema_case.txt', 'w');
while ($row = $res->fetch_assoc()) {
    fwrite($fp, implode(" | ", $row) . "\n");
}
fclose($fp);
$conn->close();
?>