<?php
/**
 * Router - Maps URLs to Controllers
 */

class Router {
    private array $routes = [];

    public function __construct() {
        $this->registerRoutes();
    }

    private function registerRoutes(): void {
        // Auth
        $this->add('', 'auth', 'login');
        $this->add('login', 'auth', 'login');
        $this->add('logout', 'auth', 'logout');

        // Dashboard
        $this->add('dashboard', 'dashboard', 'index');

        // Sessions (Academic Years)
        $this->add('sessions', 'sessions', 'index');
        $this->add('sessions/create', 'sessions', 'create');
        $this->add('sessions/store', 'sessions', 'store');
        $this->add('sessions/edit', 'sessions', 'edit');
        $this->add('sessions/update', 'sessions', 'update');
        $this->add('sessions/delete', 'sessions', 'delete');
        $this->add('sessions/activate', 'sessions', 'activate');

        // Classes
        $this->add('classes', 'classes', 'index');
        $this->add('classes/create', 'classes', 'create');
        $this->add('classes/store', 'classes', 'store');
        $this->add('classes/edit', 'classes', 'edit');
        $this->add('classes/update', 'classes', 'update');
        $this->add('classes/delete', 'classes', 'delete');

        // Subjects
        $this->add('subjects', 'subjects', 'index');
        $this->add('subjects/create', 'subjects', 'create');
        $this->add('subjects/store', 'subjects', 'store');
        $this->add('subjects/edit', 'subjects', 'edit');
        $this->add('subjects/update', 'subjects', 'update');
        $this->add('subjects/delete', 'subjects', 'delete');

        // Students
        $this->add('students', 'students', 'index');
        $this->add('students/view', 'students', 'view');

        // Admissions
        $this->add('admissions', 'admissions', 'index');
        $this->add('admissions/create', 'admissions', 'create');
        $this->add('admissions/store', 'admissions', 'store');
        $this->add('admissions/edit', 'admissions', 'edit');
        $this->add('admissions/update', 'admissions', 'update');
        $this->add('admissions/delete', 'admissions', 'delete');

        // Staff / HR
        $this->add('staff', 'staff', 'index');
        $this->add('staff/create', 'staff', 'create');
        $this->add('staff/store', 'staff', 'store');
        $this->add('staff/edit', 'staff', 'edit');
        $this->add('staff/update', 'staff', 'update');
        $this->add('staff/delete', 'staff', 'delete');
        $this->add('staff/view', 'staff', 'view');

        // Fees
        $this->add('fees', 'fees', 'index');
        $this->add('fees/structure', 'fees', 'structure');
        $this->add('fees/structure/save', 'fees', 'saveStructure');
        $this->add('fees/generate', 'fees', 'generate');
        $this->add('fees/collect', 'fees', 'collect');
        $this->add('fees/receipt', 'fees', 'receipt');
        $this->add('fees/ledger', 'fees', 'ledger');

        // Attendance
        $this->add('attendance/students', 'attendance', 'students');
        $this->add('attendance/students/save', 'attendance', 'saveStudents');
        $this->add('attendance/staff', 'attendance', 'staff');
        $this->add('attendance/staff/save', 'attendance', 'saveStaff');

        // Payroll
        $this->add('payroll', 'payroll', 'index');
        $this->add('payroll/generate', 'payroll', 'generate');
        $this->add('payroll/pay', 'payroll', 'pay');
        $this->add('payroll/ledger', 'payroll', 'ledger');

        // Reports
        $this->add('reports', 'reports', 'index');
        $this->add('reports/students', 'reports', 'students');
        $this->add('reports/gr', 'reports', 'gr');
        $this->add('reports/fees', 'reports', 'fees');
        $this->add('reports/payroll', 'reports', 'payroll');
        $this->add('reports/attendance', 'reports', 'attendance');

        // Users
        $this->add('users', 'users', 'index');
        $this->add('users/create', 'users', 'create');
        $this->add('users/store', 'users', 'store');
        $this->add('users/edit', 'users', 'edit');
        $this->add('users/update', 'users', 'update');
        $this->add('users/delete', 'users', 'delete');

        // Settings
        $this->add('settings', 'settings', 'index');
        $this->add('settings/save', 'settings', 'save');
    }

    private function add(string $path, string $module, string $action): void {
        $this->routes[$path] = ['module' => $module, 'action' => $action];
    }

    public function dispatch(): void {
        $url = trim($_GET['url'] ?? '', '/');
        // Strip query string if any
        if (strpos($url, '?') !== false) {
            $url = substr($url, 0, strpos($url, '?'));
        }

        $route = $this->routes[$url] ?? null;

        if (!$route) {
            // Try partial match for routes with IDs like 'students/view/5'
            $parts = explode('/', $url);
            if (count($parts) >= 2) {
                $baseUrl = $parts[0] . '/' . $parts[1];
                $route = $this->routes[$baseUrl] ?? null;
                if ($route && isset($parts[2])) {
                    $_GET['id'] = $parts[2];
                }
            }
        }

        if (!$route) {
            $this->show404();
            return;
        }

        $module = $route['module'];
        $action = $route['action'];

        $controllerFile = BASE_PATH . "/modules/{$module}/controllers/" . ucfirst($module) . "Controller.php";

        if (!file_exists($controllerFile)) {
            $this->show404();
            return;
        }

        require_once $controllerFile;

        $controllerClass = ucfirst($module) . 'Controller';

        if (!class_exists($controllerClass)) {
            $this->show404();
            return;
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            $this->show404();
            return;
        }

        $controller->$action();
    }

    private function show404(): void {
        http_response_code(404);
        echo '<div style="font-family:sans-serif;text-align:center;margin-top:100px;">
            <h1>404 - Page Not Found</h1>
            <p><a href="' . APP_URL . '">Go to Dashboard</a></p>
        </div>';
    }
}
