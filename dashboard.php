<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=Please login first");
    exit();
}

// In a real application, you would fetch user data from a database here
$username = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <nav class="dashboard-nav">
            <div class="nav-brand">Your Company</div>
            <div class="nav-links">
                <a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a>
                <a href="#"><i class="fas fa-user"></i> Profile</a>
                <a href="#"><i class="fas fa-cog"></i> Settings</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </nav>
        
        <div class="dashboard-content">
            <div class="welcome-box">
                <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
                <p>You have successfully logged in to your account.</p>
                <p>Last login: <?php echo date('Y-m-d H:i:s', $_SESSION['login_time']); ?></p>
            </div>
            
            <div class="stats-container">
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <h3>Analytics</h3>
                    <p>View your account statistics</p>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-bell"></i>
                    <h3>Notifications</h3>
                    <p>Check your messages</p>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-tasks"></i>
                    <h3>Tasks</h3>
                    <p>Manage your to-do list</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>