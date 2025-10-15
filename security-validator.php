<?php
/**
 * Security Validation Tool - Refactoring Analysis
 * This script analyzes the security improvements made to the login system
 */

class SecurityValidator {
    private $results = [];
    
    public function analyzeFile($filename) {
        if (!file_exists($filename)) {
            echo "File not found: $filename\n";
            return false;
        }
        
        $content = file_get_contents($filename);
        $this->results[$filename] = [];
        
        echo "🔍 Analyzing security in: $filename\n";
        echo str_repeat("=", 50) . "\n";
        
        // Check for SQL injection vulnerabilities
        $this->checkSQLInjection($filename, $content);
        
        // Check for XSS vulnerabilities
        $this->checkXSS($filename, $content);
        
        // Check for CSRF protection
        $this->checkCSRF($filename, $content);
        
        // Check for password security
        $this->checkPasswordSecurity($filename, $content);
        
        // Check for session security
        $this->checkSessionSecurity($filename, $content);
        
        return $this->results[$filename];
    }
    
    private function checkSQLInjection($filename, $content) {
        echo "\n📊 SQL Injection Analysis:\n";
        
        // Check for dangerous patterns
        $dangerous_patterns = [
            '/\$.*=.*["\'].*SELECT.*\$.*["\']/' => 'Direct SQL concatenation detected',
            '/query\s*\(\s*["\'].*\$.*["\']/' => 'Unsafe query execution',
            '/mysql_query\s*\(/' => 'Deprecated mysql_query function'
        ];
        
        $secure_patterns = [
            '/prepare\s*\(\s*["\']/' => 'Prepared statements used',
            '/execute\s*\(\s*\[/' => 'Parameter binding detected',
            '/PDO::/' => 'PDO usage detected'
        ];
        
        $vulnerabilities = 0;
        $protections = 0;
        
        foreach ($dangerous_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ❌ VULNERABILITY: $message\n";
                $vulnerabilities++;
            }
        }
        
