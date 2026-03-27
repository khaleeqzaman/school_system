<?php
// modules/payroll/models/PayrollModel.php

class PayrollModel extends Model {
    protected string $table = 'salary_ledger';

    // ─── SALARY COMPONENTS ───────────────────────────────────
    public function getComponents(int $staffId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM salary_components
             WHERE staff_id = ? AND status = 'active'
             ORDER BY component_type, name"
        );
        $stmt->execute([$staffId]);
        return $stmt->fetchAll();
    }

    public function getAllComponents(int $staffId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM salary_components WHERE staff_id = ? ORDER BY component_type, name"
        );
        $stmt->execute([$staffId]);
        return $stmt->fetchAll();
    }

    public function addComponent(int $staffId, string $type, string $name, float $amount, int $recurring = 1): int {
        $stmt = $this->db->prepare(
            "INSERT INTO salary_components (staff_id, component_type, name, amount, is_recurring)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$staffId, $type, $name, $amount, $recurring]);
        return (int)$this->db->lastInsertId();
    }

    public function updateComponent(int $id, string $name, float $amount, string $status): void {
        $this->db->prepare(
            "UPDATE salary_components SET name=?, amount=?, status=? WHERE id=?"
        )->execute([$name, $amount, $status, $id]);
    }

    public function deleteComponent(int $id): void {
        $this->db->prepare("DELETE FROM salary_components WHERE id=?")->execute([$id]);
    }

    // ─── SALARY CALCULATION ──────────────────────────────────
    public function calcSalary(int $staffId): array {
        $stmt = $this->db->prepare("SELECT basic_salary FROM staff WHERE id=?");
        $stmt->execute([$staffId]);
        $basic = (float)($stmt->fetchColumn() ?: 0);

        $components   = $this->getComponents($staffId);
        $allowances   = 0;
        $deductions   = 0;
        $componentRows = [];

        foreach ($components as $c) {
            if ($c['component_type'] === 'allowance') {
                $allowances += (float)$c['amount'];
            } else {
                $deductions += (float)$c['amount'];
            }
            $componentRows[] = $c;
        }

        $gross = $basic + $allowances;
        $net   = $gross - $deductions;

        return [
            'basic_salary'      => $basic,
            'total_allowances'  => $allowances,
            'total_deductions'  => $deductions,
            'gross_salary'      => $gross,
            'net_salary'        => max(0, $net),
            'components'        => $componentRows,
        ];
    }

    // ─── SALARY LEDGER ───────────────────────────────────────
    public function getLedgerEntry(int $staffId, int $month, int $year): array|false {
        $stmt = $this->db->prepare(
            "SELECT sl.*, s.name AS staff_name, s.employee_code, s.designation,
                    ses.name AS session_name, u.name AS paid_by_name
             FROM salary_ledger sl
             JOIN staff s ON s.id = sl.staff_id
             JOIN sessions ses ON ses.id = sl.session_id
             LEFT JOIN users u ON u.id = sl.paid_by
             WHERE sl.staff_id=? AND sl.month=? AND sl.year=?"
        );
        $stmt->execute([$staffId, $month, $year]);
        return $stmt->fetch();
    }

    public function getLedgerById(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT sl.*, s.name AS staff_name, s.employee_code, s.designation,
                    s.department, s.cnic, s.mobile,
                    ses.name AS session_name, u.name AS paid_by_name
             FROM salary_ledger sl
             JOIN staff s ON s.id = sl.staff_id
             JOIN sessions ses ON ses.id = sl.session_id
             LEFT JOIN users u ON u.id = sl.paid_by
             WHERE sl.id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getStaffLedger(int $staffId, int $year = 0): array {
        $sql = "SELECT sl.*, ses.name AS session_name
                FROM salary_ledger sl
                JOIN sessions ses ON ses.id = sl.session_id
                WHERE sl.staff_id=?";
        $params = [$staffId];
        if ($year) { $sql .= " AND sl.year=?"; $params[] = $year; }
        $sql .= " ORDER BY sl.year DESC, sl.month DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Get all staff payroll for a month/year
    public function getMonthlyPayroll(int $month, int $year, int $sessionId = 0): array {
        $sql = "SELECT sl.*, s.name AS staff_name, s.employee_code,
                    s.designation, s.department
                FROM salary_ledger sl
                JOIN staff s ON s.id = sl.staff_id
                WHERE sl.month=? AND sl.year=?";
        $params = [$month, $year];
        if ($sessionId) { $sql .= " AND sl.session_id=?"; $params[] = $sessionId; }
        $sql .= " ORDER BY s.name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Generate salary entry for one staff member
    public function generateEntry(int $staffId, int $sessionId, int $month, int $year): array {
        $calc = $this->calcSalary($staffId);

        // Check if already exists
        $existing = $this->getLedgerEntry($staffId, $month, $year);
        if ($existing) {
            return ['status' => 'skipped', 'id' => $existing['id']];
        }

        $stmt = $this->db->prepare(
            "INSERT INTO salary_ledger
             (staff_id, session_id, month, year, basic_salary, total_allowances,
              total_deductions, gross_salary, net_salary, paid_amount, status)
             VALUES (?,?,?,?,?,?,?,?,?,0,'unpaid')"
        );
        $stmt->execute([
            $staffId, $sessionId, $month, $year,
            $calc['basic_salary'], $calc['total_allowances'],
            $calc['total_deductions'], $calc['gross_salary'], $calc['net_salary'],
        ]);

        return ['status' => 'generated', 'id' => (int)$this->db->lastInsertId()];
    }

    // Batch generate for all active staff
    public function batchGenerate(int $sessionId, int $month, int $year): array {
        $stmt = $this->db->prepare(
            "SELECT id FROM staff WHERE deleted_at IS NULL AND status='active'"
        );
        $stmt->execute();
        $staffList = $stmt->fetchAll();

        $generated = 0; $skipped = 0;
        foreach ($staffList as $s) {
            $result = $this->generateEntry($s['id'], $sessionId, $month, $year);
            if ($result['status'] === 'generated') $generated++;
            else $skipped++;
        }
        return ['generated' => $generated, 'skipped' => $skipped, 'total' => count($staffList)];
    }

    // Mark salary as paid
    public function markPaid(int $id, float $amount, string $paymentDate, int $paidBy, string $notes = ''): void {
        $this->db->prepare(
            "UPDATE salary_ledger
             SET paid_amount = ?,
                 payment_date = ?,
                 paid_by = ?,
                 notes = ?,
                 status = CASE
                     WHEN ? >= net_salary THEN 'paid'
                     WHEN ? > 0 THEN 'partial'
                     ELSE 'unpaid' END,
                 updated_at = NOW()
             WHERE id = ?"
        )->execute([$amount, $paymentDate, $paidBy, $notes, $amount, $amount, $id]);
    }

    // Stats for a month
    public function getMonthStats(int $month, int $year): array {
        $stmt = $this->db->prepare(
            "SELECT
                COUNT(*) AS total_staff,
                COALESCE(SUM(net_salary),0) AS total_payable,
                COALESCE(SUM(paid_amount),0) AS total_paid,
                SUM(status='paid') AS paid_count,
                SUM(status='unpaid') AS unpaid_count
             FROM salary_ledger WHERE month=? AND year=?"
        );
        $stmt->execute([$month, $year]);
        return $stmt->fetch();
    }

    // Get components breakdown for a ledger entry (snapshot at time of generation)
    public function getEntryComponents(int $staffId): array {
        return $this->getComponents($staffId);
    }
}
