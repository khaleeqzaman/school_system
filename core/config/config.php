<?php
/**
 * Database Configuration
 * Edit these values to match your server setup
 */

define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'school_db');
define('DB_USER', 'root');       // Change to your MySQL username
define('DB_PASS', '');           // Change to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'School Management System');
define('APP_URL', 'http://localhost/school_system'); // Change to your URL
define('APP_ENV', 'development'); // 'development' or 'production'

// Session Settings
define('SESSION_NAME', 'school_sms');
define('SESSION_LIFETIME', 7200); // 2 hours in seconds

// Security
define('CSRF_TOKEN_NAME', '_csrf_token');
define('BCRYPT_COST', 10);

// Timezone
define('APP_TIMEZONE', 'Asia/Karachi');
date_default_timezone_set(APP_TIMEZONE);

// Upload settings
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('UPLOAD_PATH', BASE_PATH . '/storage/uploads/');
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// Pagination
define('RECORDS_PER_PAGE', 25);
