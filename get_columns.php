<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
$res = $conn->query("DESCRIBE case_studies");
while ($row = $res->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
?>