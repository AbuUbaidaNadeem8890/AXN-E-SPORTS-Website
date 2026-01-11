<?php
require_once 'inc/config.php';

// Destroy all session data
session_destroy();

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Redirect to homepage with success message
setMessage('success', 'You have been logged out successfully.');
header('Location: index.php');
exit();
?>