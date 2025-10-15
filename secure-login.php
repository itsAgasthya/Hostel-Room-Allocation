<?php
/**
 * SECURE LOGIN IMPLEMENTATION - AFTER REFACTORING
 * Hostel Room Allocation System
 * 
 * Security Improvements:
 * 1. SQL Injection Prevention with PDO Prepared Statements
 * 2. Secure Password Hashing and Verification
 * 3. CSRF Protection
 * 4. Comprehensive Input Validation
 * 5. Secure Session Management
 */

session_start();

class SecureAuth {
    private $pdo;
    private $csrf_token;
    
    public function __construct() {
        $this->initializeDatabase();
        $this->initializeCSRF();
    }
    
    /**
     * SECURITY IMPROVEMENT 1: Secure database connection with PDO
     */
    private function initializeDatabase() {
        try {
            $dsn = "mysql:host=localhost;dbname=hostel_db;charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false, // Use real prepared statements
            ];
            
            // Use environment variables for database credentials
            $db_user = $_ENV['DB_USER'] ?? 'hostel_user';
            $db_pass = $_ENV['DB_PASS'] ?? 'secure_password';
            
            $this->pdo = new PDO($dsn, $db_user, $db_pass, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection failed");
        }
    }
    
    /**
     * SECURITY IMPROVEMENT 2: CSRF token generation and validation
     */
    private function initializeCSRF() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $this->csrf_token = $_SESSION['csrf_token'];
    }
    
    /**
     * SECURITY IMPROVEMENT 3: Prepared statements prevent SQL injection
     */
    public function authenticateUser($username, $password) {
        try {
            // Use prepared statement to prevent SQL injection
            $stmt = $this->pdo->prepare("
                SELECT id, username, password_hash, role, is_active, failed_attempts, last_attempt
                FROM users 
                WHERE username = ? AND is_active = 1
            ");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if (!$user) {
                return false;
            }
            
            // Check for account lockout (security feature)
            if ($user['failed_attempts'] >= 5) {
                $lockout_time = strtotime($user['last_attempt']) + (15 * 60); // 15 minutes
                if (time() < $lockout_time) {
                    error_log("Account locked for user: " . $username);
                    return false;
                }
            }
            
            // SECURITY IMPROVEMENT 4: Secure password verification
            if (password_verify($password, $user['password_hash'])) {
                // Reset failed attempts on successful login
                $this->resetFailedAttempts($user['id']);
                return $user;
            } else {
                // Increment failed attempts
                $this->incrementFailedAttempts($user['id']);
                return false;
            }
        } catch (PDOException $e) {
            error_log("Authentication error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Track failed login attempts for security
     */
    private function incrementFailedAttempts($user_id) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE users 
                SET failed_attempts = failed_attempts + 1, last_attempt = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$user_id]);
        } catch (PDOException $e) {
            error_log("Failed to update failed attempts: " . $e->getMessage());
        }
    }
    
    /**
     * Reset failed attempts on successful login
     */
    private function resetFailedAttempts($user_id) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE users 
                SET failed_attempts = 0, last_attempt = NULL 
                WHERE id = ?
            ");
            $stmt->execute([$user_id]);
        } catch (PDOException $e) {
            error_log("Failed to reset failed attempts: " . $e->getMessage());
        }
    }
    
    /**
     * SECURITY IMPROVEMENT 5: Comprehensive input validation
     */
    public function validateInput($username, $password, $csrf_token) {
        $errors = [];
        
        // CSRF token validation
        if (!hash_equals($_SESSION['csrf_token'], $csrf_token)) {
            $errors[] = "Invalid security token";
        }
        
        // Username validation
        if (empty($username)) {
            $errors[] = "Username is required";
        } elseif (strlen($username) < 3 || strlen($username) > 50) {
            $errors[] = "Username must be between 3 and 50 characters";
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $errors[] = "Username can only contain letters, numbers, and underscores";
        }
        
        // Password validation
        if (empty($password)) {
            $errors[] = "Password is required";
        } elseif (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 characters long";
        }
        
        return $errors;
    }
    
    /**
     * SECURITY IMPROVEMENT 6: Secure session management
     */
    public function createSecureSession($user) {
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
        
        // Store minimal user information in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();
        
        // Set session security flags
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_strict_mode', 1);
        
        // Log successful login
        error_log("Successful login for user: " . $user['username'] . " from IP: " . $_SERVER['REMOTE_ADDR']);
    }
    
    public function getCSRFToken() {
        return $this->csrf_token;
    }
}

