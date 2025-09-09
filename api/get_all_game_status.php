<?php
// my_game/get_all_game_status.php
header('Content-Type: application/json');

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_web_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check for a database connection error first
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

// Query to get all games and their 'is_enabled' status
// We are now using the correct column name 'is_enabled' from your database table.
$sql = "SELECT game_name, is_enabled FROM game_permissions";
$result = $conn->query($sql);

$permissions = [];
// Now, we check if the query was successful before proceeding.
// The query() method returns 'false' on failure, which prevents the "num_rows" error.
if ($result !== false) {
    if ($result->num_rows > 0) {
        // Fetch all rows and build a dictionary
        while($row = $result->fetch_assoc()) {
            // Convert the integer value (0 or 1) to a boolean (false or true).
            // The Godot script expects a boolean value.
            $is_enabled = ($row['is_enabled'] == 1);
            $permissions[$row['game_name']] = $is_enabled;
        }
    }
    // Return the permissions as a JSON object with the expected format
    echo json_encode([
        'success' => true,
        'permissions' => $permissions
    ]);
} else {
    // If the query failed, return a JSON error instead of a PHP warning.
    echo json_encode([
        'success' => false,
        'error' => 'SQL query failed: ' . $conn->error
    ]);
}

// It is good practice to close the database connection
$conn->close();
