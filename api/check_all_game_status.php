<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_web_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(['error' => 'Connection failed: ' . $conn->connect_error]);
    exit;
}

$sql = "SELECT game_name, is_enabled FROM game_permissions";
$result = $conn->query($sql);

$all_game_statuses = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $all_game_statuses[$row['game_name']] = (int)$row['is_enabled'];
    }
}

echo json_encode($all_game_statuses);

$conn->close();
?>