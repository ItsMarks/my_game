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

// Check if a record should be deleted
if (isset($_GET['delete_id'])) {
    $id_to_delete = $_GET['delete_id'];

    // Use a prepared statement to prevent SQL injection and delete the record
    $sql_delete = "DELETE FROM user_progress WHERE id = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("i", $id_to_delete);

    if ($stmt->execute()) {
        // Redirect back to the same page after successful deletion
        header("Location: view_progress.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
}

// Query: Get pupils from user_progress table with their ID
$sql = "SELECT id, user_id, game_data FROM user_progress";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pupils and View Progress</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

<aside class="flex-shrink-0 w-64 bg-white border-r border-gray-200 flex flex-col transition-all duration-300 ease-in-out">
    <div class="p-6 flex items-center justify-center border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    </div>
    
    <nav class="flex-1 overflow-y-auto scrollbar-hide">
        <ul class="p-4 space-y-2">
            <li>
                <a href="index.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-chart-bar w-5 mr-3 text-center"></i>
                    Statistics
                </a>
            </li>
            <li>
                <a href="game_permission.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-gamepad w-5 mr-3 text-center"></i>
                    Game Permissions
                </a>
            </li>
            <li>
                <a href="manage_questions.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-book w-5 mr-3 text-center"></i>
                    Management
                </a>
            </li>
            <li>
                <a href="view_progress.php" class="flex items-center p-3 text-sm font-semibold text-white bg-blue-600 rounded-lg shadow-md transition-colors duration-200">
                    <i class="fas fa-tasks w-5 mr-3 text-center"></i>
                    View Progress
                </a>
            </li>
            <li>
                <a href="user_approval.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-user-check w-5 mr-3 text-center"></i>
                    User Permission and Approval
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="p-4 border-t border-gray-200">
        <a href="logout.php" class="flex items-center p-3 text-sm font-semibold text-red-600 rounded-lg hover:bg-red-50 transition-colors duration-200">
            <i class="fas fa-sign-out-alt w-5 mr-3 text-center"></i>
            Logout
        </a>
    </div>
</aside>

<div class="flex-1 flex flex-col overflow-hidden">
    <header class="bg-white border-b border-gray-200 p-4 shadow-sm flex items-center justify-end"></header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        <div class="container mx-auto max-w-7xl">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Pupils and View Progress Report</h1>
            <div class="overflow-x-auto bg-white rounded-lg shadow-md">
                <table class="min-w-[1800px]">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-left">Avatar</th>
                            <th class="py-3 px-6 text-left">Pupil Name</th>
                            <th class="py-3 px-6 text-left">Alphabet Tutorial</th>
                            <th class="py-3 px-6 text-left">Shapes Tutorial</th>
                            <th class="py-3 px-6 text-left">Colors Tutorial</th>
                            <th class="py-3 px-6 text-left">Bodyparts Tutorial</th>
                            <th class="py-3 px-6 text-left">Numbers Tutorial</th>
                            <th class="py-3 px-6 text-left">Level Stars</th>
                            <th class="py-3 px-6 text-left">Time Spent</th>
                            <th class="py-3 px-6 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <?php
                                $game_data = json_decode($row['game_data'], true);
                                
                                $pupilName = isset($game_data['player_name']) ? $game_data['player_name'] : 'N/A';
                                $avatar_path = isset($game_data['selected_avatar_path']) ? $game_data['selected_avatar_path'] : '';

                                $avatar_file_name = '';
                                if (!empty($avatar_path)) {
                                    $path_parts = explode('/', $avatar_path);
                                    $avatar_file_name = end($path_parts);
                                }
                                $avatar_url = !empty($avatar_file_name) ? "images/" . $avatar_file_name : "images/default_avatar.png";

                                $tutorials = isset($game_data['tutorial_completed']) ? $game_data['tutorial_completed'] : [];

                                $alphabet_status = (isset($tutorials['alphabet']) && $tutorials['alphabet']) ? 'Completed' : 'Not Completed';
                                $shapes_status = (isset($tutorials['shapes']) && $tutorials['shapes']) ? 'Completed' : 'Not Completed';
                                $colors_status = (isset($tutorials['colors']) && $tutorials['colors']) ? 'Completed' : 'Not Completed';
                                $bodyparts_status = (isset($tutorials['bodyparts']) && $tutorials['bodyparts']) ? 'Completed' : 'Not Completed';
                                $numbers_status = (isset($tutorials['numbers']) && $tutorials['numbers']) ? 'Completed' : 'Not Completed';
                                
                                $level_stars_array = isset($game_data['level_stars']) ? $game_data['level_stars'] : [];
                                $level_time_array = isset($game_data['level_time']) ? $game_data['level_time'] : [];
                                ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-3 px-6 text-left">
                                        <img src="<?php echo htmlspecialchars($avatar_url); ?>" alt="Avatar" class="w-12 h-12 rounded-full object-cover border-2 border-gray-300 p-1">
                                    </td>
                                    <td class="py-3 px-6 text-left whitespace-nowrap"><?php echo htmlspecialchars($pupilName); ?></td>
                                    <td class="py-3 px-6 text-left">
                                        <span class="font-bold <?php echo ($alphabet_status == 'Completed' ? 'text-green-600' : 'text-red-600'); ?>">
                                            <?php echo htmlspecialchars($alphabet_status); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <span class="font-bold <?php echo ($shapes_status == 'Completed' ? 'text-green-600' : 'text-red-600'); ?>">
                                            <?php echo htmlspecialchars($shapes_status); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <span class="font-bold <?php echo ($colors_status == 'Completed' ? 'text-green-600' : 'text-red-600'); ?>">
                                            <?php echo htmlspecialchars($colors_status); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <span class="font-bold <?php echo ($bodyparts_status == 'Completed' ? 'text-green-600' : 'text-red-600'); ?>">
                                            <?php echo htmlspecialchars($bodyparts_status); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <span class="font-bold <?php echo ($numbers_status == 'Completed' ? 'text-green-600' : 'text-red-600'); ?>">
                                            <?php echo htmlspecialchars($numbers_status); ?>
                                        </span>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <details class="bg-gray-100 rounded-lg p-2 cursor-pointer transition-all duration-200">
                                            <summary class="font-semibold text-gray-800 focus:outline-none">
                                                Level Stars
                                            </summary>
                                            <div class="mt-2 space-y-1 pl-2">
                                                <?php foreach ($level_stars_array as $level => $stars): ?>
                                                    <?php if ($stars > 0): ?>
                                                        <div class="flex items-center">
                                                            <span class="font-bold text-gray-700 text-xs mr-2"><?php echo htmlspecialchars($level); ?>:</span>
                                                            <span class="flex items-center space-x-0.5 mr-2">
                                                                <?php for ($i = 1; $i <= 3; $i++): ?>
                                                                    <?php if ($i <= $stars): ?>
                                                                        <i class="fas fa-star text-yellow-400"></i>
                                                                    <?php else: ?>
                                                                        <i class="far fa-star text-gray-300"></i>
                                                                    <?php endif; ?>
                                                                <?php endfor; ?>
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        </details>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <details class="bg-gray-100 rounded-lg p-2 cursor-pointer transition-all duration-200">
                                            <summary class="font-semibold text-gray-800 focus:outline-none">
                                                Time Spent
                                            </summary>
                                            <div class="mt-2 space-y-1 pl-2">
                                                <?php foreach ($level_time_array as $level => $time): ?>
                                                    <?php if ($time > 0): ?>
                                                        <div class="flex items-center">
                                                            <span class="font-bold text-gray-700 text-xs mr-2"><?php echo htmlspecialchars($level); ?>:</span>
                                                            <span class="text-gray-600 text-xs"><?php echo number_format($time, 2); ?> seconds</span>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        </details>
                                    </td>
                                    <td class="py-3 px-6 text-left">
                                        <a href="?delete_id=<?php echo $row['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this pupil?');">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="10" class="py-3 px-6 text-center text-gray-500">No pupils found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>

<?php
$conn->close();
?>