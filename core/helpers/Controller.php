<?php
// ============================================================
// BASE CONTROLLER
// core/helpers/Controller.php
// ============================================================

abstract class Controller {

    // Render a view file
    protected function view(string $path, array $data = []): void {
        extract($data);
        $viewFile = MODULE_PATH . '/' . str_replace('.', '/', $path) . '.php';
        if (!file_exists($viewFile)) {
            die("View not found: {$viewFile}");
        }
        require_once $viewFile;
    }

    // Redirect to URL
    protected function redirect(string $url): void {
        header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }

    // Return JSON response
    protected function json(mixed $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // Set flash message
    protected function flash(string $type, string $message): void {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    // Get and clear flash message
    public static function getFlash(): ?array {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    // CSRF token generation
    public static function generateCsrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // CSRF validation
    public static function validateCsrf(): bool {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    // Sanitize input
    protected function sanitize(string $input): string {
        return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
    }

    // Check if request is POST
    protected function isPost(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    // Check if request is AJAX
    protected function isAjax(): bool {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    // Get POST data with optional sanitization
    protected function input(string $key, mixed $default = null, bool $sanitize = true): mixed {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        if ($sanitize && is_string($value)) {
            return $this->sanitize($value);
        }
        return $value;
    }
}
