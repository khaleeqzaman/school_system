<?php
// ============================================================
// AUTH MIDDLEWARE
// core/middleware/Auth.php
// ============================================================

class Auth {

    // Check if user is logged in
    public static function check(): bool {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    // Require login — redirect if not authenticated
    public static function require(): void {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
    }

    // Get current logged-in user data
    public static function user(): ?array {
        if (!self::check()) return null;
        return $_SESSION['user'] ?? null;
    }

    // Get current user ID
    public static function id(): ?int {
        return $_SESSION['user_id'] ?? null;
    }

    // Get current user role slug
    public static function role(): ?string {
        return $_SESSION['user']['role_slug'] ?? null;
    }

    // Check if current user has a specific permission
    public static function can(string $permissionSlug): bool {
        if (!self::check()) return false;
        // Admin has all permissions
        if (self::role() === 'admin') return true;
        $permissions = $_SESSION['permissions'] ?? [];
        return in_array($permissionSlug, $permissions);
    }

    // Require specific permission
    public static function requirePermission(string $permissionSlug): void {
        self::require();
        if (!self::can($permissionSlug)) {
            http_response_code(403);
            include MODULE_PATH . '/auth/views/403.php';
            exit;
        }
    }

    // Login user — set session
    public static function login(array $user, array $permissions): void {
        $_SESSION['user_id']     = $user['id'];
        $_SESSION['user']        = [
            'id'        => $user['id'],
            'name'      => $user['name'],
            'username'  => $user['username'],
            'role_id'   => $user['role_id'],
            'role_slug' => $user['role_slug'],
            'role_name' => $user['role_name'],
        ];
        $_SESSION['permissions'] = $permissions;
        session_regenerate_id(true);
    }

    // Logout
    public static function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
    }

    // Log activity to database
    public static function logActivity(string $action, string $module, string $description = ''): void {
        try {
            $db   = Database::getInstance();
            $stmt = $db->prepare(
                "INSERT INTO activity_logs (user_id, action, module, description, ip_address, user_agent)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                self::id(),
                $action,
                $module,
                $description,
                $_SERVER['REMOTE_ADDR'] ?? '',
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ]);
        } catch (Exception $e) {
            error_log('Activity log failed: ' . $e->getMessage());
        }
    }
}
