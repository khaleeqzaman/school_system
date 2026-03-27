<?php
// core/config/DatabaseClass.php
// Database PDO Singleton — constants defined inline to avoid load-order issues

// ── DB constants (safe to redefine guard) ──────────────────
if (!defined('DB_HOST')) define('DB_HOST',    'localhost');
if (!defined('DB_PORT')) define('DB_PORT',    '3306');
if (!defined('DB_NAME')) define('DB_NAME',    'school_db');
if (!defined('DB_USER')) define('DB_USER',    'root');
if (!defined('DB_PASS')) define('DB_PASS',    '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

class Database {
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT
                 . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                if (defined('APP_ENV') && APP_ENV === 'development') {
                    die('<div style="font-family:monospace;background:#fee;border:1px solid red;padding:20px;margin:20px;">'
                        . '<strong>Database Connection Failed:</strong><br>'
                        . htmlspecialchars($e->getMessage())
                        . '</div>');
                }
                die('Database connection error. Please contact administrator.');
            }
        }
        return self::$instance;
    }
}
