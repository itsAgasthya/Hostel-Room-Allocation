<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$room_id = $_GET['room'] ?? '';
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_POST['room_id'] ?? '';
    $priority = $_POST['priority'] ?? '';
    $special_requirements = trim($_POST['special_requirements'] ?? '');
    
    if (empty($room_id) || empty($priority)) {
        $error = 'Please fill in all required fields';
    } else {
        // Simulate application submission
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Application - Hostel Room Allocation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            box-sizing: border-box;
        }
        button { 
            background-color: #007bff; 
            color: white; 
            padding: 12px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        button:hover { background-color: #0056b3; }
        .success { 
            color: #155724; 
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px; 
        }
        .error { 
            color: #721c24; 
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 15px; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📝 Room Application</h2>
        
        <?php if ($success): ?>
            <div class="success">
                <h4>✅ Application Submitted Successfully!</h4>
                <p>Your application for Room <?php echo htmlspecialchars($room_id); ?> has been submitted and is now under review.</p>
                <p>You will be notified once the admin reviews your application.</p>
                <a href="dashboard.php">Go to Dashboard</a>
            </div>
        <?php else: ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="room_id">Room Number:</label>
                    <input type="text" id="room_id" name="room_id" 
                           value="<?php echo htmlspecialchars($room_id); ?>" 
                           readonly required>
                </div>
                
                <div class="form-group">
                    <label for="priority">Priority Level:</label>
                    <select id="priority" name="priority" required>
                        <option value="">Select Priority</option>
                        <option value="high">High - Final Year Student</option>
                        <option value="medium">Medium - Regular Student</option>
                        <option value="low">Low - First Year Student</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="special_requirements">Special Requirements (Optional):</label>
                    <textarea id="special_requirements" name="special_requirements" 
                              rows="4" placeholder="Any special accommodation needs..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" required> 
                        I agree to the hostel terms and conditions
                    </label>
                </div>
                
                <button type="submit">Submit Application</button>
            </form>
            
        <?php endif; ?>
        
        <div style="text-align: center; margin-top: 20px;">
            <a href="rooms.php">← Back to Rooms</a> | 
            <a href="dashboard.php">Dashboard</a>
        </div>
    </div>
</body>
</html>