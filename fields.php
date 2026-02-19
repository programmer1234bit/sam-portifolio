<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
$res = $conn->query("DESCRIBE case_studies");
$fields = [];
while ($row = $res->fetch_assoc())
    $fields[] = $row['Field'];
echo implode(", ", $fields);
?>