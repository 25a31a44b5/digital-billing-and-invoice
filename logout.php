<?php
// Start session to access and destroy it
session_start();

// Clear all session data
$_SESSION = array();

// Destroy the session cookie if using cookies
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Optional: Log logout time in database (if you want to track user activity)
/*
// Uncomment this if you want to log logout times in digital_billing database
require_once 'config.php';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $logout_time = date('Y-m-d H:i:s');
    $log_query = "INSERT INTO user_logs (user_id, action, timestamp) VALUES ('$user_id', 'logout', '$logout_time')";
    mysqli_query($conn, $log_query);
}
*/

// Redirect to login page of digital billing system
header("Location: login.php?logout=success");
exit();
?>