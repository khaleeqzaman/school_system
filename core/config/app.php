<?php
// ============================================================
// APPLICATION CONFIGURATION
// core/config/app.php
// ============================================================

define('APP_NAME', 'School Management System');
define('APP_VERSION', '1.0.0');

// Base URL — change this to match your setup
// Example: 'http://localhost/school_system' or 'http://yourdomain.com'
define('BASE_URL', 'http://localhost/school_system');

// Root path
define('ROOT_PATH', dirname(dirname(__DIR__)));

// Module path
define('MODULE_PATH', ROOT_PATH . '/modules');

// Public path
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Storage path
define('STORAGE_PATH', ROOT_PATH . '/storage');

// Upload path
define('UPLOAD_PATH', STORAGE_PATH . '/uploads');

// Log path
define('LOG_PATH', STORAGE_PATH . '/logs');

// Session configuration
define('SESSION_NAME', 'school_session');
define('SESSION_LIFETIME', 7200); // 2 hours in seconds

// Timezone
date_default_timezone_set('Asia/Karachi');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pagination
define('ITEMS_PER_PAGE', 25);
