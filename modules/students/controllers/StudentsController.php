<?php
// modules/students/controllers/StudentsController.php

require_once MODULE_PATH . '/students/models/StudentModel.php';
require_once MODULE_PATH . '/students/models/PreStudentModel.php';
require_once MODULE_PATH . '/classes/models/ClassModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';

class StudentsController extends Controller {
    private StudentModel    $model;
    private PreStudentModel $preModel;
    private ClassModel      $classModel;
    private SessionModel    $sessionModel;

    public function __construct() {
        Auth::require();
        $this->model        = new StudentModel();
        $this->preModel     = new PreStudentModel();
        $this->classModel   = new ClassModel();
        $this->sessionModel = new SessionModel();
    }

    // GET /students/index — GR students list
    public function index(): void {
        Auth::requirePermission('students.view');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $classId       = (int)($_GET['class_id']   ?? 0);
        $search        = trim($_GET['search'] ?? '');

        $classes  = $this->classModel->allActive();
        $sessions = $this->sessionModel->all('start_date', 'DESC');
        $students = $sessionId
            ? $this->model->getAllInSession($sessionId, $classId, $search)
            : [];

        $currentSession = $sessionId
            ? $this->sessionModel->find($sessionId)
            : $activeSession;

        $pageTitle = 'Students';
        ob_start();
        include MODULE_PATH . '/students/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET /students/preList — pre-school students list
    public function preList(): void {
        Auth::requirePermission('students.view');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $classId       = (int)($_GET['class_id']   ?? 0);
        $search        = trim($_GET['search'] ?? '');

        $db      = Database::getInstance();
        $stmt    = $db->prepare("SELECT * FROM classes WHERE is_pre_gr = 1 AND deleted_at IS NULL ORDER BY order_sequence");
        $stmt->execute();
        $classes  = $stmt->fetchAll();
        $sessions = $this->sessionModel->all('start_date', 'DESC');
        $students = $sessionId
            ? $this->preModel->getAllInSession($sessionId, $classId, $search)
            : [];

        $currentSession = $sessionId ? $this->sessionModel->find($sessionId) : $activeSession;

        $pageTitle = 'Pre-School Students';
        ob_start();
        include MODULE_PATH . '/students/views/pre_list.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET /students/profile/{id}
    public function profile(string $id): void {
        Auth::requirePermission('students.view');
        $student = $this->model->findWithClass((int)$id);
        if (!$student) { $this->flash('error', 'Student not found.'); $this->redirect('students/index'); }
        $history   = $this->model->getClassHistory((int)$id);
        $pageTitle = htmlspecialchars($student['name']);
        ob_start();
        include MODULE_PATH . '/students/views/profile.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET /students/preProfile/{id}
    public function preProfile(string $id): void {
        Auth::requirePermission('students.view');
        $student = $this->preModel->findWithClass((int)$id);
        if (!$student) { $this->flash('error', 'Student not found.'); $this->redirect('students/preList'); }
        $pageTitle = htmlspecialchars($student['name']);
        ob_start();
        include MODULE_PATH . '/students/views/pre_profile.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET/POST /students/edit/{id}
    public function edit(string $id): void {
        Auth::requirePermission('students.edit');
        $student = $this->model->find((int)$id);
        if (!$student) { $this->flash('error', 'Student not found.'); $this->redirect('students/index'); }
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $data = [
                    'name'             => $this->input('name'),
                    'father_name'      => $this->input('father_name'),
                    'mother_name'      => $this->input('mother_name'),
                    'place_of_birth'   => $this->input('place_of_birth'),
                    'date_of_birth'    => $this->input('date_of_birth') ?: null,
                    'caste'            => $this->input('caste'),
                    'religion'         => $this->input('religion'),
                    'b_form_no'        => $this->input('b_form_no'),
                    'father_cnic'      => $this->input('father_cnic'),
                    'previous_school'  => $this->input('previous_school'),
                    'previous_gr_no'   => $this->input('previous_gr_no'),
                    'reason_of_leaving'=> $this->input('reason_of_leaving'),
                    'admission_date'   => $this->input('admission_date'),
                    'status'           => $this->input('status'),
                ];
                if (empty($data['name']))        $errors[] = 'Name is required.';
                if (empty($data['father_name'])) $errors[] = 'Father name is required.';

                if (empty($errors)) {
                    $this->model->update((int)$id, $data);
                    Auth::logActivity('edit', 'students', "Edited student: {$data['name']} GR#{$student['gr_no']}");
                    $this->flash('success', 'Student record updated.');
                    $this->redirect("students/profile/{$id}");
                }
            }
        }

        $pageTitle = 'Edit Student';
        ob_start();
        include MODULE_PATH . '/students/views/edit.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET/POST /students/editPre/{id}
    public function editPre(string $id): void {
        Auth::requirePermission('students.edit');
        $student = $this->preModel->find((int)$id);
        if (!$student) { $this->flash('error', 'Student not found.'); $this->redirect('students/preList'); }
        $errors = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $data = [
                    'name'           => $this->input('name'),
                    'father_name'    => $this->input('father_name'),
                    'mother_name'    => $this->input('mother_name'),
                    'place_of_birth' => $this->input('place_of_birth'),
                    'date_of_birth'  => $this->input('date_of_birth') ?: null,
                    'caste'          => $this->input('caste'),
                    'religion'       => $this->input('religion'),
                    'b_form_no'      => $this->input('b_form_no'),
                    'father_cnic'    => $this->input('father_cnic'),
                    'previous_school'=> $this->input('previous_school'),
                    'admission_date' => $this->input('admission_date'),
                    'status'         => $this->input('status'),
                ];
                if (empty($data['name'])) $errors[] = 'Name is required.';

                if (empty($errors)) {
                    $this->preModel->update((int)$id, $data);
                    $this->flash('success', 'Student record updated.');
                    $this->redirect("students/preProfile/{$id}");
                }
            }
        }

        $pageTitle = 'Edit Pre-School Student';
        ob_start();
        include MODULE_PATH . '/students/views/edit_pre.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET /students/grRegister
    public function grRegister(): void {
        Auth::requirePermission('students.view');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $classId       = (int)($_GET['class_id']   ?? 0);
        $sessions      = $this->sessionModel->all('start_date', 'DESC');
        $classes       = $this->classModel->allActive();
        $entries       = $this->model->getGRRegister($sessionId, $classId);
        $currentSession= $sessionId ? $this->sessionModel->find($sessionId) : $activeSession;

        $pageTitle = 'General Register (GR)';
        ob_start();
        include MODULE_PATH . '/students/views/gr_register.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // POST /students/delete/{id}
    public function delete(string $id): void {
        Auth::requirePermission('students.delete');
        $student = $this->model->find((int)$id);
        if ($student) {
            $this->model->delete((int)$id);
            Auth::logActivity('delete', 'students', "Deleted student GR#{$student['gr_no']}");
            $this->flash('success', 'Student record deleted.');
        }
        $this->redirect('students/index');
    }

    // ─── TRANSFER CERTIFICATE ────────────────────────────────
    public function tc(string $id): void {
        Auth::requirePermission('students.view');
        $db      = Database::getInstance();
        $student = $this->model->find((int)$id);
        if (!$student) { $this->flash('error','Student not found.'); $this->redirect('students/index'); }

        // Get GR record
        $stmt = $db->prepare(
            "SELECT gr.*, c.name AS class_name, ses.name AS session_name
             FROM general_register gr
             JOIN classes c ON c.id = gr.class_id
             JOIN sessions ses ON ses.id = gr.session_id
             WHERE gr.student_id = ? ORDER BY gr.id DESC LIMIT 1"
        );
        $stmt->execute([(int)$id]);
        $tc = $stmt->fetch();
        if (!$tc) { $this->flash('error','No GR record found for this student.'); $this->redirect('students/profile/'.$id); }

        // Last class from history
        $stmt = $db->prepare(
            "SELECT c.name FROM student_class_history sch
             JOIN classes c ON c.id = sch.class_id
             WHERE sch.student_id = ? ORDER BY sch.id DESC LIMIT 1"
        );
        $stmt->execute([(int)$id]);
        $lastClass = ['name' => $stmt->fetchColumn() ?: $tc['class_name']];

        // Last session
        $stmt = $db->prepare("SELECT name FROM sessions WHERE id = ?");
        $stmt->execute([$tc['session_id']]);
        $lastSession = ['name' => $stmt->fetchColumn()];

        $pageTitle = 'Transfer Certificate — ' . $student['name'];
        ob_start(); include MODULE_PATH . '/students/views/tc.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function issueTc(string $id): void {
        Auth::requirePermission('students.create');
        if (!self::validateCsrf()) { $this->flash('error','Invalid request.'); $this->redirect('students/tc/'.$id); }

        $db = Database::getInstance();
        $db->prepare(
            "UPDATE general_register SET tc_issued=1, tc_date=? WHERE student_id=?"
        )->execute([date('Y-m-d'), (int)$id]);

        Auth::logActivity('edit', 'students', "TC issued for student #{$id}");
        $this->flash('success', 'Transfer Certificate marked as issued.');
        $this->redirect('students/tc/'.$id);
    }
}
