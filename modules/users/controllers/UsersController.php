<?php
// modules/users/controllers/UsersController.php

require_once MODULE_PATH . '/auth/models/UserModel.php';

class UsersController extends Controller {
    private UserModel $model;

    public function __construct() {
        Auth::require();
        $this->model = new UserModel();
    }

    public function index(): void {
        Auth::requirePermission('users.view');
        $users     = $this->model->getAllWithRole();
        $pageTitle = 'System Users';
        ob_start();
        include MODULE_PATH . '/users/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function create(): void {
        Auth::requirePermission('users.manage');
        $db     = Database::getInstance();
        $roles  = $db->query("SELECT * FROM roles ORDER BY name")->fetchAll();
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name     = $this->input('name');
                $username = $this->input('username');
                $email    = $this->input('email');
                $roleId   = (int)$_POST['role_id'];
                $password = $_POST['password'] ?? '';
                $confirm  = $_POST['confirm_password'] ?? '';
                $mobile   = $this->input('mobile');

                if (empty($name))     $errors[] = 'Name is required.';
                if (empty($username)) $errors[] = 'Username is required.';
                if (empty($password)) $errors[] = 'Password is required.';
                if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
                if ($password !== $confirm) $errors[] = 'Passwords do not match.';
                if (!$roleId) $errors[] = 'Role is required.';

                // Check duplicate username
                if (empty($errors)) {
                    $check = $db->prepare("SELECT id FROM users WHERE username = ? AND deleted_at IS NULL");
                    $check->execute([$username]);
                    if ($check->fetch()) $errors[] = 'Username already taken.';
                }

                if (empty($errors)) {
                    $this->model->createUser([
                        'name' => $name, 'username' => $username,
                        'email' => $email ?: null, 'role_id' => $roleId,
                        'mobile' => $mobile ?: null, 'password' => $password,
                    ]);
                    Auth::logActivity('create', 'users', "Created user: {$username}");
                    $this->flash('success', "User '{$username}' created.");
                    $this->redirect('users/index');
                }
            }
        }

        $pageTitle = 'Add User';
        ob_start();
        include MODULE_PATH . '/users/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function edit(string $id): void {
        Auth::requirePermission('users.manage');
        $user   = $this->model->find((int)$id);
        if (!$user) { $this->flash('error', 'User not found.'); $this->redirect('users/index'); }
        $db     = Database::getInstance();
        $roles  = $db->query("SELECT * FROM roles ORDER BY name")->fetchAll();
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name    = $this->input('name');
                $roleId  = (int)$_POST['role_id'];
                $mobile  = $this->input('mobile');
                $status  = $this->input('status');
                $newPass = $_POST['new_password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';

                if (empty($name)) $errors[] = 'Name is required.';
                if (!$roleId) $errors[] = 'Role is required.';
                if ($newPass && strlen($newPass) < 6) $errors[] = 'Password must be at least 6 characters.';
                if ($newPass && $newPass !== $confirm) $errors[] = 'Passwords do not match.';

                if (empty($errors)) {
                    $this->model->update((int)$id, [
                        'name' => $name, 'role_id' => $roleId,
                        'mobile' => $mobile ?: null, 'status' => $status,
                    ]);
                    if ($newPass) $this->model->updatePassword((int)$id, $newPass);
                    Auth::logActivity('edit', 'users', "Edited user: {$user['username']}");
                    $this->flash('success', 'User updated.');
                    $this->redirect('users/index');
                }
            }
        }

        $pageTitle = 'Edit User';
        ob_start();
        include MODULE_PATH . '/users/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }


    // ─── GENERATE PASSWORD RESET LINK (admin only) ───────────
    public function generateReset(string $id): void {
        Auth::requirePermission('users.manage');
        if (!self::validateCsrf() || !$this->isPost()) {
            $this->flash('error', 'Invalid request.');
            $this->redirect('users/index');
        }

        $user = $this->model->find((int)$id);
        if (!$user) { $this->flash('error', 'User not found.'); $this->redirect('users/index'); }

        // Prevent admin generating link for themselves — use profile/password instead
        if ((int)$id === Auth::id()) {
            $this->flash('error', 'Use Change Password in your profile to reset your own password.');
            $this->redirect('users/index');
        }

        $db      = Database::getInstance();
        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+2 hours'));

        // Invalidate any previous tokens
        $db->prepare("DELETE FROM password_resets WHERE user_id=?")->execute([$user['id']]);

        // Create new token
        $db->prepare(
            "INSERT INTO password_resets (user_id, token, expires_at) VALUES (?,?,?)"
        )->execute([$user['id'], $token, $expires]);

        $resetUrl = BASE_URL . '/auth/reset?token=' . $token;

        Auth::logActivity('edit', 'users', "Generated password reset link for: {$user['username']}");

        // Store in session to display on next page
        $_SESSION['admin_reset_link'] = $resetUrl;
        $_SESSION['admin_reset_name'] = $user['name'];

        $this->redirect('users/showReset');
    }

    // ─── SHOW RESET LINK PAGE (admin only, authenticated) ────
    public function showReset(): void {
        Auth::requirePermission('users.manage');
        $resetUrl  = $_SESSION['admin_reset_link'] ?? '';
        $resetName = $_SESSION['admin_reset_name'] ?? '';

        if (empty($resetUrl)) {
            $this->flash('error', 'No reset link available.');
            $this->redirect('users/index');
        }

        // Clear from session after reading (one-time display)
        unset($_SESSION['admin_reset_link'], $_SESSION['admin_reset_name']);

        $pageTitle = 'Password Reset Link';
        ob_start(); include MODULE_PATH . '/users/views/reset_link.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }
    public function delete(string $id): void {
        Auth::requirePermission('users.manage');
        if ((int)$id === Auth::id()) {
            $this->flash('error', 'You cannot delete your own account.');
            $this->redirect('users/index');
        }
        $user = $this->model->find((int)$id);
        if ($user) {
            $this->model->delete((int)$id);
            $this->flash('success', 'User deleted.');
        }
        $this->redirect('users/index');
    }
}
