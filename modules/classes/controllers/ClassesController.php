<?php
// modules/classes/controllers/ClassesController.php

require_once MODULE_PATH . '/classes/models/ClassModel.php';

class ClassesController extends Controller {
    private ClassModel $model;

    public function __construct() {
        Auth::require();
        $this->model = new ClassModel();
    }

    public function index(): void {
        Auth::requirePermission('classes.view');
        $classes   = $this->model->allWithSectionCount();
        $pageTitle = 'Classes';
        ob_start();
        include MODULE_PATH . '/classes/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function edit(string $id): void {
        Auth::requirePermission('classes.edit');
        $class  = $this->model->find((int)$id);
        if (!$class) { $this->flash('error', 'Class not found.'); $this->redirect('classes/index'); }
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name = $this->input('name');
                if (empty($name)) $errors[] = 'Class name is required.';
                if (empty($errors)) {
                    $this->model->update((int)$id, ['name' => $name]);
                    Auth::logActivity('edit', 'classes', "Edited class: {$name}");
                    $this->flash('success', 'Class updated.');
                    $this->redirect('classes/index');
                }
            }
        }

        $pageTitle = 'Edit Class';
        ob_start();
        include MODULE_PATH . '/classes/views/edit.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function toggleStatus(string $id): void {
        Auth::requirePermission('classes.edit');
        $class = $this->model->find((int)$id);
        if ($class) {
            $newStatus = $class['status'] === 'active' ? 'inactive' : 'active';
            $this->model->update((int)$id, ['status' => $newStatus]);
            $this->flash('success', "Class status updated to {$newStatus}.");
        }
        $this->redirect('classes/index');
    }


    // ─── CREATE CLASS ─────────────────────────────────────────
    public function create(): void {
        Auth::requirePermission('classes.create');
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name          = trim($this->input('name'));
                $isPreGr       = isset($_POST['is_pre_gr']) ? 1 : 0;
                $orderSequence = (int)($_POST['order_sequence'] ?? 0);

                if (empty($name)) $errors[] = 'Class name is required.';

                // Auto order_sequence if not provided
                if (!$orderSequence) {
                    $db   = Database::getInstance();
                    $stmt = $db->query("SELECT COALESCE(MAX(order_sequence), 0) + 1 FROM classes");
                    $orderSequence = (int)$stmt->fetchColumn();
                }

                if (empty($errors)) {
                    $db = Database::getInstance();
                    // Derive level from order_sequence
                    $level = $orderSequence - 1;
                    $db->prepare(
                        "INSERT INTO classes (name, level, is_pre_gr, order_sequence, status)
                         VALUES (?, ?, ?, ?, 'active')"
                    )->execute([$name, $level, $isPreGr, $orderSequence]);
                    Auth::logActivity('create', 'classes', "Created class: {$name}");
                    $this->flash('success', "Class '{$name}' created.");
                    $this->redirect('classes/index');
                }
            }
        }

        $db = Database::getInstance();
        $maxOrder = (int)$db->query("SELECT COALESCE(MAX(order_sequence), 0) + 1 FROM classes")->fetchColumn();
        $pageTitle = 'Add Class';
        ob_start(); include MODULE_PATH . '/classes/views/create.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── DELETE CLASS ─────────────────────────────────────────
    public function deleteClass(string $id): void {
        Auth::requirePermission('classes.delete');
        if (!self::validateCsrf() || !$this->isPost()) { $this->redirect('classes/index'); }

        $db = Database::getInstance();
        // Check if students are using this class
        $stmt = $db->prepare("SELECT COUNT(*) FROM student_class_history WHERE class_id = ?");
        $stmt->execute([$id]);
        if ((int)$stmt->fetchColumn() > 0) {
            $this->flash('error', 'Cannot delete — students are enrolled in this class.');
            $this->redirect('classes/index');
        }
        $db->prepare("UPDATE classes SET deleted_at = NOW() WHERE id = ?")->execute([$id]);
        $this->flash('success', 'Class deleted.');
        $this->redirect('classes/index');
    }

    // SECTIONS — managed within classes module
    public function sections(string $classId): void {
        Auth::requirePermission('classes.view');
        $class = $this->model->find((int)$classId);
        if (!$class) { $this->flash('error', 'Class not found.'); $this->redirect('classes/index'); }

        $db       = Database::getInstance();
        $stmt     = $db->prepare("SELECT * FROM sections WHERE class_id = ? AND deleted_at IS NULL ORDER BY name ASC");
        $stmt->execute([$classId]);
        $sections  = $stmt->fetchAll();
        $errors    = [];

        if ($this->isPost()) {
            Auth::requirePermission('classes.edit');
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $sectionName = strtoupper(trim($this->input('section_name')));
                if (empty($sectionName)) { $errors[] = 'Section name is required.'; }
                else {
                    // Check duplicate
                    $check = $db->prepare("SELECT id FROM sections WHERE class_id = ? AND name = ? AND deleted_at IS NULL");
                    $check->execute([$classId, $sectionName]);
                    if ($check->fetch()) {
                        $errors[] = "Section '{$sectionName}' already exists for this class.";
                    } else {
                        $db->prepare("INSERT INTO sections (class_id, name) VALUES (?, ?)")->execute([$classId, $sectionName]);
                        $this->flash('success', "Section '{$sectionName}' added.");
                        $this->redirect("classes/sections/{$classId}");
                    }
                }
            }
        }

        $pageTitle = "Sections — {$class['name']}";
        ob_start();
        include MODULE_PATH . '/classes/views/sections.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function deleteSection(string $id): void {
        Auth::requirePermission('classes.edit');
        $db   = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM sections WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        $section = $stmt->fetch();
        if ($section) {
            $db->prepare("UPDATE sections SET deleted_at = NOW() WHERE id = ?")->execute([$id]);
            $this->flash('success', 'Section deleted.');
            $this->redirect("classes/sections/{$section['class_id']}");
        }
        $this->redirect('classes/index');
    }
}
