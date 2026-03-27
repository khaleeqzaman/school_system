<?php
// modules/admissions/controllers/AdmissionsController.php

require_once MODULE_PATH . '/students/models/StudentModel.php';
require_once MODULE_PATH . '/students/models/PreStudentModel.php';
require_once MODULE_PATH . '/classes/models/ClassModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';

class AdmissionsController extends Controller {
    private StudentModel    $studentModel;
    private PreStudentModel $preModel;
    private ClassModel      $classModel;
    private SessionModel    $sessionModel;

    public function __construct() {
        Auth::require();
        $this->studentModel = new StudentModel();
        $this->preModel     = new PreStudentModel();
        $this->classModel   = new ClassModel();
        $this->sessionModel = new SessionModel();
    }

    // GET /admissions/index — choose admission type
    public function index(): void {
        Auth::requirePermission('students.create');
        $activeSession = $this->sessionModel->getActive();
        $classes       = $this->classModel->allActive();
        $pageTitle     = 'New Admission';
        ob_start();
        include MODULE_PATH . '/admissions/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET/POST /admissions/preAdmission — Nursery, KG-1, KG-2
    public function preAdmission(): void {
        Auth::requirePermission('students.create');
        $activeSession = $this->sessionModel->getActive();
        if (!$activeSession) {
            $this->flash('error', 'No active session found. Please activate a session first.');
            $this->redirect('sessions/index');
        }

        // Only pre-GR classes
        $db     = Database::getInstance();
        $stmt   = $db->prepare("SELECT * FROM classes WHERE is_pre_gr = 1 AND status = 'active' AND deleted_at IS NULL ORDER BY order_sequence");
        $stmt->execute();
        $classes = $stmt->fetchAll();
        $errors  = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $data   = $this->collectPreStudentData($activeSession['id']);
                $errors = $this->validateStudentData($data);

                if (empty($errors)) {
                    // Auto roll number
                    $data['roll_no'] = getNextRollNumber(
                        $data['class_id'],
                        $data['session_id'],
                        $data['section_id'] ?: null
                    );

                    $id = $this->preModel->insert($data);
                    Auth::logActivity('create', 'admissions', "Pre-admission: {$data['name']}");
                    $this->flash('success', "'{$data['name']}' admitted successfully. Roll No: {$data['roll_no']}");
                    $this->redirect("students/preProfile/{$id}");
                }
            }
        }

