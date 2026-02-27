<?php
// auth_check.php - Check if user is authenticated
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Store the requested page for redirect after login
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    
    // Redirect to login page
    redirect('login.php', 'Please login to continue', 'error');
    exit();
}

// Optional: Get user details for display
function getUserDetails($user_id) {
    global $conn;
    $query = "SELECT * FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}
?>