        foreach ($secure_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ✅ PROTECTION: $message\n";
                $protections++;
            }
        }
        
        if ($vulnerabilities == 0 && $protections > 0) {
            echo "  🛡️  SQL Injection: PROTECTED\n";
        } elseif ($vulnerabilities > 0) {
            echo "  ⚠️  SQL Injection: VULNERABLE\n";
        } else {
            echo "  ❓ SQL Injection: UNKNOWN\n";
        }
        
        $this->results[$filename]['sql_injection'] = [
            'vulnerabilities' => $vulnerabilities,
            'protections' => $protections,
            'status' => $vulnerabilities == 0 && $protections > 0 ? 'PROTECTED' : 'VULNERABLE'
        ];
    }
    
    private function checkXSS($filename, $content) {
        echo "\n📊 XSS Protection Analysis:\n";
        
        $dangerous_patterns = [
            '/echo\s+\$_[A-Z]+/' => 'Direct output of user input',
            '/print\s+\$_[A-Z]+/' => 'Direct printing of user input'
        ];
        
        $secure_patterns = [
            '/htmlspecialchars\s*\(/' => 'HTML encoding used',
            '/ENT_QUOTES/' => 'Quote encoding enabled',
            '/filter_var\s*\(.*FILTER_/' => 'Input filtering used'
        ];
        
        $vulnerabilities = 0;
        $protections = 0;
        
        foreach ($dangerous_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ❌ VULNERABILITY: $message\n";
                $vulnerabilities++;
            }
        }
        
        foreach ($secure_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ✅ PROTECTION: $message\n";
                $protections++;
            }
        }
        
        if ($protections > 0) {
            echo "  🛡️  XSS Protection: IMPLEMENTED\n";
        } else {
            echo "  ⚠️  XSS Protection: MISSING\n";
        }
        
        $this->results[$filename]['xss'] = [
            'vulnerabilities' => $vulnerabilities,
            'protections' => $protections,
            'status' => $protections > 0 ? 'PROTECTED' : 'VULNERABLE'
        ];
    }
    
    private function checkCSRF($filename, $content) {
        echo "\n📊 CSRF Protection Analysis:\n";
        
        $csrf_patterns = [
            '/csrf_token/' => 'CSRF token implementation',
            '/hash_equals\s*\(/' => 'Secure token comparison',
            '/random_bytes\s*\(/' => 'Cryptographically secure token generation'
        ];
        
        $protections = 0;
        
        foreach ($csrf_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ✅ PROTECTION: $message\n";
                $protections++;
            }
        }
        
        if ($protections >= 2) {
            echo "  🛡️  CSRF Protection: COMPREHENSIVE\n";
        } elseif ($protections > 0) {
            echo "  ⚠️  CSRF Protection: PARTIAL\n";
        } else {
            echo "  ❌ CSRF Protection: MISSING\n";
        }
        
        $this->results[$filename]['csrf'] = [
            'protections' => $protections,
            'status' => $protections >= 2 ? 'COMPREHENSIVE' : ($protections > 0 ? 'PARTIAL' : 'MISSING')
        ];
    }
    
    private function checkPasswordSecurity($filename, $content) {
        echo "\n📊 Password Security Analysis:\n";
        
        $secure_patterns = [
            '/password_hash\s*\(/' => 'Secure password hashing',
            '/password_verify\s*\(/' => 'Secure password verification',
            '/PASSWORD_DEFAULT/' => 'Default password algorithm'
        ];
        
        $dangerous_patterns = [
            '/md5\s*\(\s*\$.*password/' => 'Weak MD5 hashing',
            '/sha1\s*\(\s*\$.*password/' => 'Weak SHA1 hashing',
            '/==.*\$.*password/' => 'Plain text password comparison'
        ];
        
        $protections = 0;
        $vulnerabilities = 0;
        
        foreach ($secure_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ✅ PROTECTION: $message\n";
                $protections++;
            }
        }
        
        foreach ($dangerous_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ❌ VULNERABILITY: $message\n";
                $vulnerabilities++;
            }
        }
        
        if ($protections >= 2 && $vulnerabilities == 0) {
            echo "  🛡️  Password Security: SECURE\n";
        } elseif ($vulnerabilities > 0) {
            echo "  ⚠️  Password Security: VULNERABLE\n";
        } else {
            echo "  ❓ Password Security: UNKNOWN\n";
        }
        
        $this->results[$filename]['password'] = [
            'protections' => $protections,
            'vulnerabilities' => $vulnerabilities,
            'status' => $protections >= 2 && $vulnerabilities == 0 ? 'SECURE' : 'VULNERABLE'
        ];
    }
    
    private function checkSessionSecurity($filename, $content) {
        echo "\n📊 Session Security Analysis:\n";
        
        $secure_patterns = [
            '/session_regenerate_id\s*\(/' => 'Session ID regeneration',
            '/session\.cookie_httponly/' => 'HTTPOnly cookie flag',
            '/session\.cookie_secure/' => 'Secure cookie flag',
            '/session\.use_strict_mode/' => 'Strict session mode'
        ];
        
        $protections = 0;
        
        foreach ($secure_patterns as $pattern => $message) {
            if (preg_match($pattern, $content)) {
                echo "  ✅ PROTECTION: $message\n";
                $protections++;
            }
        }
        
        if ($protections >= 3) {
            echo "  🛡️  Session Security: HARDENED\n";
        } elseif ($protections > 0) {
            echo "  ⚠️  Session Security: PARTIAL\n";
        } else {
            echo "  ❌ Session Security: BASIC\n";
        }
        
        $this->results[$filename]['session'] = [
            'protections' => $protections,
            'status' => $protections >= 3 ? 'HARDENED' : ($protections > 0 ? 'PARTIAL' : 'BASIC')
        ];
    }
    
    public function generateReport() {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "🔒 SECURITY ANALYSIS REPORT\n";
        echo str_repeat("=", 60) . "\n";
        
        foreach ($this->results as $filename => $analysis) {
            echo "\nFile: $filename\n";
            echo str_repeat("-", 40) . "\n";
            
            foreach ($analysis as $category => $data) {
                $status = $data['status'] ?? 'UNKNOWN';
                $icon = $this->getStatusIcon($status);
                echo sprintf("%-20s %s %s\n", ucfirst($category) . ":", $icon, $status);
            }
        }
        
        echo "\n" . str_repeat("=", 60) . "\n";
    }
    
    private function getStatusIcon($status) {
        switch ($status) {
            case 'PROTECTED':
            case 'SECURE':
            case 'COMPREHENSIVE':
            case 'HARDENED':
                return '🛡️ ';
            case 'PARTIAL':
                return '⚠️ ';
            case 'VULNERABLE':
            case 'MISSING':
            case 'BASIC':
                return '❌';
            default:
                return '❓';
        }
    }
}

// Run the security analysis
echo "🔍 SECURITY REFACTORING VALIDATION TOOL\n";
echo "=====================================\n\n";

$validator = new SecurityValidator();

// Analyze the original insecure file
echo "BEFORE REFACTORING:\n";
$validator->analyzeFile('login.php');

echo "\n\n" . str_repeat("*", 60) . "\n\n";

// Analyze the secure refactored file
echo "AFTER REFACTORING:\n";
$validator->analyzeFile('secure-login.php');

// Generate comparison report
$validator->generateReport();

echo "\n✅ Security analysis complete!\n";
echo "📋 Detailed analysis saved in security-refactoring-analysis.md\n";
?>