        $pageTitle = 'Pre-School Admission (Nursery / KG)';
        ob_start();
        include MODULE_PATH . '/admissions/views/pre_form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET/POST /admissions/grAdmission — Class 1 to Class 8
    public function grAdmission(): void {
        Auth::requirePermission('students.create');
        $activeSession = $this->sessionModel->getActive();
        if (!$activeSession) {
            $this->flash('error', 'No active session found. Please activate a session first.');
            $this->redirect('sessions/index');
        }

        // Only GR classes
        $db   = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM classes WHERE is_pre_gr = 0 AND status = 'active' AND deleted_at IS NULL ORDER BY order_sequence");
        $stmt->execute();
        $classes = $stmt->fetchAll();
        $errors  = [];

        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $data   = $this->collectGRStudentData($activeSession['id']);
                $errors = $this->validateStudentData($data, true);

                if (empty($errors)) {
                    $db->beginTransaction();
                    try {
                        // Generate GR number
                        $grNo = generateGrNumber();

                        // Insert student
                        $studentId = $this->studentModel->insert([
                            'gr_no'           => $grNo,
                            'name'            => $data['name'],
                            'father_name'     => $data['father_name'],
                            'mother_name'     => $data['mother_name'],
                            'place_of_birth'  => $data['place_of_birth'],
                            'date_of_birth'   => $data['date_of_birth'],
                            'caste'           => $data['caste'],
                            'religion'        => $data['religion'],
                            'b_form_no'       => $data['b_form_no'],
                            'father_cnic'     => $data['father_cnic'],
                            'previous_school' => $data['previous_school'],
                            'previous_gr_no'  => $data['previous_gr_no'],
                            'reason_of_leaving' => $data['reason_of_leaving'],
                            'admission_date'  => $data['admission_date'],
                            'status'          => 'active',
                        ]);

                        // Auto roll number
                        $rollNo = getNextRollNumber(
                            $data['class_id'],
                            $data['session_id'],
                            $data['section_id'] ?: null
                        );

                        // Insert class history
                        $db->prepare(
                            "INSERT INTO student_class_history
                             (student_id, session_id, class_id, section_id, roll_no, status)
                             VALUES (?, ?, ?, ?, ?, 'active')"
                        )->execute([
                            $studentId,
                            $data['session_id'],
                            $data['class_id'],
                            $data['section_id'] ?: null,
                            $rollNo,
                        ]);

                        // Insert GR register entry
                        $db->prepare(
                            "INSERT INTO general_register
                             (gr_no, student_id, class_id, session_id, admission_date)
                             VALUES (?, ?, ?, ?, ?)"
                        )->execute([
                            $grNo,
                            $studentId,
                            $data['class_id'],
                            $data['session_id'],
                            $data['admission_date'],
                        ]);

                        $db->commit();
                        Auth::logActivity('create', 'admissions', "GR Admission: {$data['name']} GR#{$grNo}");
                        $this->flash('success', "'{$data['name']}' admitted. GR No: {$grNo} | Roll No: {$rollNo}");
                        $this->redirect("students/profile/{$studentId}");

                    } catch (Exception $e) {
                        $db->rollBack();
                        $errors[] = 'Admission failed. Please try again. Error: ' . $e->getMessage();
                    }
                }
            }
        }

        $pageTitle = 'GR Admission (Class 1 — Class 8)';
        ob_start();
        include MODULE_PATH . '/admissions/views/gr_form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // AJAX: get sections by class
    public function sectionsByClass(): void {
        $classId = (int)($_GET['class_id'] ?? 0);
        $db      = Database::getInstance();
        $stmt    = $db->prepare("SELECT * FROM sections WHERE class_id = ? AND status = 'active' AND deleted_at IS NULL ORDER BY name");
        $stmt->execute([$classId]);
        $this->json($stmt->fetchAll());
    }

    // AJAX: get next roll number
    public function nextRoll(): void {
        $classId   = (int)($_GET['class_id']   ?? 0);
        $sessionId = (int)($_GET['session_id'] ?? 0);
        $sectionId = (int)($_GET['section_id'] ?? 0) ?: null;
        if ($classId && $sessionId) {
            $this->json(['roll_no' => getNextRollNumber($classId, $sessionId, $sectionId)]);
        } else {
            $this->json(['roll_no' => 1]);
        }
    }

    private function collectPreStudentData(int $sessionId): array {
        return [
            'session_id'      => $sessionId,
            'class_id'        => (int)($_POST['class_id'] ?? 0),
            'section_id'      => (int)($_POST['section_id'] ?? 0) ?: null,
            'name'            => $this->input('name'),
            'father_name'     => $this->input('father_name'),
            'mother_name'     => $this->input('mother_name'),
            'place_of_birth'  => $this->input('place_of_birth'),
            'date_of_birth'   => $this->input('date_of_birth') ?: null,
            'caste'           => $this->input('caste'),
            'religion'        => $this->input('religion'),
            'b_form_no'       => $this->input('b_form_no'),
            'father_cnic'     => $this->input('father_cnic'),
            'previous_school' => $this->input('previous_school'),
            'admission_date'  => $this->input('admission_date'),
        ];
    }

    private function collectGRStudentData(int $sessionId): array {
        return [
            'session_id'       => $sessionId,
            'class_id'         => (int)($_POST['class_id'] ?? 0),
            'section_id'       => (int)($_POST['section_id'] ?? 0) ?: null,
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
        ];
    }

    private function validateStudentData(array $data, bool $isGR = false): array {
        $errors = [];
        if (empty($data['name']))           $errors[] = 'Student name is required.';
        if (empty($data['father_name']))    $errors[] = 'Father name is required.';
        if (empty($data['admission_date'])) $errors[] = 'Admission date is required.';
        if (empty($data['class_id']))       $errors[] = 'Please select a class.';
        return $errors;
    }
}
