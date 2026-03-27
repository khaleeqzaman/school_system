<?php
// modules/attendance/controllers/AttendanceController.php

require_once MODULE_PATH . '/attendance/models/AttendanceModel.php';
require_once MODULE_PATH . '/classes/models/ClassModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';

class AttendanceController extends Controller {
    private AttendanceModel $model;
    private ClassModel      $classModel;
    private SessionModel    $sessionModel;

    public function __construct() {
        Auth::require();
        $this->model        = new AttendanceModel();
        $this->classModel   = new ClassModel();
        $this->sessionModel = new SessionModel();
    }

    // ─── INDEX: choose what to mark ──────────────────────────
    public function index(): void {
        Auth::requirePermission('attendance.view');
        $activeSession = $this->sessionModel->getActive();
        $today         = date('Y-m-d');
        $pageTitle     = 'Attendance';
        ob_start(); include MODULE_PATH . '/attendance/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── STUDENT ATTENDANCE ──────────────────────────────────
    // GET  /attendance/students  — pick class + date
    // POST /attendance/students  — save
    public function students(): void {
        Auth::requirePermission('attendance.manage');

        $activeSession = $this->sessionModel->getActive();
        if (!$activeSession) {
            $this->flash('error', 'No active session. Please activate a session first.');
            $this->redirect('sessions/index');
        }

        $sessionId = (int)($_GET['session_id'] ?? $_POST['session_id'] ?? $activeSession['id']);
        $classId   = (int)($_GET['class_id']   ?? $_POST['class_id']   ?? 0);
        $sectionId = (int)($_GET['section_id'] ?? $_POST['section_id'] ?? 0) ?: null;
        $date      = $_GET['date'] ?? $_POST['date'] ?? date('Y-m-d');

        $classes   = $this->classModel->allActive();
        // Filter to non-pre_gr only
        $classes   = array_filter($classes, fn($c) => !$c['is_pre_gr']);

        // Load sections for selected class
        $sections  = [];
        if ($classId) {
            $db    = Database::getInstance();
            $stmt  = $db->prepare("SELECT * FROM sections WHERE class_id = ? AND status = 'active' AND deleted_at IS NULL ORDER BY name");
            $stmt->execute([$classId]);
            $sections = $stmt->fetchAll();
        }

        $students  = [];
        $isMarked  = false;
        $currentClass = null;

        if ($classId) {
            $students     = $this->model->getClassForDate($classId, $sessionId, $date, $sectionId);
            $isMarked     = $this->model->isMarked($classId, $sessionId, $date);
            $currentClass = $this->classModel->find($classId);
        }

        // POST — save attendance
        if ($this->isPost() && isset($_POST['save_attendance'])) {
            if (!self::validateCsrf()) {
                $this->flash('error', 'Invalid request.');
            } else {
                $records = [];
                foreach ($students as $s) {
                    $records[$s['student_id']] = [
                        'status' => $_POST['status'][$s['student_id']] ?? 'present',
                        'note'   => $_POST['note'][$s['student_id']] ?? '',
                    ];
                }
                $result = $this->model->saveClassAttendance(
                    $records, $classId, $sessionId, $date, Auth::user()['id']
                );
                Auth::logActivity('create', 'attendance',
                    "Marked attendance: class #{$classId} date {$date} — {$result['saved']} students");
                $this->flash('success', "Attendance saved for {$result['saved']} students.");
                $this->redirect("attendance/students?class_id={$classId}&date={$date}&session_id={$sessionId}");
            }
        }

        $pageTitle = 'Student Attendance';
        ob_start(); include MODULE_PATH . '/attendance/views/students.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── STAFF ATTENDANCE ────────────────────────────────────
    public function staff(): void {
        Auth::requirePermission('attendance.manage');

        $date     = $_GET['date'] ?? $_POST['date'] ?? date('Y-m-d');
        $staffList = $this->model->getStaffForDate($date);
        $isMarked  = $this->model->isStaffMarked($date);

        if ($this->isPost() && isset($_POST['save_attendance'])) {
            if (!self::validateCsrf()) {
                $this->flash('error', 'Invalid request.');
            } else {
                $records = [];
                foreach ($staffList as $s) {
                    $records[$s['staff_id']] = [
                        'status'   => $_POST['status'][$s['staff_id']]   ?? 'present',
                        'check_in' => $_POST['check_in'][$s['staff_id']] ?? '',
                        'note'     => $_POST['note'][$s['staff_id']]     ?? '',
                    ];
                }
                $saved = $this->model->saveStaffAttendance($records, $date, Auth::user()['id']);
                Auth::logActivity('create', 'attendance', "Marked staff attendance: {$date} — {$saved} staff");
                $this->flash('success', "Staff attendance saved for {$saved} members.");
                $this->redirect("attendance/staff?date={$date}");
            }
        }

        $pageTitle = 'Staff Attendance';
        ob_start(); include MODULE_PATH . '/attendance/views/staff.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── MONTHLY REPORT — STUDENTS ───────────────────────────
    public function report(): void {
        Auth::requirePermission('attendance.view');

        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $classId       = (int)($_GET['class_id']   ?? 0);
        $month         = (int)($_GET['month']       ?? date('n'));
        $year          = (int)($_GET['year']        ?? date('Y'));

        $classes  = array_filter($this->classModel->allActive(), fn($c) => !$c['is_pre_gr']);
        $sessions = $this->sessionModel->all('start_date', 'DESC');

        $summary      = [];
        $workingDays  = 0;
        $currentClass = null;

        if ($classId && $sessionId) {
            $summary      = $this->model->getClassMonthlySummary($classId, $sessionId, $month, $year);
            $workingDays  = $this->model->getWorkingDays($classId, $sessionId, $month, $year);
            $currentClass = $this->classModel->find($classId);
        }

        $pageTitle = 'Attendance Report';
        ob_start(); include MODULE_PATH . '/attendance/views/report.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── MONTHLY REPORT — STAFF ──────────────────────────────
    public function staffReport(): void {
        Auth::requirePermission('attendance.view');

        $month   = (int)($_GET['month'] ?? date('n'));
        $year    = (int)($_GET['year']  ?? date('Y'));
        $summary = $this->model->getStaffMonthlySummary($month, $year);

        $pageTitle = 'Staff Attendance Report';
        ob_start(); include MODULE_PATH . '/attendance/views/staff_report.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }
}
