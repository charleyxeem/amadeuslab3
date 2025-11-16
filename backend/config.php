<?php
// backend/config.php
// Basic configuration for database and app paths. Adjust for Hostinger.

// Display errors in development only
define('APP_ENV', 'production');
if (APP_ENV !== 'production') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials (Hostinger MySQL)
define('DB_HOST', 'localhost');
define('DB_NAME', 'u625466827_ama');
define('DB_USER', 'u625466827_ama');
define('DB_PASS', 'G7WtG6kh~');
define('DB_CHARSET', 'utf8mb4');

// Paths
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH); // dist root == public_html
define('UPLOADS_DIR', PUBLIC_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'portfolio');
define('UPLOADS_URL', 'uploads/portfolio');

// CSRF token name
define('CSRF_TOKEN_NAME', '__csrf');

// Admin session key
define('ADMIN_SESSION_KEY', 'admin_id');

// Ensure uploads directory exists
if (!is_dir(UPLOADS_DIR)) {
    @mkdir(UPLOADS_DIR, 0775, true);
}
