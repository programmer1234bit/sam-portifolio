<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
if ($conn->connect_error)
    die("Failed: " . $conn->connect_error);
$res = $conn->query("DESCRIBE case_studies");
echo "FIELD | TYPE | NULL | KEY | DEFAULT | EXTRA\n";
while ($row = $res->fetch_assoc()) {
    echo "{$row['Field']} | {$row['Type']} | {$row['Null']} | {$row['Key']} | {$row['Default']} | {$row['Extra']}\n";
}
?>