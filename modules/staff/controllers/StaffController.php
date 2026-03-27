<?php
// modules/staff/controllers/StaffController.php

require_once MODULE_PATH . '/staff/models/StaffModel.php';
require_once MODULE_PATH . '/classes/models/ClassModel.php';
require_once MODULE_PATH . '/subjects/models/SubjectModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';

class StaffController extends Controller {
    private StaffModel   $model;
    private ClassModel   $classModel;
    private SubjectModel $subjectModel;
    private SessionModel $sessionModel;

    public function __construct() {
        Auth::require();
        $this->model        = new StaffModel();
        $this->classModel   = new ClassModel();
        $this->subjectModel = new SubjectModel();
        $this->sessionModel = new SessionModel();
    }

    public function index(): void {
        Auth::requirePermission('staff.view');
        $staff     = $this->model->getAllWithUser();
        $pageTitle = 'Staff / HR';
        ob_start();
        include MODULE_PATH . '/staff/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function create(): void {
        Auth::requirePermission('staff.create');
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $data   = $this->collectFormData();
                $errors = $this->validateStaffData($data);

                if (empty($errors)) {
                    // Handle photo upload
                    $data['photo'] = $this->handlePhotoUpload();
                    $data['employee_code'] = $this->model->generateEmployeeCode();
                    $id = $this->model->insert($data);
                    Auth::logActivity('create', 'staff', "Added staff: {$data['name']}");
                    $this->flash('success', "Staff member '{$data['name']}' added successfully.");
                    $this->redirect("staff/profile/{$id}");
                }
            }
        }

        $pageTitle = 'Add Staff Member';
        ob_start();
        include MODULE_PATH . '/staff/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function edit(string $id): void {
        Auth::requirePermission('staff.edit');
        $staff = $this->model->find((int)$id);
        if (!$staff) { $this->flash('error', 'Staff not found.'); $this->redirect('staff/index'); }
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $data   = $this->collectFormData();
                $errors = $this->validateStaffData($data, (int)$id);

                if (empty($errors)) {
                    $photo = $this->handlePhotoUpload();
                    if ($photo) $data['photo'] = $photo;
                    $this->model->update((int)$id, $data);
                    Auth::logActivity('edit', 'staff', "Edited staff: {$data['name']}");
                    $this->flash('success', 'Staff record updated.');
                    $this->redirect("staff/profile/{$id}");
                }
            }
        }

        $pageTitle = 'Edit Staff';
        ob_start();
        include MODULE_PATH . '/staff/views/form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function profile(string $id): void {
        Auth::requirePermission('staff.view');
        $staff = $this->model->find((int)$id);
        if (!$staff) { $this->flash('error', 'Staff not found.'); $this->redirect('staff/index'); }
        $assignments = $this->model->getAssignments((int)$id);
        $pageTitle   = htmlspecialchars($staff['name']);
        ob_start();
        include MODULE_PATH . '/staff/views/profile.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function delete(string $id): void {
        Auth::requirePermission('staff.delete');
        $staff = $this->model->find((int)$id);
        if ($staff) {
            $this->model->delete((int)$id);
            Auth::logActivity('delete', 'staff', "Deleted staff: {$staff['name']}");
            $this->flash('success', 'Staff record deleted.');
        }
        $this->redirect('staff/index');
    }

    // Teacher Assignment
    public function assign(string $staffId): void {
        Auth::requirePermission('staff.edit');
        $staff = $this->model->find((int)$staffId);
        if (!$staff) { $this->flash('error', 'Staff not found.'); $this->redirect('staff/index'); }

        $db       = Database::getInstance();
        $classes  = $this->classModel->allActive();
        $sessions = $this->sessionModel->all('start_date', 'DESC');
        $errors   = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $classId   = (int)($_POST['class_id']   ?? 0);
                $subjectId = (int)($_POST['subject_id'] ?? 0);
                $sessionId = (int)($_POST['session_id'] ?? 0);
                $sectionId = (int)($_POST['section_id'] ?? 0) ?: null;
                $isClassTeacher = isset($_POST['is_class_teacher']) ? 1 : 0;

                if (!$classId || !$subjectId || !$sessionId) {
                    $errors[] = 'Class, Subject, and Session are required.';
                } else {
                    try {
                        $db->prepare(
                            "INSERT INTO teacher_assignments (staff_id, class_id, section_id, subject_id, session_id, is_class_teacher)
                             VALUES (?, ?, ?, ?, ?, ?)
                             ON DUPLICATE KEY UPDATE is_class_teacher = VALUES(is_class_teacher)"
                        )->execute([$staffId, $classId, $sectionId, $subjectId, $sessionId, $isClassTeacher]);
                        $this->flash('success', 'Assignment saved.');
                        $this->redirect("staff/assign/{$staffId}");
                    } catch (Exception $e) {
                        $errors[] = 'Assignment already exists or could not be saved.';
                    }
                }
            }
        }

        $assignments = $this->model->getAssignments((int)$staffId);
        $pageTitle   = 'Assign — ' . htmlspecialchars($staff['name']);
        ob_start();
        include MODULE_PATH . '/staff/views/assign.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function removeAssignment(string $id): void {
        Auth::requirePermission('staff.edit');
        $db   = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM teacher_assignments WHERE id = ?");
        $stmt->execute([$id]);
        $ta = $stmt->fetch();
        if ($ta) {
            $db->prepare("DELETE FROM teacher_assignments WHERE id = ?")->execute([$id]);
            $this->flash('success', 'Assignment removed.');
            $this->redirect("staff/assign/{$ta['staff_id']}");
        }
        $this->redirect('staff/index');
    }

    // AJAX: get subjects by class
    public function subjectsByClass(): void {
        $classId  = (int)($_GET['class_id'] ?? 0);
        $subjects = $classId ? $this->subjectModel->getByClass($classId) : [];
        $this->json($subjects);
    }

    // AJAX: get sections by class
    public function sectionsByClass(): void {
        $classId = (int)($_GET['class_id'] ?? 0);
        $db      = Database::getInstance();
        $stmt    = $db->prepare("SELECT * FROM sections WHERE class_id = ? AND status = 'active' AND deleted_at IS NULL ORDER BY name");
        $stmt->execute([$classId]);
        $this->json($stmt->fetchAll());
    }

    private function collectFormData(): array {
        return [
            'name'            => $this->input('name'),
            'father_name'     => $this->input('father_name'),
            'cnic'            => $this->input('cnic'),
            'mobile'          => $this->input('mobile'),
            'email'           => $this->input('email'),
            'address'         => $this->input('address'),
            'date_of_birth'   => $this->input('date_of_birth') ?: null,
            'gender'          => $this->input('gender'),
            'religion'        => $this->input('religion'),
            'designation'     => $this->input('designation'),
            'department'      => $this->input('department'),
            'qualification'   => $this->input('qualification'),
            'joining_date'    => $this->input('joining_date') ?: null,
            'employment_type' => $this->input('employment_type'),
            'basic_salary'    => (float)str_replace(',', '', $_POST['basic_salary'] ?? 0),
            'status'          => $this->input('status'),
            'notes'           => $this->input('notes'),
        ];
    }

    private function validateStaffData(array $data, int $excludeId = 0): array {
        $errors = [];
        if (empty($data['name']))        $errors[] = 'Full name is required.';
        if (empty($data['designation'])) $errors[] = 'Designation is required.';
        if (empty($data['joining_date']))$errors[] = 'Joining date is required.';

        if (!empty($data['cnic'])) {
            $db   = Database::getInstance();
            $stmt = $db->prepare("SELECT id FROM staff WHERE cnic = ? AND deleted_at IS NULL AND id != ?");
            $stmt->execute([$data['cnic'], $excludeId]);
            if ($stmt->fetch()) $errors[] = 'CNIC already exists in the system.';
        }
        return $errors;
    }

    private function handlePhotoUpload(): ?string {
        if (empty($_FILES['photo']['name'])) return null;
        $file     = $_FILES['photo'];
        $allowed  = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize  = 2 * 1024 * 1024; // 2MB

        if (!in_array($file['type'], $allowed))  return null;
        if ($file['size'] > $maxSize)            return null;

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'staff_' . uniqid() . '.' . $ext;
        $dest     = UPLOAD_PATH . '/' . $filename;

        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);
        if (move_uploaded_file($file['tmp_name'], $dest)) return $filename;
        return null;
    }
}
