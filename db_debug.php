<?php
$conn = new mysqli('localhost', 'root', '', 'sam_tech_hub');
if ($conn->connect_error)
    die("Failed: " . $conn->connect_error);

echo "USERS:\n";
$res = $conn->query("SELECT id, username, role FROM users");
while ($row = $res->fetch_assoc()) {
    echo json_encode($row) . "\n";
}

echo "\nPROJECTS:\n";
$res = $conn->query("SELECT p.id, p.title, p.author_id, u.username as author_name, p.created_at FROM projects p JOIN users u ON p.author_id = u.id ORDER BY p.id DESC");
while ($row = $res->fetch_assoc()) {
    echo json_encode($row) . "\n";
}
$conn->close();
?>