<?php
// Include the database connection script
include 'db_connection.php';

$question = null;
$message = "";
$error = "";

// Handle POST request to update the question
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id = $_POST['id'];
    $question_text = $_POST['question_text'];
    $correct_answer = $_POST['correct_answer'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $category = $_POST['category']; // New line to get the category

    // Prepare statement and check for errors
    $stmt = $conn->prepare("UPDATE questions SET question_text = ?, correct_answer = ?, option_a = ?, option_b = ?, option_c = ?, category = ? WHERE id = ?");
    if ($stmt === false) {
        $error = "Error preparing update statement: " . $conn->error;
    } else {
        // Updated bind_param to include the new category and question ID
        $stmt->bind_param("ssssssi", $question_text, $correct_answer, $option_a, $option_b, $option_c, $category, $id);

        if ($stmt->execute()) {
            $message = "Question updated successfully!";
        } else {
            $error = "Error updating record: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle GET request to fetch the question for the form
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare statement and check for errors
    // Updated query to also select the 'category' field
    $stmt = $conn->prepare("SELECT id, question_text, correct_answer, option_a, option_b, option_c, category FROM questions WHERE id = ?");
    if ($stmt === false) {
        $error = "Error preparing fetch statement: " . $conn->error;
    } else {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $question = $result->fetch_assoc();
        } else {
            $error = "Question not found!";
        }
        $stmt->close();
    }
} else if ($_SERVER["REQUEST_METHOD"] != "POST") {
    $error = "No question ID provided.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Question</title>
    <!-- Include Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Include Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 antialiased">

<div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <div class="sidebar bg-gray-800 text-white w-64 flex flex-col h-full">
        <!-- Logo/Header -->
        <div class="p-4 border-b border-gray-700">
            <h1 class="text-xl font-bold">Admin Panel</h1>
        </div>

        <nav class="flex-1 overflow-y-auto scrollbar-hide">
            <ul class="p-4 space-y-2">
                <li>
                    <a href="index.php" class="flex items-center p-3 text-sm font-semibold text-gray-400 rounded-lg hover:bg-gray-700 transition-colors duration-200">
                        <i class="fas fa-chart-bar w-5 mr-3 text-center"></i>
                        Statistics
                    </a>
                </li>
                <li>
                    <a href="game_permission.php" class="flex items-center p-3 text-sm font-semibold text-gray-400 rounded-lg hover:bg-gray-700 transition-colors duration-200">
                        <i class="fas fa-gamepad w-5 mr-3 text-center"></i>
                        Game Permissions
                    </a>
                </li>
                <li>
                    <a href="manage_questions.php" class="flex items-center p-3 text-sm font-semibold text-white bg-blue-600 rounded-lg shadow-md transition-colors duration-200">
                        <i class="fas fa-book w-5 mr-3 text-center"></i>
                        Management
                    </a>
                </li>
                <li>
                    <a href="view_progress.php" class="flex items-center p-3 text-sm font-semibold text-gray-400 rounded-lg hover:bg-gray-700 transition-colors duration-200">
                        <i class="fas fa-tasks w-5 mr-3 text-center"></i>
                        View Progress
                    </a>
                </li>
                <li>
                    <a href="user_approval.php" class="flex items-center p-3 text-sm font-semibold text-gray-400 rounded-lg hover:bg-gray-700 transition-colors duration-200">
                        <i class="fas fa-user-check w-5 mr-3 text-center"></i>
                        User Permission and Approval
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Logout button -->
        <div class="p-4 border-t border-gray-700">
            <a href="logout.php" class="flex items-center p-3 text-sm font-semibold text-red-600 rounded-lg hover:bg-red-50 transition-colors duration-200">
                <i class="fas fa-sign-out-alt w-5 mr-3 text-center"></i>
                Logout
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-4xl font-bold text-gray-800 mb-6">Edit Question</h1>

            <?php if (!empty($message)): ?>
                <div class="p-4 mb-4 text-base text-green-700 bg-green-100 rounded-lg border border-green-200" role="alert">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="p-4 mb-4 text-base text-red-700 bg-red-100 rounded-lg border border-red-200" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="bg-white shadow-md rounded-lg p-6">
                <?php if ($question): ?>
                    <form action="edit_question.php" method="POST" class="space-y-4">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($question['id']); ?>">
                        
                        <div>
                            <label for="question_text" class="block text-base font-medium text-gray-700">Question:</label>
                            <textarea id="question_text" name="question_text" rows="3" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" required><?php echo htmlspecialchars($question['question_text']); ?></textarea>
                        </div>
                        
                        <div>
                            <label for="category" class="block text-base font-medium text-gray-700">Category:</label>
                            <select id="category" name="category" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" required>
                                <option value="alphabet" <?php echo ($question['category'] == 'alphabet') ? 'selected' : ''; ?>>Alphabet Questions</option>
                                <option value="numbers" <?php echo ($question['category'] == 'numbers') ? 'selected' : ''; ?>>Number Questions</option>
                                <option value="colors" <?php echo ($question['category'] == 'colors') ? 'selected' : ''; ?>>Colors Questions</option>
                                <option value="shapes" <?php echo ($question['category'] == 'shapes') ? 'selected' : ''; ?>>Shapes Questions</option>
                                <option value="body_parts" <?php echo ($question['category'] == 'body_parts') ? 'selected' : ''; ?>>Body Parts Questions</option>
                            </select>
                        </div>

                        <div>
                            <label for="correct_answer" class="block text-base font-medium text-gray-700">Correct Answer:</label>
                            <input type="text" id="correct_answer" name="correct_answer" value="<?php echo htmlspecialchars($question['correct_answer']); ?>" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="option_a" class="block text-base font-medium text-gray-700">Option A:</label>
                                <input type="text" id="option_a" name="option_a" value="<?php echo htmlspecialchars($question['option_a']); ?>" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                            </div>

                            <div>
                                <label for="option_b" class="block text-base font-medium text-gray-700">Option B:</label>
                                <input type="text" id="option_b" name="option_b" value="<?php echo htmlspecialchars($question['option_b']); ?>" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                            </div>

                            <div>
                                <label for="option_c" class="block text-base font-medium text-gray-700">Option C:</label>
                                <input type="text" id="option_c" name="option_c" value="<?php echo htmlspecialchars($question['option_c']); ?>" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base">
                            </div>
                        </div>
                        
                        <div>
                            <button type="submit" class="w-full px-4 py-2 text-base font-semibold text-white bg-indigo-600 rounded-md shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                                Update Question
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="text-base text-gray-500">No question found to edit. Please return to the <a href="manage_questions.php" class="text-indigo-600 hover:text-indigo-900">management page</a>.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

</body>
</html>
