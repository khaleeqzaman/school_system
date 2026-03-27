<?php
// ============================================================
// AUTH CONTROLLER
// modules/auth/controllers/AuthController.php
// ============================================================

require_once MODULE_PATH . '/auth/models/UserModel.php';

class AuthController extends Controller {

    private UserModel $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    // GET /auth/login
    public function login(): void {
        if (Auth::check()) {
            $this->redirect('dashboard/index');
        }

        $error = null;

        if ($this->isPost()) {
            if (!self::validateCsrf()) {
                $error = 'Invalid form submission. Please try again.';
            } else {
                $username = $this->input('username');
                $password = $_POST['password'] ?? ''; // Don't sanitize password

                $user = $this->userModel->findByUsername($username);

                if ($user && password_verify($password, $user['password'])) {
                    if ($user['status'] !== 'active') {
                        $error = 'Your account has been deactivated. Contact administrator.';
                    } else {
                        // Load permissions
                        $permissions = $this->userModel->getPermissions($user['role_id']);
                        Auth::login($user, $permissions);

                        // Update last login
                        $this->userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
                        Auth::logActivity('login', 'auth', 'User logged in');

                        $this->redirect('dashboard/index');
                    }
                } else {
                    $error = 'Invalid username or password.';
                    // Small delay to prevent brute force
                    sleep(1);
                }
            }
        }

        $this->view('auth.views.login', ['error' => $error]);
    }


    // ─── FORGOT PASSWORD ──────────────────────────────────────
    // GET /auth/forgot — public page, just tells user to contact admin
    public function forgot(): void {
        if (Auth::check()) { $this->redirect('dashboard/index'); }
        include MODULE_PATH . '/auth/views/forgot.php';
    }

    // GET/POST /auth/reset?token=xxx
    public function reset(): void {
        if (Auth::check()) { $this->redirect('dashboard/index'); }
        $db    = Database::getInstance();
        $token = $_GET['token'] ?? '';
        $error = '';

        // Validate token
        $stmt = $db->prepare(
            "SELECT pr.*, u.name, u.username FROM password_resets pr
             JOIN users u ON u.id = pr.user_id
             WHERE pr.token = ? AND pr.used = 0 AND pr.expires_at > NOW() LIMIT 1"
        );
        $stmt->execute([$token]);
        $reset = $stmt->fetch();

        if (!$reset) {
            include MODULE_PATH . '/auth/views/reset_invalid.php';
            return;
        }

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $error = 'Invalid request.'; }
            else {
                $newPass = $_POST['new_password']     ?? '';
                $confirm = $_POST['confirm_password'] ?? '';

                if (strlen($newPass) < 6) {
                    $error = 'Password must be at least 6 characters.';
                } elseif ($newPass !== $confirm) {
                    $error = 'Passwords do not match.';
                } else {
                    // Update password
                    $db->prepare(
                        "UPDATE users SET password=?, updated_at=NOW() WHERE id=?"
                    )->execute([password_hash($newPass, PASSWORD_BCRYPT), $reset['user_id']]);

                    // Mark token used
                    $db->prepare("UPDATE password_resets SET used=1 WHERE token=?")->execute([$token]);

                    // Clear session link
                    unset($_SESSION['reset_link'], $_SESSION['reset_user']);

                    $this->flash('success', 'Password reset successfully. Please log in.');
                    $this->redirect('auth/login');
                }
            }
        }

        include MODULE_PATH . '/auth/views/reset.php';
    }

    // GET /auth/logout
    public function logout(): void {
        Auth::logActivity('logout', 'auth', 'User logged out');
        Auth::logout();
        $this->redirect('auth/login');
    }
}
