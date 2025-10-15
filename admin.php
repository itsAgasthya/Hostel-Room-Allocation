<?php
session_start();

// Simple admin check
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Hostel Room Allocation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number { font-size: 2em; font-weight: bold; color: #007bff; }
        .applications { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .application { 
            border-bottom: 1px solid #eee; 
            padding: 15px 0; 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }
        .application:last-child { border-bottom: none; }
        .btn { 
            padding: 6px 12px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            text-decoration: none;
            display: inline-block;
            margin: 0 2px;
        }
        .btn-approve { background-color: #28a745; color: white; }
        .btn-reject { background-color: #dc3545; color: white; }
        .btn-approve:hover { background-color: #218838; }
        .btn-reject:hover { background-color: #c82333; }
        .access-denied {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛠️ Admin Panel</h1>
        <div>
            <?php if (isset($_SESSION['user'])): ?>
                Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?> | 
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!$is_admin): ?>
        <div class="access-denied">
            <h3>🚫 Access Denied</h3>
            <p>You need admin privileges to access this panel.</p>
            <p><a href="login.php">Login as Admin</a> (Use: admin / admin123)</p>
        </div>
    <?php else: ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number">24</div>
                <div>Total Rooms</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">18</div>
                <div>Occupied Rooms</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">6</div>
                <div>Available Rooms</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">12</div>
                <div>Pending Applications</div>
            </div>
        </div>
        
        <div class="applications">
            <h3>📋 Pending Applications</h3>
            
            <?php
            // Sample application data
            $applications = [
                ['id' => 1, 'student' => 'John Doe', 'room' => '101', 'priority' => 'High', 'date' => '2024-01-15'],
                ['id' => 2, 'student' => 'Jane Smith', 'room' => '203', 'priority' => 'Medium', 'date' => '2024-01-14'],
                ['id' => 3, 'student' => 'Mike Johnson', 'room' => '301', 'priority' => 'High', 'date' => '2024-01-13'],
                ['id' => 4, 'student' => 'Sarah Wilson', 'room' => '102', 'priority' => 'Low', 'date' => '2024-01-12'],
                ['id' => 5, 'student' => 'David Brown', 'room' => '201', 'priority' => 'Medium', 'date' => '2024-01-11'],
            ];
            
            foreach ($applications as $app):
            ?>
            <div class="application">
                <div>
                    <strong><?php echo htmlspecialchars($app['student']); ?></strong><br>
                    <small>Room <?php echo $app['room']; ?> • Priority: <?php echo $app['priority']; ?> • <?php echo $app['date']; ?></small>
                </div>
                <div>
                    <a href="#" class="btn btn-approve" onclick="approveApplication(<?php echo $app['id']; ?>)">✅ Approve</a>
                    <a href="#" class="btn btn-reject" onclick="rejectApplication(<?php echo $app['id']; ?>)">❌ Reject</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <script>
        function approveApplication(id) {
            if (confirm('Approve this application?')) {
                alert('Application #' + id + ' approved successfully!');
                // In a real application, this would make an AJAX call
            }
        }
        
        function rejectApplication(id) {
            if (confirm('Reject this application?')) {
                alert('Application #' + id + ' rejected.');
                // In a real application, this would make an AJAX call
            }
        }
        </script>
        
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="index.php">← Back to Home</a>
    </div>
</body>
</html>