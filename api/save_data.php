<?php
// my_game/save_data.php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_web_db"; // Use the correct database name from your view_progress.php file

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Connection failed: " . $conn->connect_error]));
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['user_id']) || !isset($data['game_data'])) {
    die(json_encode(["success" => false, "error" => "Missing user_id or game_data."]));
}

$user_id = $data['user_id'];
$game_data_json = json_encode($data['game_data']);

// Check if a record for the user_id already exists
$sql_check = "SELECT id FROM user_progress WHERE user_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $user_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    // User exists, update the game_data
    $sql_update = "UPDATE user_progress SET game_data = ? WHERE user_id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ss", $game_data_json, $user_id);
    
    if ($stmt_update->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "Update failed: " . $stmt_update->error]);
    }
    $stmt_update->close();
} else {
    // New user, insert a new record
    $sql_insert = "INSERT INTO user_progress (user_id, game_data) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ss", $user_id, $game_data_json);

    if ($stmt_insert->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => "Insert failed: " . $stmt_insert->error]);
    }
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();
?>