<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Rooms - Hostel Room Allocation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .room-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .room-card { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #007bff;
        }
        .room-available { border-left-color: #28a745; }
        .room-occupied { border-left-color: #dc3545; }
        .room-maintenance { border-left-color: #ffc107; }
        .status { 
            padding: 4px 8px; 
            border-radius: 4px; 
            font-size: 12px; 
            font-weight: bold; 
            text-transform: uppercase;
        }
        .status-available { background-color: #d4edda; color: #155724; }
        .status-occupied { background-color: #f8d7da; color: #721c24; }
        .status-maintenance { background-color: #fff3cd; color: #856404; }
        .apply-btn {
            background-color: #28a745;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            margin-top: 10px;
        }
        .apply-btn:hover { background-color: #218838; }
        .apply-btn:disabled { background-color: #6c757d; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏠 Available Rooms</h1>
        <div>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="dashboard.php">Dashboard</a> | 
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="room-grid">
        <?php
        // Sample room data
        $rooms = [
            ['id' => 101, 'floor' => 1, 'type' => 'Single', 'price' => 500, 'status' => 'available', 'amenities' => 'AC, WiFi, Study Table'],
            ['id' => 102, 'floor' => 1, 'type' => 'Double', 'price' => 350, 'status' => 'occupied', 'amenities' => 'WiFi, Study Table'],
            ['id' => 103, 'floor' => 1, 'type' => 'Single', 'price' => 500, 'status' => 'available', 'amenities' => 'AC, WiFi, Study Table, Balcony'],
            ['id' => 201, 'floor' => 2, 'type' => 'Double', 'price' => 350, 'status' => 'available', 'amenities' => 'WiFi, Study Table'],
            ['id' => 202, 'floor' => 2, 'type' => 'Triple', 'price' => 250, 'status' => 'maintenance', 'amenities' => 'WiFi, Study Table'],
            ['id' => 203, 'floor' => 2, 'type' => 'Single', 'price' => 500, 'status' => 'available', 'amenities' => 'AC, WiFi, Study Table'],
            ['id' => 301, 'floor' => 3, 'type' => 'Double', 'price' => 350, 'status' => 'available', 'amenities' => 'WiFi, Study Table, City View'],
            ['id' => 302, 'floor' => 3, 'type' => 'Single', 'price' => 500, 'status' => 'occupied', 'amenities' => 'AC, WiFi, Study Table'],
        ];
        
        foreach ($rooms as $room):
        ?>
        <div class="room-card room-<?php echo $room['status']; ?>">
            <h3>Room <?php echo $room['id']; ?></h3>
            <p><strong>Floor:</strong> <?php echo $room['floor']; ?></p>
            <p><strong>Type:</strong> <?php echo $room['type']; ?></p>
            <p><strong>Price:</strong> $<?php echo $room['price']; ?>/month</p>
            <p><strong>Amenities:</strong> <?php echo $room['amenities']; ?></p>
            <p><strong>Status:</strong> 
                <span class="status status-<?php echo $room['status']; ?>">
                    <?php echo ucfirst($room['status']); ?>
                </span>
            </p>
            
            <?php if ($room['status'] === 'available'): ?>
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="apply.php?room=<?php echo $room['id']; ?>" class="apply-btn">Apply for Room</a>
                <?php else: ?>
                    <a href="login.php" class="apply-btn">Login to Apply</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="index.php">← Back to Home</a>
    </div>
</body>
</html>