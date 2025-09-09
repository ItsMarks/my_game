<?php
// login_signup.php

/**
 * This file provides a simple login and signup form.
 *
 * It uses PHP sessions to manage the state of the application.
 * New signups are stored in a session variable and sent to the
 * user approval dashboard.
 *
 * The super admin user is 'mikee' with the password 'PASSWORD'.
 */

// Start the session to persist user data across page loads.
session_start();

// Define the super admin credentials
$super_admin_username = 'mikee';
$super_admin_password = 'PASSWORD';

$error_message = '';
$success_message = '';

// Initialize the approved users array with a hardcoded list if it doesn't exist.
// This ensures there is a starting set of users for the application.
if (!isset($_SESSION['approved_users'])) {
    $_SESSION['approved_users'] = [
        // The 'mikee' account is now at the top of the list, with the 'admin' role.
        ['name' => 'mikee', 'role' => 'admin', 'status' => 'Approved', 'password' => 'PASSWORD'],
        ['name' => 'balarun', 'role' => 'pupil', 'status' => 'Approved', 'password' => 'balarun123'],
        ['name' => 'ysabella', 'role' => 'teacher', 'status' => 'Approved', 'password' => 'ysabella123'],
        ['name' => 'Admin', 'role' => 'admin', 'status' => 'Approved', 'password' => 'Admin123'],
    ];
}

// Check for success message from URL parameters
if (isset($_GET['success']) && $_GET['success'] === 'pending') {
    $success_message = "Your account is pending approval from the admin.";
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login_form'])) {
        // Handle login form submission
        $username = isset($_POST['username']) ? $_POST['username'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        // Check for super admin credentials
        if ($username === $super_admin_username && $password === $super_admin_password) {
            $_SESSION['is_admin'] = true;
            // Set user_info for consistency across all logged-in users
            $_SESSION['user_info'] = ['name' => $super_admin_username, 'role' => 'admin', 'status' => 'Approved'];
            header('Location: index.php');
            exit();
        }

        // Check against the list of approved users from the session
        $login_successful = false;
        foreach ($_SESSION['approved_users'] as $user) {
            if ($user['name'] === $username && $user['password'] === $password) {
                // Check if the user is approved
                if ($user['status'] === 'Approved') {
                    // User is approved, set session and redirect
                    $_SESSION['is_admin'] = ($user['role'] === 'admin');
                    $_SESSION['user_info'] = $user;
                    $login_successful = true;
                    header('Location: index.php');
                    exit();
                } else {
                    $error_message = "Your account is still pending approval.";
                    break;
                }
            }
        }
        
        // If the loop completes and login was not successful
        if (!$login_successful && empty($error_message)) {
            $error_message = "Invalid username or password.";
        }

    } elseif (isset($_POST['signup_form'])) {
        // Handle signup form submission
        $username = isset($_POST['username']) ? $_POST['username'] : '';
        $role = isset($_POST['role']) ? $_POST['role'] : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';

        // Store the new user in a session variable
        $_SESSION['new_user_to_approve'] = [
            'name' => $username,
            'role' => $role,
            'status' => 'Pending',
            'password' => $password,
        ];

        // Redirect back to the login page with a success message
        header('Location: login_signup.php?success=pending');
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Signup</title>
    <!-- Use Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Use Inter font from Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-3xl font-bold mb-6 text-center text-[#1f2937]">Welcome</h1>

        <?php if (!empty($error_message)): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline"><?= htmlspecialchars($error_message) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <span class="block sm:inline"><?= htmlspecialchars($success_message) ?></span>
            </div>
        <?php endif; ?>

        <!-- Form container with toggle buttons -->
        <div x-data="{ form: 'login' }" class="space-y-6">
            <div class="flex justify-center mb-6">
                <button @click="form = 'login'" :class="{'bg-blue-500 text-white': form === 'login', 'bg-gray-200 text-gray-700': form !== 'login'}" class="w-1/2 py-2 rounded-l-lg font-semibold transition-colors">Login</button>
                <button @click="form = 'signup'" :class="{'bg-blue-500 text-white': form === 'signup', 'bg-gray-200 text-gray-700': form !== 'signup'}" class="w-1/2 py-2 rounded-r-lg font-semibold transition-colors">Signup</button>
            </div>

            <!-- Login Form -->
            <form x-show="form === 'login'" action="" method="POST" class="space-y-4">
                <input type="hidden" name="login_form">
                <div>
                    <label for="login-username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="login-username" name="username" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="login-password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="login-password" name="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors">Login</button>
            </form>

            <!-- Signup Form -->
            <form x-show="form === 'signup'" action="" method="POST" class="space-y-4">
                <input type="hidden" name="signup_form">
                <div>
                    <label for="signup-username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="signup-username" name="username" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label for="signup-role" class="block text-sm font-medium text-gray-700">Role</label>
                    <select id="signup-role" name="role" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="pupil">Pupil</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>
                <div>
                    <label for="signup-password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="signup-password" name="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition-colors">Signup</button>
            </form>
        </div>
    </div>
    <!-- Alpine.js for form toggling -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
