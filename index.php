<?php
// ============================================================
// FRONT CONTROLLER / ROUTER
// index.php
// ============================================================

// Load configuration
require_once __DIR__ . '/core/config/app.php';
require_once __DIR__ . '/core/config/database.php';

// Load core classes
require_once __DIR__ . '/core/config/DatabaseClass.php';
require_once __DIR__ . '/core/helpers/Model.php';
require_once __DIR__ . '/core/helpers/Controller.php';
require_once __DIR__ . '/core/middleware/Auth.php';
require_once __DIR__ . '/core/helpers/functions.php';

// Start session
session_name(SESSION_NAME);
session_start();

// Parse URL
$requestUri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$scriptDir   = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$requestPath = str_replace($scriptDir, '', $requestUri);
$requestPath = trim($requestPath, '/');

if (empty($requestPath)) {
    $requestPath = 'dashboard/index';
}

$segments   = explode('/', $requestPath);
$module     = $segments[0] ?? 'dashboard';
$action     = $segments[1] ?? 'index';
$param      = $segments[2] ?? null;

// Redirect root to dashboard or login
if ($module === '') {
    if (Auth::check()) {
        header('Location: ' . BASE_URL . '/dashboard/index');
    } else {
        header('Location: ' . BASE_URL . '/auth/login');
    }
    exit;
}

// Protect all routes except auth
if ($module !== 'auth') {
    Auth::require();
}

// Build controller file path
$controllerFile = MODULE_PATH . '/' . $module . '/controllers/' . ucfirst($module) . 'Controller.php';

if (!file_exists($controllerFile)) {
    http_response_code(404);
    echo '<h1>404 - Module not found: ' . htmlspecialchars($module) . '</h1>';
    exit;
}

require_once $controllerFile;

$controllerClass = ucfirst($module) . 'Controller';

if (!class_exists($controllerClass)) {
    http_response_code(404);
    echo '<h1>404 - Controller not found</h1>';
    exit;
}

$controller = new $controllerClass();

if (!method_exists($controller, $action)) {
    // Try 'index' as fallback
    if (method_exists($controller, 'index')) {
        $action = 'index';
    } else {
        http_response_code(404);
        echo '<h1>404 - Action not found: ' . htmlspecialchars($action) . '</h1>';
        exit;
    }
}

// Pass URL param if present
if ($param !== null) {
    $controller->$action($param);
} else {
    $controller->$action();
}
