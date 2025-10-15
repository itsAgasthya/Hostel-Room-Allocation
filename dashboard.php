<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hostel Room Allocation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .card { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .logout { background-color: #dc3545; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <a href="logout.php" class="logout">Logout</a>
    </div>
    
    <div class="card">
        <h3>🏠 My Room Status</h3>
        <p>Current Allocation: <strong>Not Assigned</strong></p>
        <p>Application Status: <strong>Pending Review</strong></p>
    </div>
    
    <div class="card">
        <h3>📋 Quick Actions</h3>
        <ul>
            <li><a href="rooms.php">View Available Rooms</a></li>
            <li><a href="apply.php">Submit Room Application</a></li>
            <li><a href="profile.php">Update Profile</a></li>
        </ul>
    </div>
    
    <div class="card">
        <h3>📊 System Information</h3>
        <p>PHP Version: <?php echo phpversion(); ?></p>
        <p>Server Time: <?php echo date('Y-m-d H:i:s'); ?></p>
        <p>Session ID: <?php echo substr(session_id(), 0, 8); ?>...</p>
    </div>
</body>
</html>