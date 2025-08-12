<?php
session_start();

// In a real application, you would use a database
$valid_users = [
    'admin' => password_hash('admin123', PASSWORD_BCRYPT),
    'user' => password_hash('user123', PASSWORD_BCRYPT)
];

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// Validate inputs
if (empty($username) || empty($password)) {
    header("Location: index.php?error=Username and password are required");
    exit();
}

// Check if user exists and verify password
if (array_key_exists($username, $valid_users) && password_verify($password, $valid_users[$username])) {
    // Authentication successful
    $_SESSION['user_id'] = $username;
    $_SESSION['login_time'] = time();
    
    // Set remember me cookie if checked
    if (isset($_POST['remember'])) {
        $cookie_value = base64_encode("$username:" . hash('sha256', $password));
        setcookie('remember_me', $cookie_value, time() + (30 * 24 * 60 * 60), "/");
    }
    
    header("Location: dashboard.php");
    exit();
} else {
    // Authentication failed
    header("Location: index.php?error=Invalid username or password");
    exit();
}
?>