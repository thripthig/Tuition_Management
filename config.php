<?php
// Application Configuration
define('APP_NAME', 'Tuition Management System');
define('APP_VERSION', '1.0');
define('APP_URL', 'http://localhost/tuition_website');
define('UPLOAD_PATH', __DIR__ . '/uploads/');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'tuition_management');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Security Configuration
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_TIME', 900); // 15 minutes in seconds
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// File upload configuration
define('MAX_FILE_SIZE', 10485760); // 10MB in bytes
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png']);

// Email Configuration (for future use)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-password');

// Auto-load classes (if using OOP in future)
spl_autoload_register(function ($class_name) {
    include 'classes/' . $class_name . '.php';
});

// Error reporting (disable in production)
// Force display errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>