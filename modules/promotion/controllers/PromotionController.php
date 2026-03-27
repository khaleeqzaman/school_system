<?php
// modules/promotion/controllers/PromotionController.php

require_once MODULE_PATH . '/promotion/models/PromotionModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';
require_once MODULE_PATH . '/classes/models/ClassModel.php';

class PromotionController extends Controller {
    private PromotionModel $model;
    private SessionModel   $sessionModel;
    private ClassModel     $classModel;

    public function __construct() {
        Auth::require();
        Auth::requirePermission('students.create');
        $this->model        = new PromotionModel();
        $this->sessionModel = new SessionModel();
        $this->classModel   = new ClassModel();
    }

    public function index(): void {
        $sessions      = $this->sessionModel->all('start_date', 'DESC');
        $activeSession = $this->sessionModel->getActive();
        $pageTitle     = 'Session Promotion';
        ob_start(); include MODULE_PATH . '/promotion/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function preview(): void {
        $fromSessionId = (int)($_GET['from_session'] ?? 0);
        $toSessionId   = (int)($_GET['to_session']   ?? 0);
        $type          = $_GET['type'] ?? 'gr';
        $classId       = (int)($_GET['class_id'] ?? 0);

        if (!$fromSessionId || !$toSessionId) { $this->flash('error','Please select both sessions.'); $this->redirect('promotion/index'); }
        if ($fromSessionId === $toSessionId)   { $this->flash('error','Sessions must be different.'); $this->redirect('promotion/index'); }

        $fromSession = $this->sessionModel->find($fromSessionId);
        $toSession   = $this->sessionModel->find($toSessionId);
        $allClasses  = $this->model->getAllClasses();

        if ($type === 'pre') {
            $students = $this->model->getPreStudents($fromSessionId, $classId);
            foreach ($students as &$s) {
                $next = $this->model->getNextClass($s['class_id']);
                $s['suggested_class_id'] = $next ? $next['id'] : $s['class_id'];
                $s['is_final_class']     = false;
            }
            unset($s);
        } else {
            $students = $this->model->getStudentsForPromotion($fromSessionId, $classId);
            foreach ($students as &$s) {
                $next = $this->model->getNextClass($s['class_id']);
                $s['suggested_class_id'] = $next ? $next['id'] : $s['class_id'];
                $s['is_final_class']     = !$next;
            }
            unset($s);
        }

        $pageTitle = 'Promotion Preview';
        ob_start(); include MODULE_PATH . '/promotion/views/preview.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function process(): void {
        if (!self::validateCsrf() || !$this->isPost()) { $this->flash('error','Invalid request.'); $this->redirect('promotion/index'); }

        $fromSessionId = (int)($_POST['from_session_id'] ?? 0);
        $toSessionId   = (int)($_POST['to_session_id']   ?? 0);
        $type          = $_POST['type'] ?? 'gr';

        if (!$fromSessionId || !$toSessionId) { $this->flash('error','Invalid session data.'); $this->redirect('promotion/index'); }

        $decisions  = [];
        $studentIds = $_POST['student_ids'] ?? [];
        foreach ($studentIds as $sid) {
            $sid = (int)$sid;
            $decisions[$sid] = [
                'action'     => $_POST['action'][$sid]     ?? 'promote',
                'class_id'   => (int)($_POST['class_id'][$sid]   ?? 0),
                'section_id' => (int)($_POST['section_id'][$sid] ?? 0) ?: null,
            ];
        }

        if (empty($decisions)) { $this->flash('error','No students selected.'); $this->redirect('promotion/index'); }

        $result = $type === 'pre'
            ? $this->model->promotePreStudents($fromSessionId, $toSessionId, $decisions)
            : $this->model->promote($fromSessionId, $toSessionId, $decisions);

        Auth::logActivity('create', 'promotion', "Promoted {$result['promoted']} students to session #{$toSessionId}");

        $msg = "Done. Promoted: {$result['promoted']}";
        if (!empty($result['repeated'])) $msg .= ", Repeated: {$result['repeated']}";
        $msg .= ", Left: {$result['left']}, Skipped: {$result['skipped']}.";

        $this->flash(empty($result['errors']) ? 'success' : 'error', $msg);
        $this->redirect('promotion/index');
    }
}
