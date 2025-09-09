<?php
// user_approval.php

/**
 * This file provides a user monitoring and approval dashboard.
 *
 * It allows the admin to view pending and approved user accounts
 * and to manage their status. The user lists are stored and
 * managed using PHP sessions.
 */

// Start the session to persist user data across page loads.
session_start();

// Define the super admin username
$super_admin_username = 'mikee';

// Check if the user is authenticated as an admin. If not, redirect to the dashboard.
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('Location: index.php');
    exit();
}

// Initialize the pending users and approved users arrays if they don't exist
// This is crucial for the first time the page is loaded.
if (!isset($_SESSION['pending_users'])) {
    $_SESSION['pending_users'] = [];
}
if (!isset($_SESSION['approved_users'])) {
    $_SESSION['approved_users'] = [];
}

// Handle actions (Approve, Reject, Remove) from POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve_user']) && isset($_POST['user_index'])) {
        $index = intval($_POST['user_index']);
        if (isset($_SESSION['pending_users'][$index])) {
            $user_to_approve = $_SESSION['pending_users'][$index];
            $user_to_approve['status'] = 'Approved';
            // Add the user to the approved users list
            $_SESSION['approved_users'][] = $user_to_approve;
            // Remove the user from the pending users list
            array_splice($_SESSION['pending_users'], $index, 1);
        }
    } elseif (isset($_POST['reject_user']) && isset($_POST['user_index'])) {
        $index = intval($_POST['user_index']);
        if (isset($_SESSION['pending_users'][$index])) {
            // Simply remove the user from the pending list
            array_splice($_SESSION['pending_users'], $index, 1);
        }
    } elseif (isset($_POST['remove_user']) && isset($_POST['user_index'])) {
        $index = intval($_POST['user_index']);
        // Find the user to be removed in the approved list
        if (isset($_SESSION['approved_users'][$index])) {
            $user_to_remove = $_SESSION['approved_users'][$index];
            // Ensure you cannot remove the super admin
            if ($user_to_remove['name'] !== $super_admin_username) {
                // Remove the user from the approved list
                array_splice($_SESSION['approved_users'], $index, 1);
            }
        }
    }
}

// Check for newly signed-up users and add them to the pending list
if (isset($_SESSION['new_user_to_approve'])) {
    // Check if this user is not already in the pending list
    $is_already_pending = false;
    foreach ($_SESSION['pending_users'] as $user) {
        if ($user['name'] === $_SESSION['new_user_to_approve']['name']) {
            $is_already_pending = true;
            break;
        }
    }

    if (!$is_already_pending) {
        $_SESSION['pending_users'][] = $_SESSION['new_user_to_approve'];
    }
    // Unset the variable to prevent adding the same user on refresh
    unset($_SESSION['new_user_to_approve']);
}

// Split users into two lists based on status
$pending_users = $_SESSION['pending_users'];
// Filter out the super admin from the approved list to handle it separately
$approved_users_without_admin = array_filter($_SESSION['approved_users'], function ($user) use ($super_admin_username) {
    return $user['name'] !== $super_admin_username;
});

// Create a separate entry for the super admin
$super_admin_user = [
    'name' => 'mikee',
    'role' => 'Super Admin', // Display "Super Admin" for clarity
    'status' => 'Approved',
    'password' => 'PASSWORD'
];

// Combine the super admin and the rest of the approved users
// This ensures the super admin is always at the top
$approved_users_list = array_merge([$super_admin_user], array_values($approved_users_without_admin));

// Check if the array is populated
$has_pending_users = count($pending_users) > 0;
$has_approved_users = count($approved_users_list) > 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Monitoring and Approval</title>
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
                <a href="view_progress.php" class="flex items-center p-3 text-sm font-semibold text-gray-600 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                    <i class="fas fa-tasks w-5 mr-3 text-center"></i>
                    View Progress
                </a>
            </li>
            <li>
                <a href="user_approval.php" class="flex items-center p-3 text-sm font-semibold text-white bg-blue-600 rounded-lg shadow-md transition-colors duration-200">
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
    <!-- Main header -->
    <header class="bg-white border-b border-gray-200 p-4 shadow-sm flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">User Monitoring and Approval</h2>
    </header>

    <!-- Main Dashboard Content -->
    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        <div class="container mx-auto max-w-7xl">
            <!-- Pending Approval Section -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Pending Approval</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if ($has_pending_users): ?>
                                <?php foreach ($pending_users as $index => $user): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($user['name']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($user['role']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                <?= htmlspecialchars($user['status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <form action="" method="POST" class="inline">
                                                <input type="hidden" name="user_index" value="<?= $index ?>">
                                                <button type="submit" name="approve_user" class="text-green-600 hover:text-green-900">Approve</button>
                                            </form>
                                            <form action="" method="POST" class="inline">
                                                <input type="hidden" name="user_index" value="<?= $index ?>">
                                                <button type="submit" name="reject_user" class="text-red-600 hover:text-red-900">Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500 italic">No users pending approval.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Approved Users Section -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Approved Users</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if ($has_approved_users): ?>
                                <?php foreach ($approved_users_list as $index => $user): ?>
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($user['name']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($user['role']) ?></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <?= htmlspecialchars($user['status']) ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <?php if ($user['name'] !== $super_admin_username): ?>
                                                <form action="" method="POST" class="inline">
                                                    <input type="hidden" name="user_index" value="<?= array_search($user, $_SESSION['approved_users']) ?>">
                                                    <button type="submit" name="remove_user" class="text-red-600 hover:text-red-900">Remove</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500 italic">No approved users.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
