<?php
// Set the content type to JSON to ensure a clean response
header('Content-Type: application/json');

// ===========================================================================
// Database Connection & Update Logic
// ===========================================================================

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_web_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If connection fails, log the error and exit with a JSON error message.
    error_log("Connection failed: " . $conn->connect_error);
    http_response_code(500); // Internal Server Error
    echo json_encode(['success' => false, 'error' => "Connection failed: " . $conn->connect_error]);
    exit();
}

// Check if the request method is a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get and validate the input data
    if (isset($_POST['game_name']) && isset($_POST['is_enabled'])) {
        $game_name = $_POST['game_name'];
        // Convert the 'is_enabled' value to an integer (0 or 1)
        $is_enabled = intval($_POST['is_enabled']);

        // Prepare an update statement to prevent SQL injection.
        $sql = "UPDATE game_permissions SET is_enabled = ? WHERE game_name = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            // Bind the parameters to the statement
            $stmt->bind_param("is", $is_enabled, $game_name);
            
            // Execute the statement
            if ($stmt->execute()) {
                // Check if any rows were actually updated
                if ($stmt->affected_rows > 0) {
                    // Success: send a JSON success response
                    echo json_encode(['success' => true, 'message' => "Game permission updated successfully.", 'affected_rows' => $stmt->affected_rows]);
                } else {
                    // Success but no rows were updated (e.g., game was already in the requested state)
                    echo json_encode(['success' => true, 'message' => "No changes were made. Game is already in the requested state.", 'affected_rows' => 0]);
                }
            } else {
                // Execution failed, send a JSON error response
                http_response_code(500); // Internal Server Error
                echo json_encode(['success' => false, 'error' => "Error executing statement: " . $stmt->error]);
            }
            
            // Close the prepared statement
            $stmt->close();
        } else {
            // Statement preparation failed, send a JSON error response
            http_response_code(500); // Internal Server Error
            echo json_encode(['success' => false, 'error' => "Error preparing statement: " . $conn->error]);
        }
    } else {
        // Missing parameters, send a JSON error response
        http_response_code(400); // Bad Request
        echo json_encode(['success' => false, 'error' => "Error: Missing parameters."]);
    }
} else {
    // Invalid request method, send a JSON error response
    http_response_code(405); // Method Not Allowed
    echo json_encode(['success' => false, 'error' => "Error: Invalid request method."]);
}

// Close the database connection
$conn->close();
exit;
?>