<?php
header('Content-Type: application/json');

// Include your database connection script.
include 'db_connection.php';

$questions = [];

// Get the category from the URL parameter.
// If the parameter is not set, use a default value or return an error.
$category = isset($_GET['category']) ? $_GET['category'] : null;

// Validate that a category was provided.
if ($category === null) {
    http_response_code(400); // Bad Request
    echo json_encode(["error" => "Category parameter is missing."]);
    exit();
}

// Prepare a parameterized SQL query to select questions based on the category.
$sql = "SELECT question_text, correct_answer, option_a, option_b, option_c FROM questions WHERE category = ?";
$stmt = $conn->prepare($sql);

// Bind the category parameter to the query to prevent SQL injection.
$stmt->bind_param("s", $category);

// Execute the statement.
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows > 0) {
    // Loop through each row and build the questions array.
    while($row = $result->fetch_assoc()) {
        $options = [];
        // Add options to an array, ensuring they are not empty.
        if (!empty($row['option_a']) && $row['option_a'] != $row['correct_answer']) $options[] = $row['option_a'];
        if (!empty($row['option_b']) && $row['option_b'] != $row['correct_answer']) $options[] = $row['option_b'];
        if (!empty($row['option_c']) && $row['option_c'] != $row['correct_answer']) $options[] = $row['option_c'];
        
        // Add the correct answer back to the options array.
        $options[] = $row['correct_answer'];
        
        // Shuffle the options to randomize their order.
        shuffle($options);

        // Create a new question object and add it to the questions array.
        $question = [
            "question" => $row['question_text'],
            "options" => $options,
            "answer" => $row['correct_answer']
        ];
        $questions[] = $question;
    }
}

// Close the statement and database connection.
$stmt->close();
$conn->close();

// Output the final JSON string.
echo json_encode($questions);

?>