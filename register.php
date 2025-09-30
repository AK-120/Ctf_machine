<?php
// Simple script to add new users to database
// Access this file directly: http://localhost/register_user.php?username=newuser&password=newpass

$host = 'localhost';
$dbname = 'maatipidi_vm';
$db_username = 'root';
$db_password = '';

if (isset($_GET['username']) && isset($_GET['password'])) {
    $new_username = $_GET['username'];
    $new_password = $_GET['password'];
    $email = $_GET['email'] ?? '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $db_username, $db_password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Hash the password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (username, password, email) VALUES (:username, :password, :email)");
        $stmt->execute([
            'username' => $new_username,
            'password' => $hashed_password,
            'email' => $email
        ]);

        echo "User created successfully!<br>";
        echo "Username: " . htmlspecialchars($new_username) . "<br>";
        echo "Password: " . htmlspecialchars($new_password) . " (save this!)<br>";
        echo "<a href='login.html'>Go to Login</a>";

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "<h2>Create New User</h2>";
    echo "<form method='GET'>";
    echo "Username: <input type='text' name='username' required><br><br>";
    echo "Password: <input type='password' name='password' required><br><br>";
    echo "Email: <input type='email' name='email'><br><br>";
    echo "<button type='submit'>Create User</button>";
    echo "</form>";
}
?>