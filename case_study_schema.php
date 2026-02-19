<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
if ($conn->connect_error)
    die("Failed: " . $conn->connect_error);

$res = $conn->query("DESCRIBE case_studies");
$schema = [];
while ($row = $res->fetch_assoc()) {
    $schema[] = $row;
}
echo json_encode($schema, JSON_PRETTY_PRINT);
$conn->close();
?>