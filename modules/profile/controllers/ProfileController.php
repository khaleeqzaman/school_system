<?php
// modules/profile/controllers/ProfileController.php

class ProfileController extends Controller {

    public function __construct() {
        Auth::require();
    }

    // ─── MY PROFILE ───────────────────────────────────────────
    public function index(): void {
        $db      = Database::getInstance();
        $user    = Auth::user();
        $errors  = [];
        $success = false;

        // Load full user record
        $stmt = $db->prepare(
            "SELECT u.*, r.name AS role_name
             FROM users u JOIN roles r ON r.id = u.role_id
             WHERE u.id = ?"
        );
        $stmt->execute([$user['id']]);
        $fullUser = $stmt->fetch();

        if ($this->isPost() && isset($_POST['update_profile'])) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name   = trim($this->input('name'));
                $email  = trim($this->input('email'));
                $mobile = trim($this->input('mobile'));

                if (empty($name)) $errors[] = 'Name is required.';

                if (empty($errors)) {
                    $db->prepare(
                        "UPDATE users SET name=?, email=?, mobile=?, updated_at=NOW() WHERE id=?"
                    )->execute([$name, $email, $mobile, $user['id']]);

                    // Refresh session user data
                    $_SESSION['user']['name'] = $name;
                    Auth::logActivity('edit', 'profile', 'Updated own profile');
                    $this->flash('success', 'Profile updated.');
                    $this->redirect('profile/index');
                }
            }
        }

        $pageTitle = 'My Profile';
        ob_start(); include MODULE_PATH . '/profile/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── CHANGE PASSWORD ──────────────────────────────────────
    public function password(): void {
        $db     = Database::getInstance();
        $user   = Auth::user();
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $current = $_POST['current_password'] ?? '';
                $new     = $_POST['new_password']     ?? '';
                $confirm = $_POST['confirm_password'] ?? '';

                // Fetch current hash
                $stmt = $db->prepare("SELECT password FROM users WHERE id=?");
                $stmt->execute([$user['id']]);
                $hash = $stmt->fetchColumn();

                if (!password_verify($current, $hash)) {
                    $errors[] = 'Current password is incorrect.';
                }
                if (strlen($new) < 6) {
                    $errors[] = 'New password must be at least 6 characters.';
                }
                if ($new !== $confirm) {
                    $errors[] = 'New password and confirmation do not match.';
                }

                if (empty($errors)) {
                    $db->prepare(
                        "UPDATE users SET password=?, updated_at=NOW() WHERE id=?"
                    )->execute([password_hash($new, PASSWORD_BCRYPT), $user['id']]);

                    Auth::logActivity('edit', 'profile', 'Changed own password');
                    $this->flash('success', 'Password changed successfully.');
                    $this->redirect('profile/password');
                }
            }
        }

        $pageTitle = 'Change Password';
        ob_start(); include MODULE_PATH . '/profile/views/password.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }
}
