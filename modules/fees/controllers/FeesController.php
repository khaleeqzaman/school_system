<?php
// modules/fees/controllers/FeesController.php

require_once MODULE_PATH . '/fees/models/FeeModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';
require_once MODULE_PATH . '/classes/models/ClassModel.php';
require_once MODULE_PATH . '/students/models/StudentModel.php';

class FeesController extends Controller {
    private FeeModel     $model;
    private SessionModel $sessionModel;
    private ClassModel   $classModel;
    private StudentModel $studentModel;

    public function __construct() {
        Auth::require();
        $this->model        = new FeeModel();
        $this->sessionModel = new SessionModel();
        $this->classModel   = new ClassModel();
        $this->studentModel = new StudentModel();
    }

    // ─── INDEX / DASHBOARD ───────────────────────────────────
    public function index(): void {
        Auth::requirePermission('fees.view');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $sessions      = $this->sessionModel->all('start_date', 'DESC');
        $stats         = $sessionId ? $this->model->getSessionStats($sessionId) : null;
        $recentReceipts= $sessionId ? $this->model->getRecentReceipts(10, $sessionId) : [];
        $currentSession= $sessionId ? $this->sessionModel->find($sessionId) : $activeSession;

        $pageTitle = 'Fee Management';
        ob_start(); include MODULE_PATH . '/fees/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── FEE STRUCTURE ───────────────────────────────────────
    public function structure(): void {
        Auth::requirePermission('fees.manage');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $sessions      = $this->sessionModel->all('start_date', 'DESC');
        $classes       = $this->classModel->allActive();
        $feeTypes      = $this->model->activeFeeTypes();
        $structure     = $sessionId ? $this->model->getStructure($sessionId) : [];
        $currentSession= $sessionId ? $this->sessionModel->find($sessionId) : $activeSession;

        // Build lookup: [class_id][fee_type_id] => amount
        $lookup = [];
        foreach ($structure as $row) {
            $lookup[$row['class_id']][$row['fee_type_id']] = $row['amount'];
        }

        $pageTitle = 'Fee Structure';
        ob_start(); include MODULE_PATH . '/fees/views/structure.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // POST /fees/saveStructure
    public function saveStructure(): void {
        Auth::requirePermission('fees.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('fees/structure'); }

        $sessionId = (int)($_POST['session_id'] ?? 0);
        if (!$sessionId) { $this->flash('error', 'Session required.'); $this->redirect('fees/structure'); }

        $amounts = $_POST['amounts'] ?? []; // [class_id][fee_type_id] => amount
        $count = 0;
        foreach ($amounts as $classId => $feeTypes) {
            foreach ($feeTypes as $feeTypeId => $amount) {
                $this->model->upsertStructure($sessionId, (int)$classId, (int)$feeTypeId, (float)$amount);
                $count++;
            }
        }
        Auth::logActivity('edit', 'fees', "Saved fee structure: {$count} entries for session #{$sessionId}");
        $this->flash('success', "Fee structure saved. {$count} entries updated.");
        $this->redirect("fees/structure?session_id={$sessionId}");
    }

    // POST /fees/copyStructure
    public function copyStructure(): void {
        Auth::requirePermission('fees.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('fees/structure'); }

        $fromSession = (int)($_POST['from_session_id'] ?? 0);
        $toSession   = (int)($_POST['to_session_id'] ?? 0);
        if (!$fromSession || !$toSession) { $this->flash('error', 'Both sessions required.'); $this->redirect('fees/structure'); }

        $count = $this->model->copyStructure($fromSession, $toSession);
        $this->flash('success', "Copied {$count} fee structure entries.");
        $this->redirect("fees/structure?session_id={$toSession}");
    }

    // ─── GENERATE FEES ───────────────────────────────────────
    public function generate(): void {
        Auth::requirePermission('fees.manage');
        $activeSession = $this->sessionModel->getActive();
        $sessions      = $this->sessionModel->all('start_date', 'DESC');
        $classes       = $this->classModel->allActive();

        $pageTitle = 'Generate Monthly Fees';
        ob_start(); include MODULE_PATH . '/fees/views/generate.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // POST /fees/runGenerate
    public function runGenerate(): void {
        Auth::requirePermission('fees.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('fees/generate'); }

        $sessionId = (int)($_POST['session_id'] ?? 0);
        $month     = (int)($_POST['month'] ?? 0);
        $year      = (int)($_POST['year'] ?? date('Y'));
        $classId   = (int)($_POST['class_id'] ?? 0);

        if (!$sessionId || !$month) { $this->flash('error', 'Session and month are required.'); $this->redirect('fees/generate'); }

        $result = $this->model->batchGenerateMonthly($sessionId, $month, $year, $classId);
        Auth::logActivity('create', 'fees', "Generated monthly fees: month={$month}/{$year} session={$sessionId}");
        $this->flash('success',
            "Done! {$result['generated']} students got new entries, {$result['skipped']} already had entries. Total: {$result['total']} students."
        );
        $this->redirect('fees/generate');
    }

    // ─── COLLECT FEE ─────────────────────────────────────────
    // GET /fees/collect — search for student
    public function collect(): void {
        Auth::requirePermission('fees.collect');
        $activeSession = $this->sessionModel->getActive();
        $sessions      = $this->sessionModel->all('start_date', 'DESC');
        $search        = trim($_GET['search'] ?? '');
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $students      = [];

        if ($search && $sessionId) {
            $db = Database::getInstance();
            $stmt = $db->prepare(
                "SELECT s.*, sch.roll_no, c.name AS class_name, sec.name AS section_name
                 FROM students s
                 JOIN student_class_history sch ON sch.student_id=s.id AND sch.session_id=?
                 JOIN classes c ON c.id=sch.class_id
                 LEFT JOIN sections sec ON sec.id=sch.section_id
                 WHERE s.deleted_at IS NULL
                 AND (s.name LIKE ? OR s.gr_no LIKE ? OR s.father_name LIKE ?)
                 ORDER BY s.name LIMIT 20"
            );
            $stmt->execute([$sessionId, "%{$search}%", "%{$search}%", "%{$search}%"]);
            $students = $stmt->fetchAll();
        }

        $pageTitle = 'Collect Fee';
        ob_start(); include MODULE_PATH . '/fees/views/collect.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // GET /fees/collectForm/{studentId}?session_id=X
    public function collectForm(string $studentId): void {
        Auth::requirePermission('fees.collect');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $student       = $this->studentModel->findWithClass((int)$studentId);
        if (!$student) { $this->flash('error', 'Student not found.'); $this->redirect('fees/collect'); }

        $unpaid  = $this->model->getUnpaidEntries((int)$studentId, $sessionId);
        $feeCat  = $this->model->getStudentFeeCategory((int)$studentId, $sessionId);
        $ledger  = $this->model->getStudentLedger((int)$studentId, $sessionId);
        $sessions= $this->sessionModel->all('start_date', 'DESC');

        $pageTitle = 'Collect Fee — ' . $student['name'];
        ob_start(); include MODULE_PATH . '/fees/views/collect_form.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // POST /fees/processPayment
    public function processPayment(): void {
        Auth::requirePermission('fees.collect');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('fees/collect'); }

        $studentId     = (int)($_POST['student_id'] ?? 0);
        $sessionId     = (int)($_POST['session_id'] ?? 0);
        $paymentDate   = $this->input('payment_date') ?: date('Y-m-d');
        $paymentMethod = $this->input('payment_method') ?: 'cash';
        $bankRef       = $this->input('bank_reference');
        $notes         = $this->input('notes');
        $entries       = $_POST['pay'] ?? []; // [ledger_id => amount]

        if (!$studentId || !$sessionId || empty($entries)) {
            $this->flash('error', 'No payment data received.');
            $this->redirect("fees/collectForm/{$studentId}?session_id={$sessionId}");
        }

        // Validate amounts
        $items = [];
        $total = 0;
        foreach ($entries as $ledgerId => $amount) {
            $amount = (float)$amount;
            if ($amount <= 0) continue;
            $items[(int)$ledgerId] = $amount;
            $total += $amount;
        }

        if (empty($items) || $total <= 0) {
            $this->flash('error', 'No valid amounts entered.');
            $this->redirect("fees/collectForm/{$studentId}?session_id={$sessionId}");
        }

        $db = Database::getInstance();
        $db->beginTransaction();
        try {
            // Create receipt
            $receiptNo = generateReceiptNumber();
            $db->prepare(
                "INSERT INTO receipts (receipt_no, student_id, session_id, total_amount, payment_date, payment_method, bank_reference, received_by, notes)
                 VALUES (?,?,?,?,?,?,?,?,?)"
            )->execute([$receiptNo, $studentId, $sessionId, $total, $paymentDate, $paymentMethod, $bankRef, Auth::user()['id'], $notes]);
            $receiptId = (int)$db->lastInsertId();

            foreach ($items as $ledgerId => $amount) {
                // Insert receipt item
                $db->prepare(
                    "INSERT INTO receipt_items (receipt_id, fee_ledger_id, amount_paid) VALUES (?,?,?)"
                )->execute([$receiptId, $ledgerId, $amount]);

                // Update ledger
                $db->prepare(
                    "UPDATE fee_ledger
                     SET paid_amount = paid_amount + ?,
                         status = CASE
                             WHEN (paid_amount + ?) >= net_amount THEN 'paid'
                             WHEN (paid_amount + ?) > 0 THEN 'partial'
                             ELSE 'unpaid'
                         END,
                         updated_at = NOW()
                     WHERE id = ?"
                )->execute([$amount, $amount, $amount, $ledgerId]);
            }

            $db->commit();
            Auth::logActivity('create', 'fees', "Receipt #{$receiptNo} — student #{$studentId} — {$total}");
            $this->flash('success', "Payment recorded. Receipt No: <strong>{$receiptNo}</strong>");
            $this->redirect("fees/receipt/{$receiptId}");

        } catch (Exception $e) {
            $db->rollBack();
            $this->flash('error', 'Payment failed: ' . $e->getMessage());
            $this->redirect("fees/collectForm/{$studentId}?session_id={$sessionId}");
        }
    }

    // ─── RECEIPT VIEW / PRINT ────────────────────────────────
    public function receipt(string $id): void {
        Auth::requirePermission('fees.view');
        $receipt = $this->model->getReceipt((int)$id);
        if (!$receipt) { $this->flash('error', 'Receipt not found.'); $this->redirect('fees/index'); }
        $items   = $this->model->getReceiptItems((int)$id);
        $student = $this->studentModel->findWithClass($receipt['student_id']);

        $pageTitle = 'Receipt #' . $receipt['receipt_no'];
        ob_start(); include MODULE_PATH . '/fees/views/receipt.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // POST /fees/cancelReceipt/{id}
    public function cancelReceipt(string $id): void {
        Auth::requirePermission('fees.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('fees/index'); }

        $receipt = $this->model->getReceipt((int)$id);
        if (!$receipt || $receipt['is_cancelled']) { $this->flash('error', 'Receipt not found or already cancelled.'); $this->redirect('fees/index'); }

        $db = Database::getInstance();
        $db->beginTransaction();
        try {
            // Reverse ledger payments
            $items = $this->model->getReceiptItems((int)$id);
            foreach ($items as $item) {
                $db->prepare(
                    "UPDATE fee_ledger
                     SET paid_amount = GREATEST(0, paid_amount - ?),
                         status = CASE
                             WHEN GREATEST(0, paid_amount - ?) = 0 THEN 'unpaid'
                             WHEN GREATEST(0, paid_amount - ?) < net_amount THEN 'partial'
                             ELSE 'paid' END,
                         updated_at = NOW()
                     WHERE id = ?"
                )->execute([$item['amount_paid'], $item['amount_paid'], $item['amount_paid'], $item['fee_ledger_id']]);
            }
            $db->prepare("UPDATE receipts SET is_cancelled=1 WHERE id=?")->execute([(int)$id]);
            $db->commit();
            Auth::logActivity('delete', 'fees', "Cancelled receipt #{$receipt['receipt_no']}");
            $this->flash('success', "Receipt #{$receipt['receipt_no']} cancelled and payment reversed.");
        } catch (Exception $e) {
            $db->rollBack();
            $this->flash('error', 'Cancellation failed: ' . $e->getMessage());
        }
        $this->redirect("fees/receipt/{$id}");
    }

    // ─── STUDENT LEDGER ──────────────────────────────────────
    public function ledger(string $studentId): void {
        Auth::requirePermission('fees.view');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $student       = $this->studentModel->findWithClass((int)$studentId);
        if (!$student) { $this->flash('error', 'Student not found.'); $this->redirect('fees/index'); }

        $ledger   = $sessionId ? $this->model->getStudentLedger((int)$studentId, $sessionId) : [];
        $feeCat   = $sessionId ? $this->model->getStudentFeeCategory((int)$studentId, $sessionId) : null;
        $feeCategories = $this->model->allFeeCategories();
        $sessions = $this->sessionModel->all('start_date', 'DESC');

        $pageTitle = 'Fee Ledger — ' . $student['name'];
        ob_start(); include MODULE_PATH . '/fees/views/ledger.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // POST /fees/setCategory
    public function setCategory(): void {
        Auth::requirePermission('fees.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('fees/collect'); }

        $studentId  = (int)($_POST['student_id'] ?? 0);
        $sessionId  = (int)($_POST['session_id'] ?? 0);
        $categoryId = (int)($_POST['fee_category_id'] ?? 0);
        $custom     = $_POST['custom_amount'] ? (float)$_POST['custom_amount'] : null;

        $this->model->setStudentFeeCategory($studentId, $sessionId, $categoryId, $custom);
        $this->flash('success', 'Fee category updated.');
        $this->redirect("fees/ledger/{$studentId}?session_id={$sessionId}");
    }

    // ─── OUTSTANDING DUES ────────────────────────────────────
    public function outstanding(): void {
        Auth::requirePermission('fees.view');
        $activeSession = $this->sessionModel->getActive();
        $sessionId     = (int)($_GET['session_id'] ?? $activeSession['id'] ?? 0);
        $classId       = (int)($_GET['class_id'] ?? 0);
        $sessions      = $this->sessionModel->all('start_date', 'DESC');
        $classes       = $this->classModel->allActive();
        $list          = $sessionId ? $this->model->getOutstandingList($sessionId, $classId) : [];
        $currentSession= $sessionId ? $this->sessionModel->find($sessionId) : $activeSession;

        $pageTitle = 'Outstanding Dues';
        ob_start(); include MODULE_PATH . '/fees/views/outstanding.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }
}
