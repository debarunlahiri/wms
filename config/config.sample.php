<?php
/**
 * Configuration Template
 * 
 * Copy this file to config.php and update with your settings
 * DO NOT commit config.php to version control
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'wms_inventory');

// ============================================
// APPLICATION SETTINGS
// ============================================
define('APP_NAME', 'Warehouse Management System');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost:8080');
define('BASE_PATH', '/inventory');

// ============================================
// PATHS
// ============================================
define('ROOT_PATH', __DIR__ . '/..');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

// ============================================
// SESSION CONFIGURATION
// ============================================
define('SESSION_LIFETIME', 3600); // 1 hour in seconds
define('SESSION_NAME', 'WMS_SESSION');

// ============================================
// SECURITY
// ============================================
define('PASSWORD_ALGO', PASSWORD_BCRYPT);
define('PASSWORD_COST', 10);

// ============================================
// PAGINATION
// ============================================
define('ITEMS_PER_PAGE', 25);

// ============================================
// FILE UPLOAD
// ============================================
define('MAX_UPLOAD_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf', 'xlsx', 'csv']);

// ============================================
// TIMEZONE
// ============================================
date_default_timezone_set('Asia/Kolkata');

// ============================================
// ERROR REPORTING (Development)
// ============================================
// Set to 0 in production
error_reporting(E_ALL);
ini_set('display_errors', 1);
