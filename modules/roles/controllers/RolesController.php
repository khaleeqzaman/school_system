<?php
// modules/roles/controllers/RolesController.php

require_once MODULE_PATH . '/roles/models/RoleModel.php';

class RolesController extends Controller {
    private RoleModel $model;

    public function __construct() {
        Auth::require();
        Auth::requirePermission('settings.manage');
        $this->model = new RoleModel();
    }

    // ─── LIST ROLES ───────────────────────────────────────────
    public function index(): void {
        $roles     = $this->model->getAllWithUserCount();
        $pageTitle = 'Roles & Permissions';
        ob_start(); include MODULE_PATH . '/roles/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── CREATE ROLE ──────────────────────────────────────────
    public function create(): void {
        $permsByModule = $this->model->getPermissionsByModule();
        $role          = null;
        $rolePerms     = [];
        $errors        = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name        = trim($this->input('name'));
                $description = trim($this->input('description'));
                $slug        = strtolower(preg_replace('/[^a-z0-9]+/i', '_', $name));
                $permIds     = array_map('intval', $_POST['permissions'] ?? []);

                if (empty($name)) $errors[] = 'Role name is required.';
                if ($this->model->slugExists($slug)) $errors[] = 'A role with this name already exists.';

                if (empty($errors)) {
                    $roleId = $this->model->createRole($name, $slug, $description);
                    $this->model->syncPermissions($roleId, $permIds);
                    Auth::logActivity('create', 'roles', "Created role: {$name}");
                    $this->flash('success', "Role '{$name}' created.");
                    $this->redirect('roles/index');
                }
            }
        }

        $pageTitle = 'Create Role';
        ob_start(); include MODULE_PATH . '/roles/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── EDIT ROLE + PERMISSIONS ──────────────────────────────
    public function edit(string $id): void {
        $role = $this->model->find((int)$id);
        if (!$role) { $this->flash('error','Role not found.'); $this->redirect('roles/index'); }

        $permsByModule = $this->model->getPermissionsByModule();
        $rolePerms     = $this->model->getRolePermissions((int)$id);
        $errors        = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name        = trim($this->input('name'));
                $description = trim($this->input('description'));
                $permIds     = array_map('intval', $_POST['permissions'] ?? []);

                if (empty($name)) $errors[] = 'Role name is required.';

                if (empty($errors)) {
                    $this->model->updateRole((int)$id, $name, $description);
                    // Admin role always gets all permissions
                    if ($role['slug'] !== 'admin') {
                        $this->model->syncPermissions((int)$id, $permIds);
                    }

                    // Refresh permissions for users currently logged in with this role
                    // (handled on next login — session doesn't auto-refresh)
                    Auth::logActivity('edit', 'roles', "Updated role: {$name}");
                    $this->flash('success', "Role '{$name}' updated.");
                    $this->redirect('roles/index');
                }
            }
        }

        $pageTitle = 'Edit Role';
        ob_start(); include MODULE_PATH . '/roles/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── DELETE ROLE ──────────────────────────────────────────
    public function delete(string $id): void {
        if (!self::validateCsrf() || !$this->isPost()) {
            $this->redirect('roles/index');
        }
        $role = $this->model->find((int)$id);
        if (!$role) { $this->flash('error','Role not found.'); $this->redirect('roles/index'); }

        if ($role['slug'] === 'admin') {
            $this->flash('error','The Administrator role cannot be deleted.');
            $this->redirect('roles/index');
        }

        if ($this->model->deleteRole((int)$id)) {
            Auth::logActivity('delete', 'roles', "Deleted role: {$role['name']}");
            $this->flash('success', "Role '{$role['name']}' deleted.");
        } else {
            $this->flash('error', "Cannot delete role — users are assigned to it.");
        }
        $this->redirect('roles/index');
    }
}
