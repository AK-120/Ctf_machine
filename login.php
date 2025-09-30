<?php
session_start();

// Simple hardcoded credentials - CHANGE THESE FOR PRODUCTION
$valid_username = 'admin';
$valid_password = 'admin123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if (empty($username) || empty($password)) {
        header('Location: login.html?error=empty');
        exit();
    }

    // Check credentials
    if ($username === $valid_username && $password === $valid_password) {
        // Login successful - create session
        $_SESSION['user_logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
        
        // Redirect to dashboard
        header('Location: dashboard.html');
        exit();
    } else {
        // Invalid credentials
        header('Location: login.html?error=invalid');
        exit();
    }

} else {
    // Not a POST request, redirect to login
    header('Location: login.html');
    exit();
}
?>