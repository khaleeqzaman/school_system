<?php
// core/config/database.php — DB connection constants
// Uses defined() guards so this is safe to include multiple times

if (!defined('DB_HOST'))    define('DB_HOST',    'localhost');
if (!defined('DB_PORT'))    define('DB_PORT',    '3306');
if (!defined('DB_NAME'))    define('DB_NAME',    'school_db');
if (!defined('DB_USER'))    define('DB_USER',    'root');      // ← change if needed
if (!defined('DB_PASS'))    define('DB_PASS',    '');          // ← change if needed
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');
