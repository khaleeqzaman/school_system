<?php
/**
 * Bootstrap - Loads all core components
 */

// Error reporting based on environment
if (!defined('APP_ENV') || APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Load configuration
require_once BASE_PATH . '/core/config/config.php';

// Load Database class
require_once BASE_PATH . '/core/config/DatabaseClass.php';

// Load core helpers
require_once BASE_PATH . '/core/helpers/functions.php';
require_once BASE_PATH . '/core/helpers/SessionHelper.php';

// Load middleware
require_once BASE_PATH . '/core/middleware/Auth.php';
require_once BASE_PATH . '/core/middleware/CSRF.php';

// Load Router
require_once BASE_PATH . '/core/config/Router.php';

// Start session
SessionHelper::start();

// Test DB connection early (optional, comment in production)
// Database::getInstance()->getConnection();
