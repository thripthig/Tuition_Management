<?php
// Security functions and headers

// Set security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Strict-Transport-Security: max-age=31536000; includeSubDomains');

// CSRF Protection
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Input validation
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_phone($phone) {
    return preg_match('/^[0-9+\-\s()]{10,}$/', $phone);
}

function validate_name($name) {
    return preg_match('/^[a-zA-Z\s\-\'\.]{2,100}$/', $name);
}

// File upload validation
function validate_uploaded_file($file, $allowed_types = [], $max_size = 10485760) {
    $errors = [];
    
    // Check if file was uploaded without errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error: ' . $file['error'];
        return $errors;
    }
    
    // Check file size
    if ($file['size'] > $max_size) {
        $errors[] = 'File size exceeds maximum allowed size';
    }
    
    // Check file type
    $file_type = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!empty($allowed_types) && !in_array($file_type, $allowed_types)) {
        $errors[] = 'File type not allowed';
    }
    
    // Check for PHP files
    if (in_array($file_type, ['php', 'phtml', 'php3', 'php4', 'php5', 'phps'])) {
        $errors[] = 'Executable files are not allowed';
    }
    
    return $errors;
}

// Session security
function regenerate_session() {
    session_regenerate_id(true);
}

// Logging
function log_activity($activity, $user_id = null) {
    $log_file = 'logs/activity.log';
    $timestamp = date('Y-m-d H:i:s');
    $user_id = $user_id ?? ($_SESSION['user_id'] ?? 'unknown');
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $log_entry = "[$timestamp] User:$user_id IP:$ip_address Activity:$activity\n";
    
    // Create logs directory if it doesn't exist
    if (!is_dir('logs')) {
        mkdir('logs', 0755, true);
    }
    
    file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);
}
?>