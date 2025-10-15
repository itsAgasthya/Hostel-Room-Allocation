<?php
session_start();

// Simple Hostel Room Allocation System
// This is a basic PHP application for demonstration purposes

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Room Allocation System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        .nav a {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .nav a:hover {
            background-color: #0056b3;
        }
        .status {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏠 Hostel Room Allocation System</h1>
            <p>Secure PHP Application for Student Room Management</p>
        </div>
        
        <div class="nav">
            <a href="login.php">Student Login</a>
            <a href="admin.php">Admin Panel</a>
            <a href="rooms.php">Available Rooms</a>
            <a href="about.php">About</a>
        </div>
        
        <div class="status">
            <h3>✅ Application Status</h3>
            <p><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Apache/PHP'; ?></p>
            <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
            <p><strong>Current Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
            <p><strong>Database Extensions:</strong> 
                <?php 
                $extensions = [];
                if (extension_loaded('mysqli')) $extensions[] = 'MySQLi ✅';
                if (extension_loaded('pdo_mysql')) $extensions[] = 'PDO MySQL ✅';
                echo implode(', ', $extensions) ?: 'Not loaded ❌';
                ?>
            </p>
        </div>
        
        <div>
            <h3>🎯 System Features</h3>
            <ul>
                <li>Secure student authentication</li>
                <li>Room availability management</li>
                <li>Application submission system</li>
                <li>Administrative controls</li>
                <li>Database security implementation</li>
            </ul>
        </div>
        
        <div>
            <h3>🔒 Security Features</h3>
            <ul>
                <li>Form validation and sanitization</li>
                <li>SQL injection prevention</li>
                <li>Session management</li>
                <li>CSRF protection</li>
                <li>Input validation</li>
            </ul>
        </div>
    </div>
</body>
</html>