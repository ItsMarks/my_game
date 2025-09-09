<?php

// ===========================================================================
// Database Connection & Data Retrieval with Enhanced Error Reporting
// ===========================================================================

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admin_web_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

$games = [];
$error_message = '';

// Check connection first
if ($conn->connect_error) {
    // If connection fails, set an error message.
    $error_message = "Connection failed: " . $conn->connect_error;
    // Log the error for server-side debugging
    error_log($error_message);
} else {
    // If connection is successful, proceed with fetching data
    $sql = "SELECT game_name, is_enabled FROM game_permissions";
    $result = $conn->query($sql);

    // Check if the query itself was successful
    if ($result === false) {
        // The query failed, e.g., the table doesn't exist.
        $error_message = 'Error executing query: ' . $conn->error;
        error_log($error_message);
    } else {
        // Query was successful, now check if there are any rows
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $games[] = $row;
            }
        } else {
            // No rows were returned, the table is likely empty.
            $error_message = 'No games found in the database. Please add games to the `game_permissions` table.';
        }
    }
    // Close the connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Permissions - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #2d3748; color: #e2e8f0; padding: 1.5rem 0; box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1); flex-shrink: 0; display: flex; flex-direction: column; }
        .sidebar-header { font-size: 1.875rem; font-weight: 800; text-align: center; margin-bottom: 2rem; color: #63b3ed; }
        .sidebar-nav { flex-grow: 1; }
        .sidebar-nav ul { list-style: none; padding: 0; }
        .sidebar-nav li a { display: flex; align-items: center; padding: 0.75rem 1.5rem; color: #cbd5e0; text-decoration: none; font-weight: 500; transition: background-color 0.2s, color 0.2s; border-radius: 0.5rem; margin: 0.25rem 1rem; }
        .sidebar-nav li a:hover, .sidebar-nav li a.active { background-color: #4a5568; color: #ffffff; }
        .sidebar-nav li a i { margin-right: 0.75rem; width: 20px; text-align: center; }
        .main-content { flex-grow: 1; padding: 2rem; background-color: #ffffff; border-radius: 0.75rem; margin: 1.5rem; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
        .logout-btn { display: flex; align-items: center; padding: 0.75rem 1.5rem; color: #e53e3e; text-decoration: none; font-weight: 600; transition: background-color 0.2s, color 0.2s; border-radius: 0.5rem; margin: 1rem 1rem 0 1rem; }
        .logout-btn:hover { background-color: #c53030; color: #ffffff; }
        .logout-btn i { margin-right: 0.75rem; width: 20px; text-align: center; }
        .toggle-switch-bg {
            transition: background-color 0.2s ease-in-out;
            cursor: pointer;
        }
        .toggle-switch-dot {
            transition: transform 0.2s ease-in-out;
        }
        .message-box {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 1rem;
            border-radius: 0.5rem;
            color: #ffffff;
            font-weight: 600;
            display: none; /* Initially hidden */
        }
        .message-box.success { background-color: #48bb78; }
        .message-box.error { background-color: #f56565; }
        .error-message-box {
            padding: 1rem;
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            color: #b91c1c;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="sidebar-header">Dashboard</div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="index.php"><i class="fas fa-chart-bar"></i> Statistics</a></li>
                    <li><a href="game_permission.php" class="active"><i class="fas fa-gamepad"></i> Game Permissions</a></li>
                    <li><a href="manage_questions.php"><i class="fas fa-book"></i>Management</a></li>
                </a>
            </li>
                    <li><a href="view_progress.php"><i class="fas fa-tasks"></i> View Progress</a></li>
                    <li><a href="user_approval.php"><i class="fas fa-user-check"></i> User Permission and Approval</a></li>
                </ul>
            </nav>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </aside>

        <main class="main-content">
            <h1 class="text-4xl font-bold text-gray-800 mb-6">Game Permissions</h1>
            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Toggle Game Availability</h2>
                
                <?php if (!empty($error_message)): ?>
                    <div class="error-message-box">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($games)): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="w-full text-left text-gray-600 bg-gray-50 uppercase text-sm leading-normal">
                                <th class="py-3 px-6 text-left">Game</th>
                                <th class="py-3 px-6 text-left">Status</th>
                                <th class="py-3 px-6 text-left">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php foreach ($games as $game): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="py-3 px-6 text-left whitespace-nowrap"><?php echo htmlspecialchars($game['game_name']); ?></td>
                                <td class="py-3 px-6 text-left">
                                    <span id="status-<?php echo htmlspecialchars($game['game_name']); ?>" class="py-1 px-3 rounded-full text-xs font-bold <?php echo $game['is_enabled'] ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800'; ?>">
                                        <?php echo $game['is_enabled'] ? 'Enabled' : 'Disabled'; ?>
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-left">
                                    <label for="toggle-<?php echo htmlspecialchars($game['game_name']); ?>" class="flex items-center cursor-pointer">
                                        <div class="relative">
                                            <input type="checkbox" id="toggle-<?php echo htmlspecialchars($game['game_name']); ?>" class="sr-only toggle-input"
                                                data-game-name="<?php echo htmlspecialchars($game['game_name']); ?>"
                                                onchange="updateGamePermission(this)"
                                                <?php echo $game['is_enabled'] ? 'checked' : ''; ?>>
                                            <div class="block <?php echo $game['is_enabled'] ? 'bg-green-500' : 'bg-gray-600'; ?> w-14 h-8 rounded-full toggle-switch-bg"></div>
                                            <div class="dot absolute left-1 top-1 <?php echo $game['is_enabled'] ? 'translate-x-full bg-white' : 'bg-white'; ?> w-6 h-6 rounded-full shadow-md transform toggle-switch-dot"></div>
                                        </div>
                                    </label>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </main>
        <div id="message-box" class="message-box"></div>
    </div>

    <script>
        function updateGamePermission(checkbox) {
            const gameName = checkbox.dataset.gameName;
            const isEnabled = checkbox.checked;
            const statusElement = document.getElementById(`status-${gameName}`);
            
            showMessage(`Attempting to update ${gameName}...`, 'success');

            const formData = new FormData();
            formData.append('game_name', gameName);
            formData.append('is_enabled', isEnabled ? 1 : 0);

            fetch('handle_game_permission.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(result => {
                const toggleBg = checkbox.nextElementSibling;
                const toggleDot = toggleBg.nextElementSibling;
                
                if (isEnabled) {
                    statusElement.textContent = 'Enabled';
                    statusElement.className = 'py-1 px-3 rounded-full text-xs font-bold bg-green-200 text-green-800';
                    toggleBg.classList.add('bg-green-500');
                    toggleBg.classList.remove('bg-gray-600');
                    toggleDot.classList.add('translate-x-full');
                } else {
                    statusElement.textContent = 'Disabled';
                    statusElement.className = 'py-1 px-3 rounded-full text-xs font-bold bg-red-200 text-red-800';
                    toggleBg.classList.remove('bg-green-500');
                    toggleBg.classList.add('bg-gray-600');
                    toggleDot.classList.remove('translate-x-full');
                }
                showMessage('Permission updated successfully!', 'success');
            })
            .catch(error => {
                console.error('Error:', error);
                checkbox.checked = !isEnabled;
                showMessage('Failed to update permission.', 'error');
            });
        }
        
        function showMessage(message, type) {
            const messageBox = document.getElementById('message-box');
            messageBox.textContent = message;
            messageBox.className = `message-box ${type}`;
            messageBox.style.display = 'block';
            setTimeout(() => {
                messageBox.style.display = 'none';
            }, 3000); // Hide after 3 seconds
        }
    </script>
</body>
</html>
