<?php
// logout.php

/**
 * This script logs out the current user by only unsetting
 * the user-specific session variables, preserving other data
 * like the list of approved users.
 */

// Start the session to be able to access the session variables.
session_start();

// Unset the specific session variables used for authentication.
unset($_SESSION['is_admin']);
unset($_SESSION['user_info']);

// Redirect the user to the login/signup page after logging out.
header("Location: login_signup.php");
exit();

?>
