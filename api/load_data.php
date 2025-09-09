<?php
// my_game/load_data.php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_web_db"; // Use the correct database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Connection failed: " . $conn->connect_error]));
}

if (!isset($_GET['user_id'])) {
    die(json_encode(["success" => false, "error" => "User ID is missing."]));
}

$user_id = $_GET['user_id'];

// Select the single game_data column
$sql = "SELECT game_data FROM user_progress WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $game_data = json_decode($row['game_data'], true);
    $response = [
        "success" => true,
        "game_data" => $game_data
    ];
    echo json_encode($response);
} else {
    // CORRECTED: Return 'success' => true but with an empty game_data object.
    // This tells the Godot game that the request was successful, but no existing
    // data was found, so it can initialize a new player's data.
    echo json_encode([
        "success" => true, 
        "game_data" => new stdClass()
    ]);
}

$stmt->close();
$conn->close();
?>
