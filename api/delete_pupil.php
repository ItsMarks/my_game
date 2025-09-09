<?php
// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "admin_web_db";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the id parameter is set in the URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // SQL query to delete the pupil with the given ID
    $sql = "DELETE FROM pupil WHERE id = ?";

    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id); // "i" indicates the parameter is an integer

    if ($stmt->execute()) {
        // Redirect back to the manage pupils page after successful deletion
        header("Location: manage_pupils.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
} else {
    echo "No pupil ID specified.";
}

$conn->close();
?>