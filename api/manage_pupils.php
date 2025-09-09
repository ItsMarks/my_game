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

// Check if a pupil should be deleted
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];

    // SQL query to delete the pupil with the given ID
    $sql_delete = "DELETE FROM pupils WHERE id = ?";
    $stmt = $conn->prepare($sql_delete);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect back to the same page after successful deletion
        header("Location: manage_pupils.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
}

// Get the current page name for dynamic highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Corrected query with the 'avatar' column and 'pupils' table
$sql = "SELECT p.id, p.name, p.avatar, up.game_data
        FROM pupils p
        LEFT JOIN user_progress up ON p.id = up.user_id
        ORDER BY p.name ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Pupils</title>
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
                <a href="manage_pupils.php" class="flex items-center p-3 text-sm font-semibold rounded-lg hover:bg-gray-100 transition-colors duration-200 
                    <?php echo ($current_page == 'manage_pupils.php' ? 'text-white bg-blue-600 shadow-md' : 'text-gray-600'); ?>">
                    <i class="fas fa-users w-5 mr-3 text-center"></i>
                    Manage Pupils
                </a>
            </li>
            <li>
                <a href="game_permission.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-gamepad w-5 mr-3 text-center"></i>
                    Game Permissions
                </a>
            <li>
                <a href="manage_questions.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-book w-5 mr-3 text-center"></i>
                    Management
                </a>
            </li>
            </li>
            <li>
                <a href="view_progress.php" class="flex items-center p-3 text-sm font-semibold rounded-lg hover:bg-gray-100 transition-colors duration-200
                    <?php echo ($current_page == 'view_progress.php' ? 'text-white bg-blue-600 shadow-md' : 'text-gray-600'); ?>">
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
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Pupil Progress</h1>
            <p class="text-gray-600 mb-6">Track game performance and scores of each pupil.</p>
            <div class="overflow-x-auto bg-white rounded-lg shadow-md">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-left">Pupil</th>
                            <th class="py-3 px-6 text-left">Game</th>
                            <th class="py-3 px-6 text-left">Last Score</th>
                            <th class="py-3 px-6 text-left">Attempts</th>
                            <th class="py-3 px-6 text-left">Last Played</th>
                            <th class="py-3 px-6 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <?php
                                // Decode the game_data if it exists
                                $game_data = $row['game_data'] ? json_decode($row['game_data'], true) : [];
                                
                                $pupilName = htmlspecialchars($row['name']);
                                $avatar_path = htmlspecialchars($row['avatar']); // Use 'avatar' here

                                // Extract data for the new columns
                                $game_name = isset($game_data['game']) ? htmlspecialchars($game_data['game']) : 'N/A';
                                $last_score = isset($game_data['last_score']) ? htmlspecialchars($game_data['last_score']) . '%' : 'N/A';
                                $attempts = isset($game_data['attempts']) ? htmlspecialchars($game_data['attempts']) : 'N/A';
                                $last_played = isset($game_data['last_played']) ? htmlspecialchars($game_data['last_played']) : 'N/A';
                                ?>
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="py-3 px-6 text-left whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 rounded-full bg-gray-200 mr-3 flex-shrink-0">
                                                <img src="<?php echo $avatar_path; ?>" alt="Avatar" class="w-full h-full rounded-full object-cover">
                                            </div>
                                            <span><?php echo $pupilName; ?></span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-6 text-left"><?php echo $game_name; ?></td>
                                    <td class="py-3 px-6 text-left"><?php echo $last_score; ?></td>
                                    <td class="py-3 px-6 text-left"><?php echo $attempts; ?></td>
                                    <td class="py-3 px-6 text-left"><?php echo $last_played; ?></td>
                                    <td class="py-3 px-6 text-left">
                                        <a href="?delete_id=<?php echo $row['id']; ?>" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this pupil?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="py-3 px-6 text-center text-gray-500">No pupils found.</td></tr>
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