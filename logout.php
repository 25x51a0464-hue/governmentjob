<?php
session_start();
require_once 'db.php';

// Handle actual login (from form submission)
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $user = loginUser($username, $password);
    
    if($user) {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_type'] = $user['user_type'];
        
        logActivity($user['id'], 'login', 'login.php');
        
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['login_error'] = "Invalid username or password!";
        header('Location: index.php');
        exit();
    }
}

// Demo quick login (for testing without database)
if(isset($_GET['demo_login']) && $_GET['demo_login'] == 1) {
    $_SESSION['user_logged_in'] = true;
    $_SESSION['user_id'] = 999;
    $_SESSION['username'] = isset($_GET['user']) ? $_GET['user'] : 'Demo_User';
    $_SESSION['user_type'] = 'advocate';
    header('Location: index.php');
    exit();
}

// Normal logout
session_destroy();
header('Location: index.php?msg=logged_out');
exit();
?>