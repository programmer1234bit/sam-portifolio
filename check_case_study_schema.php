<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
if ($conn->connect_error)
    die("Failed: " . $conn->connect_error);

echo "CASE_STUDIES SCHEMA:\n";
$res = $conn->query("DESCRIBE case_studies");
while ($row = $res->fetch_assoc()) {
    print_r($row);
}
$conn->close();
?>