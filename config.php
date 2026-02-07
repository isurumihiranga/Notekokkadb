<?php
// Database Configuration
// IMPORTANT: Update these values with your hosting database credentials

define('DB_HOST', 'localhost');     // Usually 'localhost' for most hosts
define('DB_USER', 'your_db_user');  // Your database username
define('DB_PASS', 'your_db_pass');  // Your database password
define('DB_NAME', 'note_kokka_db'); // Your database name

// Admin Credentials
define('ADMIN_EMAIL', 'isurumihi1@gmail.com');
define('ADMIN_PASSWORD', '22022imd');

// Create database connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        error_log("Database connection error: " . $e->getMessage());
        return null;
    }
}

// Enable error reporting for development (disable in production)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>
