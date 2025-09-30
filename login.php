<?php
session_start();

<<<<<<< HEAD
// Database configuration - CHANGE THESE TO YOUR SETTINGS
$host = 'localhost';
$dbname = 'maatipidi_vm';
$db_username = 'root';
$db_password = '';

// Configuration: Choose your authentication method
$use_database = false; // Set to true to use database
$use_file_storage = true; // Set to true to use JSON file storage
$users_file = 'users.json'; // File where users are stored

// Hardcoded credentials (only used if both database and file storage are false)
$hardcoded_users = [
    'admin' => 'admin123',
    'user' => 'user123'
];
=======
// Simple hardcoded credentials - CHANGE THESE FOR PRODUCTION
$valid_username = 'admin';
$valid_password = 'admin123';
>>>>>>> 525fbf2 (Updated commit)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Basic validation
    if (empty($username) || empty($password)) {
        header('Location: login.html?error=empty');
        exit();
    }

<<<<<<< HEAD
    // METHOD 1: DATABASE AUTHENTICATION
    if ($use_database) {
        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $db_username,
                $db_password
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = $user['id'];
                
                // Update last login
                $update_stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = :id");
                $update_stmt->execute(['id' => $user['id']]);
                
                header('Location: dashboard.html');
                exit();
            }
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            header('Location: login.html?error=database');
            exit();
        }
    }
    
    // METHOD 2: FILE-BASED AUTHENTICATION
    elseif ($use_file_storage && file_exists($users_file)) {
        $json_data = file_get_contents($users_file);
        $users = json_decode($json_data, true) ?: [];

        foreach ($users as $user) {
            if ($user['username'] === $username && password_verify($password, $user['password'])) {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['username'] = $username;
                header('Location: dashboard.html');
                exit();
            }
        }
    }
    
    // METHOD 3: HARDCODED AUTHENTICATION
    else {
        if (isset($hardcoded_users[$username]) && $hardcoded_users[$username] === $password) {
            $_SESSION['user_logged_in'] = true;
            $_SESSION['username'] = $username;
            header('Location: dashboard.html');
            exit();
        }
    }

    // If we reach here, login failed
    header('Location: login.html?error=invalid');
    exit();

} else {
=======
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
>>>>>>> 525fbf2 (Updated commit)
    header('Location: login.html');
    exit();
}
?>