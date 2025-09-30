
<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

// Configuration
$upload_dir = 'uploads/'; // Directory to store uploaded files
$max_file_size = 50 * 1024 * 1024; // 50 MB max file size
$allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt', 'zip', 'rar', 'mp4', 'avi', 'mov']; // Allowed file types

// Create upload directory if it doesn't exist
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if file was uploaded
    if (!isset($_FILES['file']) || $_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
        header('Location: dashboard.html?upload=error&msg=' . urlencode('No file selected'));
        exit();
    }

    $file = $_FILES['file'];

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'Upload stopped by extension'
        ];
        $error_msg = $error_messages[$file['error']] ?? 'Unknown upload error';
        header('Location: dashboard.html?upload=error&msg=' . urlencode($error_msg));
        exit();
    }

    // Check file size
    if ($file['size'] > $max_file_size) {
        header('Location: dashboard.html?upload=error&msg=' . urlencode('File size exceeds maximum allowed (50 MB)'));
        exit();
    }

    // Get file extension
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    // Check file extension
    if (!in_array($file_extension, $allowed_extensions)) {
        header('Location: dashboard.html?upload=error&msg=' . urlencode('File type not allowed'));
        exit();
    }

    // Generate unique filename to prevent overwriting
    $original_filename = pathinfo($file['name'], PATHINFO_FILENAME);
    $safe_filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $original_filename);
    $unique_filename = $safe_filename . '_' . time() . '_' . uniqid() . '.' . $file_extension;
    $destination = $upload_dir . $unique_filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Optional: Log the upload to a database
        /*
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=maatipidi_vm;charset=utf8mb4", "root", "");
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $stmt = $pdo->prepare("INSERT INTO uploads (username, filename, original_filename, file_size, upload_date) VALUES (:username, :filename, :original_filename, :file_size, NOW())");
            $stmt->execute([
                'username' => $_SESSION['username'],
                'filename' => $unique_filename,
                'original_filename' => $file['name'],
                'file_size' => $file['size']
            ]);
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
        }
        */

        // Success
        header('Location: dashboard.html?upload=success');
        exit();
    } else {
        header('Location: dashboard.html?upload=error&msg=' . urlencode('Failed to move uploaded file'));
        exit();
    }
} else {
    // If accessed directly without POST
    header('Location: dashboard.html');
    exit();
}
?>