<?php
// index.php

/**
 * This file creates a user dashboard using HTML and Tailwind CSS.
 * It's a static template that mimics the provided screenshot.
 *
 * This version adds basic functionality to display user information
 * and navigate to different pages.
 */

// Start the session to persist user data across page loads.
session_start();

// Define the super admin username
$super_admin_username = 'mikee';

// Check if the user is not authenticated. If not, redirect to the login page.
if (!isset($_SESSION['is_admin']) && !isset($_SESSION['user_info'])) {
    header('Location: login_signup.php');
    exit();
}

// Get the user's name and role to display
$user_name = '';
$user_role = '';
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
    $user_name = $super_admin_username;
    $user_role = 'Admin';
} elseif (isset($_SESSION['user_info'])) {
    $user_name = $_SESSION['user_info']['name'];
    $user_role = $_SESSION['user_info']['role'];
}

// Database connection details from the user's view_progress.php file
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "admin_web_db";

$conn = new mysqli($host, $user, $pass, $dbname);

// Check database connection
if ($conn->connect_error) {
    // In a real application, you might want to log this error instead of dying
    die("Connection failed: " . $conn->connect_error);
}

// Query the user_progress table to get the number of reports
$sql = "SELECT user_id FROM user_progress";
$result = $conn->query($sql);

// PHP section to dynamically count users based on their roles
// This is the new logic to replace hard-coded numbers
$total_teachers = 0;
$total_pupils = 0;
$games_available = 5;
$progress_reports = 0;
// Note: We'll set a placeholder for 'Permissions Set' as this is not a dynamic value in this file.
$total_levels = 50;

// Dynamically get the number of progress reports from the query result
if ($result) {
    $progress_reports = $result->num_rows;
}

// Check if the approved_users session variable exists and is an array
if (isset($_SESSION['approved_users']) && is_array($_SESSION['approved_users'])) {
    foreach ($_SESSION['approved_users'] as $user) {
        if ($user['role'] === 'teacher') {
            $total_teachers++;
        } elseif ($user['role'] === 'pupil') {
            // Count the total number of pupils who have signed up
            $total_pupils++;
        }
    }
}

// Close the database connection
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kids Game</title>
    <!-- Tailwind CSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom font import for a cleaner look */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Custom scrollbar styling for the sidebar */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

<!-- Sidebar -->
<aside class="flex-shrink-0 w-64 bg-white border-r border-gray-200 flex flex-col transition-all duration-300 ease-in-out">
    <div class="p-6 flex items-center justify-center border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    </div>
    
    <nav class="flex-1 overflow-y-auto scrollbar-hide">
        <ul class="p-4 space-y-2">
            <li>
                <a href="index.php" class="flex items-center p-3 text-sm font-semibold text-white bg-blue-600 rounded-lg shadow-md transition-colors duration-200">
                    <i class="fas fa-chart-bar w-5 mr-3 text-center"></i>
                    Statistics
                </a>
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
                <a href="view_progress.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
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
    
    <!-- Logout button -->
    <div class="p-4 border-t border-gray-200">
        <a href="logout.php" class="flex items-center p-3 text-sm font-semibold text-red-600 rounded-lg hover:bg-red-50 transition-colors duration-200">
            <i class="fas fa-sign-out-alt w-5 mr-3 text-center"></i>
            Logout
        </a>
    </div>
</aside>

<!-- Main content area -->
<div class="flex-1 flex flex-col overflow-hidden">
    <!-- Main header (empty in the image but good for structure) -->
    <header class="bg-white border-b border-gray-200 p-4 shadow-sm flex items-center justify-end"></header>

    <!-- Main Dashboard Content -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        <div class="container mx-auto max-w-7xl">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Welcome, <?= htmlspecialchars($user_name) ?>!</h2>
            <p class="text-gray-600 mb-8">Monitor pupil performance, game permissions, and teacher activities in one place.</p>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                <!-- Total Teachers Card -->
                <div class="bg-white p-6 rounded-xl shadow-md flex flex-col justify-between" style="background-color: #2F80ED;">
                    <div class="flex items-center justify-between">
                        <i class="fas fa-chalkboard-teacher text-white text-3xl opacity-80"></i>
                        <p class="text-sm font-medium text-white opacity-80">Total Teachers</p>
                    </div>
                    <div class="mt-4 flex items-end justify-between">
                        <p class="text-4xl font-bold text-white"><?= $total_teachers ?></p>
                        <!-- You can add an icon here if needed -->
                    </div>
                </div>

                <!-- Total Pupils Card -->
                <div class="bg-white p-6 rounded-xl shadow-md flex flex-col justify-between" style="background-color: #27AE60;">
                    <div class="flex items-center justify-between">
                        <i class="fas fa-users text-white text-3xl opacity-80"></i>
                        <p class="text-sm font-medium text-white opacity-80">Total Pupils</p>
                    </div>
                    <div class="mt-4 flex items-end justify-between">
                        <p class="text-4xl font-bold text-white"><?= $total_pupils ?></p>
                    </div>
                </div>

                <!-- Games Available Card -->
                <div class="bg-white p-6 rounded-xl shadow-md flex flex-col justify-between" style="background-color: #F2994A;">
                    <div class="flex items-center justify-between">
                        <i class="fas fa-gamepad text-white text-3xl opacity-80"></i>
                        <p class="text-sm font-medium text-white opacity-80">Games Available</p>
                    </div>
                    <div class="mt-4 flex items-end justify-between">
                        <p class="text-4xl font-bold text-white"><?= $games_available ?></p>
                    </div>
                </div>
                
                <!-- Progress Reports Card -->
                <div class="bg-white p-6 rounded-xl shadow-md flex flex-col justify-between" style="background-color: #9B51E0;">
                    <div class="flex items-center justify-between">
                        <i class="fas fa-chart-line text-white text-3xl opacity-80"></i>
                        <p class="text-sm font-medium text-white opacity-80">Progress Reports</p>
                    </div>
                    <div class="mt-4 flex items-end justify-between">
                        <p class="text-4xl font-bold text-white"><?= $progress_reports ?></p>
                    </div>
                </div>

                <!-- Total Levels Card -->
                <div class="bg-white p-6 rounded-xl shadow-md flex flex-col justify-between" style="background-color: #EB5757;">
                    <div class="flex items-center justify-between">
                        <i class="fas fa-trophy text-white text-3xl opacity-80"></i>
                        <p class="text-sm font-medium text-white opacity-80">Total Levels</p>
                    </div>
                    <div class="mt-4 flex items-end justify-between">
                        <p class="text-4xl font-bold text-white"><?= $total_levels ?></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
