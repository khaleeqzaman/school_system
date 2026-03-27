<?php
// modules/reports/controllers/ReportsController.php

require_once MODULE_PATH . '/classes/models/ClassModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';

class ReportsController extends Controller {

    private ClassModel   $classModel;
    private SessionModel $sessionModel;

    public function __construct() {
        Auth::require();
        Auth::requirePermission('reports.view');
        $this->classModel   = new ClassModel();
        $this->sessionModel = new SessionModel();
    }

    // ─── INDEX ────────────────────────────────────────────────
    public function index(): void {
        $pageTitle = 'Reports';
        ob_start(); include MODULE_PATH . '/reports/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── STUDENT LIST ─────────────────────────────────────────
    public function students(): void {
        $db        = Database::getInstance();
        $sessions  = $this->sessionModel->all('start_date', 'DESC');
        $classes   = $this->classModel->allActive();
        $active    = $this->sessionModel->getActive();

        $sessionId = (int)($_GET['session_id'] ?? $active['id'] ?? 0);
        $classId   = (int)($_GET['class_id']   ?? 0);
        $status    = $_GET['status'] ?? 'active';
        $type      = $_GET['type']   ?? 'gr';

        $students = [];
        if ($sessionId) {
            if ($type === 'pre') {
                $sql = "SELECT ps.*, c.name AS class_name
                        FROM pre_students ps
                        JOIN classes c ON c.id = ps.class_id
                        WHERE ps.session_id = ? AND ps.deleted_at IS NULL";
                $params = [$sessionId];
                if ($classId) { $sql .= " AND ps.class_id = ?"; $params[] = $classId; }
                if ($status !== 'all') { $sql .= " AND ps.status = ?"; $params[] = $status; }
                $sql .= " ORDER BY c.order_sequence, ps.roll_no, ps.name";
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
                $students = $stmt->fetchAll();
            } else {
                $sql = "SELECT s.*, c.name AS class_name, sch.roll_no,
                               sec.name AS section_name
                        FROM students s
                        JOIN student_class_history sch ON sch.student_id = s.id AND sch.session_id = ?
                        JOIN classes c ON c.id = sch.class_id
                        LEFT JOIN sections sec ON sec.id = sch.section_id
                        WHERE s.deleted_at IS NULL";
                $params = [$sessionId];
                if ($classId) { $sql .= " AND sch.class_id = ?"; $params[] = $classId; }
                if ($status !== 'all') { $sql .= " AND s.status = ?"; $params[] = $status; }
                $sql .= " ORDER BY c.order_sequence, sch.roll_no, s.name";
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
                $students = $stmt->fetchAll();
            }
        }

        $currentClass   = $classId ? $this->classModel->find($classId) : null;
        $currentSession = $sessionId ? $this->sessionModel->find($sessionId) : null;

        $pageTitle = 'Student List Report';
        ob_start(); include MODULE_PATH . '/reports/views/students.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── FEE COLLECTION REPORT ────────────────────────────────
    public function feeCollection(): void {
        $db       = Database::getInstance();
        $sessions = $this->sessionModel->all('start_date', 'DESC');
        $active   = $this->sessionModel->getActive();

        $sessionId = (int)($_GET['session_id'] ?? $active['id'] ?? 0);
        $from      = $_GET['from'] ?? date('Y-m-01');
        $to        = $_GET['to']   ?? date('Y-m-d');

        $receipts = [];
        $totals   = ['total' => 0, 'count' => 0];

        if ($sessionId) {
            $stmt = $db->prepare(
                "SELECT r.id, r.receipt_no, r.payment_date, r.total_amount,
                        r.payment_method, r.is_cancelled,
                        s.name AS student_name, s.gr_no,
                        c.name AS class_name
                 FROM receipts r
                 JOIN students s ON s.id = r.student_id
                 LEFT JOIN student_class_history sch
                       ON sch.student_id = s.id AND sch.session_id = r.session_id AND sch.status='active'
                 LEFT JOIN classes c ON c.id = sch.class_id
                 WHERE r.session_id = ?
                   AND r.payment_date BETWEEN ? AND ?
                   AND r.is_cancelled = 0
                 ORDER BY r.payment_date DESC, r.id DESC"
            );
            $stmt->execute([$sessionId, $from, $to]);
            $receipts = $stmt->fetchAll();

            foreach ($receipts as $r) {
                $totals['total'] += $r['total_amount'];
                $totals['count']++;
            }
        }

        $currentSession = $sessionId ? $this->sessionModel->find($sessionId) : null;
        $pageTitle = 'Fee Collection Report';
        ob_start(); include MODULE_PATH . '/reports/views/fee_collection.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── SALARY REPORT ────────────────────────────────────────
    public function salary(): void {
        $db    = Database::getInstance();
        $month = (int)($_GET['month'] ?? date('n'));
        $year  = (int)($_GET['year']  ?? date('Y'));

        $stmt = $db->prepare(
            "SELECT sl.*, s.name AS staff_name, s.employee_code,
                    s.designation, s.department
             FROM salary_ledger sl
             JOIN staff s ON s.id = sl.staff_id
             WHERE sl.month = ? AND sl.year = ?
             ORDER BY s.name"
        );
        $stmt->execute([$month, $year]);
        $ledger = $stmt->fetchAll();

        $totals = [
            'gross' => array_sum(array_column($ledger, 'gross_salary')),
            'net'   => array_sum(array_column($ledger, 'net_salary')),
            'paid'  => array_sum(array_column($ledger, 'paid_amount')),
        ];

        $pageTitle = 'Salary Report';
        ob_start(); include MODULE_PATH . '/reports/views/salary.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── OUTSTANDING FEES ─────────────────────────────────────
    public function outstanding(): void {
        $this->redirect('fees/outstanding');
    }

    // ─── ATTENDANCE SUMMARY ───────────────────────────────────
    public function attendance(): void {
        $this->redirect('attendance/report');
    }
}
