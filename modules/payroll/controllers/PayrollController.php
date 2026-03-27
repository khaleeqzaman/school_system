<?php
// modules/payroll/controllers/PayrollController.php

require_once MODULE_PATH . '/payroll/models/PayrollModel.php';
require_once MODULE_PATH . '/staff/models/StaffModel.php';
require_once MODULE_PATH . '/sessions/models/SessionModel.php';

class PayrollController extends Controller {
    private PayrollModel $model;
    private StaffModel   $staffModel;
    private SessionModel $sessionModel;

    public function __construct() {
        Auth::require();
        $this->model        = new PayrollModel();
        $this->staffModel   = new StaffModel();
        $this->sessionModel = new SessionModel();
    }

    // ─── INDEX: monthly payroll overview ─────────────────────
    public function index(): void {
        Auth::requirePermission('payroll.view');
        $month    = (int)($_GET['month'] ?? date('n'));
        $year     = (int)($_GET['year']  ?? date('Y'));
        $activeSession = $this->sessionModel->getActive();
        $sessions = $this->sessionModel->all('start_date', 'DESC');

        $payroll  = $this->model->getMonthlyPayroll($month, $year);
        $stats    = $this->model->getMonthStats($month, $year);

        $pageTitle = 'Payroll';
        ob_start(); include MODULE_PATH . '/payroll/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── GENERATE: batch create salary entries ────────────────
    public function generate(): void {
        Auth::requirePermission('payroll.manage');
        $activeSession = $this->sessionModel->getActive();
        $sessions      = $this->sessionModel->all('start_date', 'DESC');

        $pageTitle = 'Generate Payroll';
        ob_start(); include MODULE_PATH . '/payroll/views/generate.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function runGenerate(): void {
        Auth::requirePermission('payroll.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('payroll/generate'); }

        $sessionId = (int)($_POST['session_id'] ?? 0);
        $month     = (int)($_POST['month'] ?? 0);
        $year      = (int)($_POST['year']  ?? date('Y'));

        if (!$sessionId || !$month) {
            $this->flash('error', 'Session and month are required.');
            $this->redirect('payroll/generate');
        }

        $result = $this->model->batchGenerate($sessionId, $month, $year);
        Auth::logActivity('create', 'payroll', "Generated payroll: {$month}/{$year}");
        $this->flash('success',
            "Payroll generated. {$result['generated']} new entries, {$result['skipped']} already existed. Total staff: {$result['total']}."
        );
        $this->redirect("payroll/index?month={$month}&year={$year}");
    }

    // ─── PAY: mark salary as paid ────────────────────────────
    public function pay(string $id): void {
        Auth::requirePermission('payroll.manage');
        $entry = $this->model->getLedgerById((int)$id);
        if (!$entry) { $this->flash('error', 'Payroll entry not found.'); $this->redirect('payroll/index'); }

        $errors = [];
        if ($this->isPost()) {
            if (!self::validateCsrf()) { $errors[] = 'Invalid request.'; }
            else {
                $amount      = (float)($_POST['paid_amount'] ?? 0);
                $paymentDate = $this->input('payment_date') ?: date('Y-m-d');
                $notes       = $this->input('notes');

                if ($amount <= 0) $errors[] = 'Amount must be greater than zero.';

                if (empty($errors)) {
                    $this->model->markPaid((int)$id, $amount, $paymentDate, Auth::user()['id'], $notes);
                    Auth::logActivity('edit', 'payroll', "Paid salary #{$id} — {$entry['staff_name']} — {$amount}");
                    $this->flash('success', "Salary payment recorded for {$entry['staff_name']}.");
                    $this->redirect("payroll/slip/{$id}");
                }
            }
        }

        $pageTitle = 'Pay Salary — ' . $entry['staff_name'];
        ob_start(); include MODULE_PATH . '/payroll/views/pay.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── SLIP: printable salary slip ─────────────────────────
    public function slip(string $id): void {
        Auth::requirePermission('payroll.view');
        $entry = $this->model->getLedgerById((int)$id);
        if (!$entry) { $this->flash('error', 'Entry not found.'); $this->redirect('payroll/index'); }

        $components = $this->model->getEntryComponents($entry['staff_id']);
        $pageTitle  = 'Salary Slip — ' . $entry['staff_name'];
        ob_start(); include MODULE_PATH . '/payroll/views/slip.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── STAFF LEDGER: full salary history for one staff ─────
    public function staffLedger(string $staffId): void {
        Auth::requirePermission('payroll.view');
        $staff  = $this->staffModel->find((int)$staffId);
        if (!$staff) { $this->flash('error', 'Staff not found.'); $this->redirect('payroll/index'); }

        $year   = (int)($_GET['year'] ?? date('Y'));
        $ledger = $this->model->getStaffLedger((int)$staffId, $year);
        $calc   = $this->model->calcSalary((int)$staffId);

        $pageTitle = 'Salary Ledger — ' . $staff['name'];
        ob_start(); include MODULE_PATH . '/payroll/views/staff_ledger.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── COMPONENTS: manage allowances/deductions per staff ──
    public function components(string $staffId): void {
        Auth::requirePermission('payroll.manage');
        $staff = $this->staffModel->find((int)$staffId);
        if (!$staff) { $this->flash('error', 'Staff not found.'); $this->redirect('staff/index'); }

        $components = $this->model->getAllComponents((int)$staffId);
        $calc       = $this->model->calcSalary((int)$staffId);

        $pageTitle = 'Salary Components — ' . $staff['name'];
        ob_start(); include MODULE_PATH . '/payroll/views/components.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function addComponent(string $staffId): void {
        Auth::requirePermission('payroll.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect("payroll/components/{$staffId}"); }

        $this->model->addComponent(
            (int)$staffId,
            $this->input('component_type'),
            $this->input('name'),
            (float)($_POST['amount'] ?? 0),
            isset($_POST['is_recurring']) ? 1 : 0
        );
        $this->flash('success', 'Component added.');
        $this->redirect("payroll/components/{$staffId}");
    }

    public function deleteComponent(string $id): void {
        Auth::requirePermission('payroll.manage');
        if (!self::validateCsrf()) { $this->flash('error', 'Invalid request.'); $this->redirect('payroll/index'); }

        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT staff_id FROM salary_components WHERE id=?");
        $stmt->execute([(int)$id]);
        $row = $stmt->fetch();
        $this->model->deleteComponent((int)$id);
        $this->flash('success', 'Component removed.');
        $this->redirect("payroll/components/" . ($row['staff_id'] ?? ''));
    }
}
