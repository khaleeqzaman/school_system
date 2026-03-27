<?php
// modules/sessions/controllers/SessionsController.php

require_once MODULE_PATH . '/sessions/models/SessionModel.php';

class SessionsController extends Controller {
    private SessionModel $model;

    public function __construct() {
        Auth::require();
        $this->model = new SessionModel();
    }

    // GET /sessions/index
    public function index(): void {
        Auth::requirePermission('sessions.view');
        $sessions  = $this->model->all('start_date', 'DESC');
        $pageTitle = 'Academic Sessions';
        ob_start();
        include MODULE_PATH . '/sessions/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET /sessions/create  |  POST /sessions/create
    public function create(): void {
        Auth::requirePermission('sessions.create');
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name  = $this->input('name');
                $start = $this->input('start_date');
                $end   = $this->input('end_date');

                if (empty($name))  $errors[] = 'Session name is required.';
                if (empty($start)) $errors[] = 'Start date is required.';
                if (empty($end))   $errors[] = 'End date is required.';
                if ($start && $end && $start >= $end) $errors[] = 'End date must be after start date.';

                if (empty($errors)) {
                    $id = $this->model->insert([
                        'name'       => $name,
                        'start_date' => $start,
                        'end_date'   => $end,
                        'status'     => 'inactive',
                    ]);
                    Auth::logActivity('create', 'sessions', "Created session: {$name}");
                    $this->flash('success', "Session '{$name}' created successfully.");
                    $this->redirect('sessions/index');
                }
            }
        }

        $pageTitle = 'Add Session';
        ob_start();
        include MODULE_PATH . '/sessions/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET /sessions/edit/{id}  |  POST
    public function edit(string $id): void {
        Auth::requirePermission('sessions.edit');
        $session = $this->model->find((int)$id);
        if (!$session) { $this->flash('error', 'Session not found.'); $this->redirect('sessions/index'); }

        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name  = $this->input('name');
                $start = $this->input('start_date');
                $end   = $this->input('end_date');

                if (empty($name))  $errors[] = 'Session name is required.';
                if ($start && $end && $start >= $end) $errors[] = 'End date must be after start date.';

                if (empty($errors)) {
                    $this->model->update((int)$id, [
                        'name'       => $name,
                        'start_date' => $start,
                        'end_date'   => $end,
                    ]);
                    Auth::logActivity('edit', 'sessions', "Edited session: {$name}");
                    $this->flash('success', "Session updated successfully.");
                    $this->redirect('sessions/index');
                }
            }
        }

        $pageTitle = 'Edit Session';
        ob_start();
        include MODULE_PATH . '/sessions/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // POST /sessions/activate/{id}
    public function activate(string $id): void {
        Auth::requirePermission('sessions.edit');
        $session = $this->model->find((int)$id);
        if ($session) {
            $this->model->setAsCurrent((int)$id);
            reloadSettings();
            Auth::logActivity('activate', 'sessions', "Activated session: {$session['name']}");
            $this->flash('success', "'{$session['name']}' is now the active session.");
        }
        $this->redirect('sessions/index');
    }

    // POST /sessions/delete/{id}
    public function delete(string $id): void {
        Auth::requirePermission('sessions.delete');
        $session = $this->model->find((int)$id);
        if ($session) {
            if ($session['is_current']) {
                $this->flash('error', 'Cannot delete the currently active session.');
            } else {
                $this->model->delete((int)$id);
                Auth::logActivity('delete', 'sessions', "Deleted session: {$session['name']}");
                $this->flash('success', 'Session deleted.');
            }
        }
        $this->redirect('sessions/index');
    }
}
