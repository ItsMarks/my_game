<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "my_game_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Return an error or default value if connection fails
    http_response_code(500); // Internal Server Error
    die("Connection failed: " . $conn->connect_error);
}

// Check if the request includes a game name
if (isset($_GET['game_name'])) {
    $game_name = $_GET['game_name'];

    // Prepare a select statement to prevent SQL injection
    $sql = "SELECT is_enabled FROM game_permissions WHERE game_name = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $game_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            // Return '1' for enabled and '0' for disabled
            echo $row['is_enabled'];
        } else {
            // Game not found, return '0' or a default value
            echo "0";
        }

        $stmt->close();
    } else {
        http_response_code(500); // Internal Server Error
        echo "0";
    }
} else {
    // Return a '0' if no game name is provided
    http_response_code(400); // Bad Request
    echo "0";
}

$conn->close();
exit;
?>
