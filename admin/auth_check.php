<?php
// admin/auth_check.php
// Central authentication guard for admin area
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['admin_logged_in']) || 
    $_SESSION['admin_logged_in'] !== true ||
    !isset($_SESSION['user_agent']) || 
    $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']
) {
    // Clear session and redirect to login page if validation fails
    session_unset();
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
    header('Location: ../login.php');
    exit();
}
?>
