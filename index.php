<?php 
    include 'connection.php';
    if (session_status() === PHP_SESSION_NONE) session_start();

    // Admin-only site: redirect authenticated users to admin dashboard.
    if (isset($_SESSION['admin_id'])) {
        header('location:admin.php');
        exit;
    }

    // Backward compatibility: upgrade legacy user session to admin session.
    if (isset($_SESSION['user_id'])) {
        $_SESSION['admin_id'] = $_SESSION['user_id'];
        $_SESSION['admin_name'] = $_SESSION['user_name'] ?? '';
        $_SESSION['admin_email'] = $_SESSION['user_email'] ?? '';
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);
        header('location:admin.php');
        exit;
    }

    header('location:login.php');
    exit;

?>