// Initialize secure authentication
$auth = new SecureAuth();
$error = '';
$username = '';

// SECURITY IMPROVEMENT 7: Secure form processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'] ?? '';
    
    // Rate limiting check (simple implementation)
    $rate_limit_key = 'login_attempts_' . $_SERVER['REMOTE_ADDR'];
    if (!isset($_SESSION[$rate_limit_key])) {
        $_SESSION[$rate_limit_key] = ['count' => 0, 'time' => time()];
    }
    
    $rate_limit = $_SESSION[$rate_limit_key];
    if ($rate_limit['count'] >= 10 && (time() - $rate_limit['time']) < 300) { // 10 attempts in 5 minutes
        $error = "Too many login attempts. Please try again later.";
    } else {
        // Reset rate limit if time window passed
        if ((time() - $rate_limit['time']) >= 300) {
            $_SESSION[$rate_limit_key] = ['count' => 0, 'time' => time()];
        }
        
        // Validate input
        $validation_errors = $auth->validateInput($username, $password, $csrf_token);
        
        if (empty($validation_errors)) {
            $user = $auth->authenticateUser($username, $password);
            if ($user) {
                $auth->createSecureSession($user);
                
                // Reset rate limiting on successful login
                unset($_SESSION[$rate_limit_key]);
                
                // Secure redirect
                $redirect_url = filter_var($_POST['redirect'] ?? 'dashboard.php', FILTER_SANITIZE_URL);
                header('Location: ' . $redirect_url);
                exit;
            } else {
                $error = "Invalid username or password";
                // Increment rate limit counter
                $_SESSION[$rate_limit_key]['count']++;
                // Log failed login attempt
                error_log("Failed login attempt for username: " . $username . " from IP: " . $_SERVER['REMOTE_ADDR']);
            }
        } else {
            $error = implode(', ', $validation_errors);
            $_SESSION[$rate_limit_key]['count']++;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login - Hostel Room Allocation</title>
    <!-- SECURITY IMPROVEMENT 8: Content Security Policy -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            max-width: 400px; 
            margin: 50px auto; 
            padding: 20px; 
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .form-group { 
            margin-bottom: 15px; 
        }
        label { 
            display: block; 
            margin-bottom: 5px; 
            font-weight: bold;
        }
        input[type="text"], input[type="password"] { 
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
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .error { 
            color: #dc3545; 
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px; 
        }
        .back { 
            text-align: center; 
            margin-top: 20px; 
        }
        .security-info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔒 Secure Student Login</h2>
        
        <div class="security-info">
            <strong>Security Features:</strong> CSRF Protection, SQL Injection Prevention, Secure Password Hashing, Rate Limiting
        </div>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <!-- SECURITY IMPROVEMENT 9: CSRF protected form with proper encoding -->
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($auth->getCSRFToken(), ENT_QUOTES, 'UTF-8'); ?>">
            
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" 
                       id="username" 
                       name="username" 
                       value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
                       maxlength="50"
                       pattern="[a-zA-Z0-9_]+"
                       title="Username can only contain letters, numbers, and underscores"
                       required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       minlength="8"
                       title="Password must be at least 8 characters long"
                       required>
            </div>
            
            <button type="submit">🔐 Secure Login</button>
        </form>
        
        <div class="back">
            <a href="index.php">← Back to Home</a>
        </div>
    </div>
</body>
</html>