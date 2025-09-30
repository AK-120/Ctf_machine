<?php
session_start();

// Database configuration - CHANGE THESE TO YOUR SETTINGS
$host = 'localhost';
$dbname = 'maatipidi_vm';
$db_username = 'root';
$db_password = '';

// For testing without database, you can use a file-based storage
$use_database = false; // Set to true to use database
$users_file = 'users.json'; // File to store users if not using database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header('Location: login.html?error=empty');
        exit();
    }

    if (strlen($username) < 3) {
        header('Location: login.html?error=username_short');
        exit();
    }

    if (strlen($password) < 6) {
        header('Location: login.html?error=password_short');
        exit();
    }

    if ($password !== $confirm_password) {
        header('Location: login.html?error=password_mismatch');
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: login.html?error=invalid_email');
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    if ($use_database) {
        // DATABASE METHOD
        try {
            $pdo = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $db_username,
                $db_password
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Check if username already exists
            $check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
            $check_stmt->execute(['username' => $username]);

            if ($check_stmt->fetch()) {
                header('Location: login.html?error=exists');
                exit();
            }

            // Insert new user
            $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (:username, :password, :email)");
            $stmt->execute([
                'username' => $username,
                'password' => $hashed_password,
                'email' => $email
            ]);

            // Success - redirect to login
            header('Location: login.html?signup=success');
            exit();

        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            header('Location: login.html?error=database');
            exit();
        }

    } else {
        // FILE-BASED METHOD (for testing without database)
        $users = [];

        // Load existing users
        if (file_exists($users_file)) {
            $json_data = file_get_contents($users_file);
            $users = json_decode($json_data, true) ?: [];
        }

        // Check if username already exists
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                header('Location: login.html?error=exists');
                exit();
            }
        }

        // Add new user
        $users[] = [
            'username' => $username,
            'email' => $email,
            'password' => $hashed_password,
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Save to file
        if (file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT))) {
            header('Location: login.html?signup=success');
            exit();
        } else {
            header('Location: login.html?error=file_write');
            exit();
        }
    }

} else {
    header('Location: login.html');
    exit();
}
?>