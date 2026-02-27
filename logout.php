<?php
// logout.php - User logout for Fruit Shop
require_once 'config.php';

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Clear remember me cookie if exists
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}

// Redirect to login page with message
redirect('login.php', 'You have been successfully logged out', 'success');
?>