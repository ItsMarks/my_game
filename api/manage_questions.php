<?php
// Include the database connection script
include 'db_connection.php';

$message = "";
$error = "";

// Handle ADD operation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $question_text = $_POST['question_text'];
    $correct_answer = $_POST['correct_answer'];
    $option_a = $_POST['option_a'];
    $option_b = $_POST['option_b'];
    $option_c = $_POST['option_c'];
    $category = $_POST['category']; // New line to get the category

    // Prepare statement and check for errors
    $stmt = $conn->prepare("INSERT INTO questions (question_text, correct_answer, option_a, option_b, option_c, category) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        $error = "Error preparing add statement: " . $conn->error;
    } else {
        // Updated bind_param to include the new category
        $stmt->bind_param("ssssss", $question_text, $correct_answer, $option_a, $option_b, $option_c, $category);

        if ($stmt->execute()) {
            $message = "New question added successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Handle DELETE operation
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare statement and check for errors
    $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
    if ($stmt === false) {
        $error = "Error preparing delete statement: " . $conn->error;
    } else {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $message = "Question deleted successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Questions</title>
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
            <h1 class="text-xl font-bold">Dashboard</h1>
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
        <div class="max-w-6xl mx-auto">
            <h1 class="text-4xl font-bold text-gray-800 mb-6">Question Management</h1>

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

            <!-- Current Questions Section -->
            <div class="bg-white shadow-md rounded-lg p-6 mb-8">
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">Current Questions</h2>
                <?php
                $sql = "SELECT id, question_text, correct_answer, option_a, option_b, option_c, category FROM questions ORDER BY id DESC"; // Updated query
                $result = $conn->query($sql);

                // Check for query errors
                if ($result === false) {
                    echo "<div class='p-4 text-base text-red-700 bg-red-100 rounded-lg border border-red-200' role='alert'>Error retrieving questions: " . $conn->error . "</div>";
                } elseif ($result->num_rows > 0) {
                    echo "<div class='overflow-x-auto'>";
                    echo "<table class='min-w-full divide-y divide-gray-200 rounded-lg'>";
                    echo "<thead class='bg-gray-50'>";
                    echo "<tr>";
                    echo "<th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-tl-lg'>ID</th>";
                    echo "<th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Question</th>";
                    echo "<th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Correct Answer</th>";
                    echo "<th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Options</th>";
                    echo "<th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider'>Category</th>"; // New header
                    echo "<th scope='col' class='px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider rounded-tr-lg'>Actions</th>";
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody class='bg-white divide-y divide-gray-200'>";

                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td class='px-6 py-4 whitespace-nowrap text-base font-medium text-gray-900'>" . htmlspecialchars($row["id"]) . "</td>";
                        echo "<td class='px-6 py-4 whitespace-nowrap text-base text-gray-500'>" . htmlspecialchars($row["question_text"]) . "</td>";
                        echo "<td class='px-6 py-4 whitespace-nowrap text-base text-gray-500'>" . htmlspecialchars($row["correct_answer"]) . "</td>";
                        echo "<td class='px-6 py-4 whitespace-nowrap text-base text-gray-500'>";
                        echo "<div class='flex flex-col'>";
                        echo "<span><span class='font-semibold'>A:</span> " . htmlspecialchars($row["option_a"]) . "</span>";
                        echo "<span><span class='font-semibold'>B:</span> " . htmlspecialchars($row["option_b"]) . "</span>";
                        echo "<span><span class='font-semibold'>C:</span> " . htmlspecialchars($row["option_c"]) . "</span>";
                        echo "</div>";
                        echo "</td>";
                        echo "<td class='px-6 py-4 whitespace-nowrap text-base text-gray-500'>" . htmlspecialchars($row["category"]) . "</td>"; // New table cell
                        echo "<td class='px-6 py-4 whitespace-now-wrap text-base font-medium'>";
                        echo "<a href='edit_question.php?id=" . $row["id"] . "' class='text-indigo-600 hover:text-indigo-900 mr-4'>Edit</a>";
                        echo "<a href='?action=delete&id=" . $row["id"] . "' onclick=\"return confirm('Are you sure you want to delete this question?');\" class='text-red-600 hover:text-red-900'>Delete</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                    echo "</table>";
                    echo "</div>";
                } else {
                    echo "<p class='text-base text-gray-500'>No questions found. Add one below!</p>";
                }
                ?>
            </div>

            <hr class="my-8">

            <!-- Add New Question Section -->
            <div class="bg-white shadow-md rounded-lg p-6">
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">Add New Question</h2>
                <form action="manage_questions.php" method="POST" class="space-y-4">
                    <input type="hidden" name="action" value="add">

                    <div>
                        <label for="question_text" class="block text-base font-medium text-gray-700">Question:</label>
                        <textarea id="question_text" name="question_text" rows="3" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" placeholder="e.g., What is the capital of France?" required></textarea>
                    </div>
                    
                    <div>
                        <label for="category" class="block text-base font-medium text-gray-700">Category:</label>
                        <select id="category" name="category" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" required>
                            <option value="">-- Select a Category --</option>
                            <option value="alphabet">Alphabet Questions</option>
                            <option value="numbers">Number Questions</option>
                            <option value="colors">Colors Questions</option>
                            <option value="shapes">Shapes Questions</option>
                            <option value="body_parts">Body Parts Questions</option>
                        </select>
                    </div>

                    <div>
                        <label for="correct_answer" class="block text-base font-medium text-gray-700">Correct Answer:</label>
                        <input type="text" id="correct_answer" name="correct_answer" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" placeholder="e.g., Paris" required>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="option_a" class="block text-base font-medium text-gray-700">Option A:</label>
                            <input type="text" id="option_a" name="option_a" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" placeholder="e.g., London">
                        </div>

                        <div>
                            <label for="option_b" class="block text-base font-medium text-gray-700">Option B:</label>
                            <input type="text" id="option_b" name="option_b" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" placeholder="e.g., Berlin">
                        </div>

                        <div>
                            <label for="option_c" class="block text-base font-medium text-gray-700">Option C:</label>
                            <input type="text" id="option_c" name="option_c" class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-base" placeholder="e.g., Madrid">
                        </div>
                    </div>
                    
                    <div>
                        <button type="submit" class="w-full px-4 py-2 text-base font-semibold text-white bg-indigo-600 rounded-md shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200">
                            Add Question
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

</body>
</html>
<?php
$conn->close();
?>
