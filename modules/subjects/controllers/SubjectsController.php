<?php
// modules/subjects/controllers/SubjectsController.php

require_once MODULE_PATH . '/subjects/models/SubjectModel.php';
require_once MODULE_PATH . '/classes/models/ClassModel.php';

class SubjectsController extends Controller {
    private SubjectModel $model;
    private ClassModel   $classModel;

    public function __construct() {
        Auth::require();
        $this->model      = new SubjectModel();
        $this->classModel = new ClassModel();
    }

    public function index(): void {
        Auth::requirePermission('subjects.view');
        $filterClassId = (int)($_GET['class_id'] ?? 0);
        $classes       = $this->classModel->allActive();
        $subjects      = $filterClassId
            ? $this->model->getByClass($filterClassId)
            : $this->model->getAllWithClass();
        $selectedClass = $filterClassId ? $this->classModel->find($filterClassId) : null;
        $pageTitle     = 'Subjects';
        ob_start();
        include MODULE_PATH . '/subjects/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function create(): void {
        Auth::requirePermission('subjects.create');
        $classes = $this->classModel->allActive();
        $errors  = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name    = $this->input('name');
                $code    = $this->input('code');
                $classId = (int)$this->input('class_id', 0, false);
                $order   = (int)$this->input('order_sequence', 0, false);
                $optional= isset($_POST['is_optional']) ? 1 : 0;

                if (empty($name))    $errors[] = 'Subject name is required.';
                if (empty($classId)) $errors[] = 'Please select a class.';

                if (empty($errors)) {
                    $this->model->insert([
                        'name'           => $name,
                        'code'           => $code ?: null,
                        'class_id'       => $classId,
                        'is_optional'    => $optional,
                        'order_sequence' => $order,
                    ]);
                    Auth::logActivity('create', 'subjects', "Created subject: {$name}");
                    $this->flash('success', "Subject '{$name}' added.");
                    $this->redirect('subjects/index' . ($classId ? "?class_id={$classId}" : ''));
                }
            }
        }

        $preselectedClassId = (int)($_GET['class_id'] ?? 0);
        $pageTitle = 'Add Subject';
        ob_start();
        include MODULE_PATH . '/subjects/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function edit(string $id): void {
        Auth::requirePermission('subjects.edit');
        $subject = $this->model->find((int)$id);
        if (!$subject) { $this->flash('error', 'Subject not found.'); $this->redirect('subjects/index'); }
        $classes = $this->classModel->allActive();
        $errors  = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $name    = $this->input('name');
                $code    = $this->input('code');
                $classId = (int)$this->input('class_id', 0, false);
                $order   = (int)$this->input('order_sequence', 0, false);
                $optional= isset($_POST['is_optional']) ? 1 : 0;

                if (empty($name)) $errors[] = 'Subject name is required.';
                if (empty($errors)) {
                    $this->model->update((int)$id, [
                        'name'           => $name,
                        'code'           => $code ?: null,
                        'class_id'       => $classId,
                        'is_optional'    => $optional,
                        'order_sequence' => $order,
                    ]);
                    Auth::logActivity('edit', 'subjects', "Edited subject: {$name}");
                    $this->flash('success', 'Subject updated.');
                    $this->redirect('subjects/index?class_id=' . $classId);
                }
            }
        }

        $pageTitle = 'Edit Subject';
        ob_start();
        include MODULE_PATH . '/subjects/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function delete(string $id): void {
        Auth::requirePermission('subjects.delete');
        $subject = $this->model->find((int)$id);
        if ($subject) {
            $this->model->delete((int)$id);
            Auth::logActivity('delete', 'subjects', "Deleted subject: {$subject['name']}");
            $this->flash('success', 'Subject deleted.');
            $this->redirect('subjects/index?class_id=' . $subject['class_id']);
        }
        $this->redirect('subjects/index');
    }
}
