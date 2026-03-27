<?php
// modules/fees/models/FeeModel.php

class FeeModel extends Model {
    protected string $table = 'fee_ledger';

    // ─── FEE TYPES ───────────────────────────────────────────
    public function allFeeTypes(): array {
        return $this->db->query("SELECT * FROM fee_types WHERE deleted_at IS NULL ORDER BY name")->fetchAll();
    }

    public function activeFeeTypes(): array {
        return $this->db->query("SELECT * FROM fee_types WHERE status='active' AND deleted_at IS NULL ORDER BY name")->fetchAll();
    }

    public function monthlyFeeTypes(): array {
        return $this->db->query("SELECT * FROM fee_types WHERE is_monthly=1 AND status='active' AND deleted_at IS NULL")->fetchAll();
    }

    public function oneTimeFeeTypes(): array {
        return $this->db->query("SELECT * FROM fee_types WHERE is_monthly=0 AND status='active' AND deleted_at IS NULL")->fetchAll();
    }

    // ─── FEE CATEGORIES ──────────────────────────────────────
    public function allFeeCategories(): array {
        return $this->db->query("SELECT * FROM fee_categories WHERE status='active' ORDER BY name")->fetchAll();
    }

    // ─── FEE STRUCTURE ───────────────────────────────────────
    public function getStructure(int $sessionId, int $classId = 0): array {
        $sql = "SELECT fs.*, ft.name AS fee_type_name, ft.is_monthly,
                    c.name AS class_name, ses.name AS session_name
                FROM fee_structure fs
                JOIN fee_types ft ON ft.id = fs.fee_type_id
                JOIN classes c ON c.id = fs.class_id
                JOIN sessions ses ON ses.id = fs.session_id
                WHERE fs.session_id = ?";
        $params = [$sessionId];
        if ($classId) { $sql .= " AND fs.class_id = ?"; $params[] = $classId; }
        $sql .= " ORDER BY c.order_sequence, ft.name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getStructureAmount(int $sessionId, int $classId, int $feeTypeId): float {
        $stmt = $this->db->prepare(
            "SELECT amount FROM fee_structure WHERE session_id=? AND class_id=? AND fee_type_id=?"
        );
        $stmt->execute([$sessionId, $classId, $feeTypeId]);
        return (float)($stmt->fetchColumn() ?: 0);
    }

    public function upsertStructure(int $sessionId, int $classId, int $feeTypeId, float $amount): void {
        $this->db->prepare(
            "INSERT INTO fee_structure (session_id, class_id, fee_type_id, amount)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE amount = VALUES(amount)"
        )->execute([$sessionId, $classId, $feeTypeId, $amount]);
    }

    // Copy structure from one session to another
    public function copyStructure(int $fromSessionId, int $toSessionId): int {
        $rows = $this->getStructure($fromSessionId);
        $count = 0;
        foreach ($rows as $r) {
            $this->upsertStructure($toSessionId, $r['class_id'], $r['fee_type_id'], $r['amount']);
            $count++;
        }
        return $count;
    }

    // ─── STUDENT FEE CATEGORY ────────────────────────────────
    public function getStudentFeeCategory(int $studentId, int $sessionId): array|false {
        $stmt = $this->db->prepare(
            "SELECT sfc.*, fc.name AS category_name, fc.discount_type, fc.discount_value
             FROM student_fee_category sfc
             JOIN fee_categories fc ON fc.id = sfc.fee_category_id
             WHERE sfc.student_id=? AND sfc.session_id=?"
        );
        $stmt->execute([$studentId, $sessionId]);
        return $stmt->fetch();
    }

    public function setStudentFeeCategory(int $studentId, int $sessionId, int $categoryId, ?float $customAmount = null): void {
        $this->db->prepare(
            "INSERT INTO student_fee_category (student_id, session_id, fee_category_id, custom_amount)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE fee_category_id=VALUES(fee_category_id), custom_amount=VALUES(custom_amount)"
        )->execute([$studentId, $sessionId, $categoryId, $customAmount]);
    }

    // ─── FEE LEDGER ──────────────────────────────────────────
    // Get full ledger for a student in a session
    public function getStudentLedger(int $studentId, int $sessionId): array {
        $stmt = $this->db->prepare(
            "SELECT fl.*, ft.name AS fee_type_name, ft.is_monthly
             FROM fee_ledger fl
             JOIN fee_types ft ON ft.id = fl.fee_type_id
             WHERE fl.student_id=? AND fl.session_id=?
             ORDER BY fl.year, fl.month, ft.name"
        );
        $stmt->execute([$studentId, $sessionId]);
        return $stmt->fetchAll();
    }

    // Get unpaid ledger entries for a student (for collection form)
    public function getUnpaidEntries(int $studentId, int $sessionId): array {
        $stmt = $this->db->prepare(
            "SELECT fl.*, ft.name AS fee_type_name, ft.is_monthly,
                    (fl.net_amount - fl.paid_amount) AS balance
             FROM fee_ledger fl
             JOIN fee_types ft ON ft.id = fl.fee_type_id
             WHERE fl.student_id=? AND fl.session_id=?
             AND fl.status IN ('unpaid','partial')
             ORDER BY fl.year, fl.month, ft.name"
        );
        $stmt->execute([$studentId, $sessionId]);
        return $stmt->fetchAll();
    }

    // Calculate net amount after discount
    public function calcNetAmount(float $gross, array $category): float {
        if ($category['discount_type'] === 'percentage') {
            return round($gross * (1 - $category['discount_value'] / 100), 2);
        } elseif ($category['discount_type'] === 'fixed') {
            return max(0, $gross - $category['discount_value']);
        }
        return $gross;
    }

    // Generate monthly fee entries for ONE student for a month/year
    public function generateMonthlyForStudent(
        int $studentId, int $sessionId, int $classId,
        int $month, int $year, array $category
    ): int {
        $feeTypes = $this->monthlyFeeTypes();
        $count = 0;
        foreach ($feeTypes as $ft) {
            $gross = $this->getStructureAmount($sessionId, $classId, $ft['id']);
            if ($gross <= 0) continue;

            // Use custom_amount from category if set
            if ($category['discount_type'] === 'none' && !empty($category['custom_amount'])) {
                $net = (float)$category['custom_amount'];
            } else {
                $net = $this->calcNetAmount($gross, $category);
            }

            $discount = round($gross - $net, 2);
            $dueDate  = date('Y-m-d', mktime(0, 0, 0, $month + 1, 10, $year)); // 10th next month

            try {
                $this->db->prepare(
                    "INSERT IGNORE INTO fee_ledger
                     (student_id, session_id, fee_type_id, month, year,
                      amount_due, discount_amount, net_amount, paid_amount, status, due_date)
                     VALUES (?,?,?,?,?,?,?,?,0,'unpaid',?)"
                )->execute([$studentId, $sessionId, $ft['id'], $month, $year,
                            $gross, $discount, $net, $dueDate]);
                $count++;
            } catch (Exception $e) { /* already exists, skip */ }
        }
        return $count;
    }

    // Generate one-time fees for a student (admission, exam, etc.)
    public function generateOneTimeForStudent(
        int $studentId, int $sessionId, int $classId,
        int $feeTypeId, array $category
    ): bool {
        $gross = $this->getStructureAmount($sessionId, $classId, $feeTypeId);
        if ($gross <= 0) return false;

        $net      = $this->calcNetAmount($gross, $category);
        $discount = round($gross - $net, 2);
        $year     = (int)date('Y');

        try {
            $this->db->prepare(
                "INSERT IGNORE INTO fee_ledger
                 (student_id, session_id, fee_type_id, month, year,
                  amount_due, discount_amount, net_amount, paid_amount, status)
                 VALUES (?,?,?,NULL,?,?,?,?,0,'unpaid')"
            )->execute([$studentId, $sessionId, $feeTypeId, $year, $gross, $discount, $net]);
            return true;
        } catch (Exception $e) { return false; }
    }

    // Batch: generate monthly fees for ALL active students in a session/class
    public function batchGenerateMonthly(int $sessionId, int $month, int $year, int $classId = 0): array {
        $sql = "SELECT s.id AS student_id, sch.class_id
                FROM students s
                JOIN student_class_history sch ON sch.student_id=s.id AND sch.session_id=? AND sch.status='active'
                WHERE s.deleted_at IS NULL AND s.status='active'";
        $params = [$sessionId];
        if ($classId) { $sql .= " AND sch.class_id=?"; $params[] = $classId; }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $students = $stmt->fetchAll();

        $generated = 0; $skipped = 0;
        foreach ($students as $st) {
            $cat = $this->getStudentFeeCategory($st['student_id'], $sessionId)
                   ?: ['discount_type' => 'none', 'discount_value' => 0, 'custom_amount' => null];
            $n = $this->generateMonthlyForStudent(
                $st['student_id'], $sessionId, $st['class_id'], $month, $year, $cat
            );
            if ($n > 0) $generated++; else $skipped++;
        }
        return ['generated' => $generated, 'skipped' => $skipped, 'total' => count($students)];
    }

    // ─── RECEIPTS ────────────────────────────────────────────
    public function getReceipt(int $id): array|false {
        $stmt = $this->db->prepare(
            "SELECT r.*, s.name AS student_name, s.gr_no,
                    ses.name AS session_name, u.name AS received_by_name
             FROM receipts r
             JOIN students s ON s.id=r.student_id
             JOIN sessions ses ON ses.id=r.session_id
             LEFT JOIN users u ON u.id=r.received_by
             WHERE r.id=?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getReceiptItems(int $receiptId): array {
        $stmt = $this->db->prepare(
            "SELECT ri.*, fl.month, fl.year, fl.fee_type_id,
                    ft.name AS fee_type_name, ft.is_monthly
             FROM receipt_items ri
             JOIN fee_ledger fl ON fl.id=ri.fee_ledger_id
             JOIN fee_types ft ON ft.id=fl.fee_type_id
             WHERE ri.receipt_id=?"
        );
        $stmt->execute([$receiptId]);
        return $stmt->fetchAll();
    }

    public function getRecentReceipts(int $limit = 20, int $sessionId = 0): array {
        $sql = "SELECT r.*, s.name AS student_name, s.gr_no,
                    c.name AS class_name
                FROM receipts r
                JOIN students s ON s.id=r.student_id
                JOIN student_class_history sch ON sch.student_id=r.student_id AND sch.session_id=r.session_id
                JOIN classes c ON c.id=sch.class_id
                WHERE r.is_cancelled=0";
        $params = [];
        if ($sessionId) { $sql .= " AND r.session_id=?"; $params[] = $sessionId; }
        $sql .= " ORDER BY r.created_at DESC LIMIT ?";
        $params[] = $limit;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Summary stats for dashboard
    public function getSessionStats(int $sessionId): array {
        $stmt = $this->db->prepare(
            "SELECT
                COALESCE(SUM(net_amount),0) AS total_billed,
                COALESCE(SUM(paid_amount),0) AS total_collected,
                COALESCE(SUM(net_amount - paid_amount),0) AS total_pending,
                COUNT(DISTINCT student_id) AS students_with_dues
             FROM fee_ledger WHERE session_id=?"
        );
        $stmt->execute([$sessionId]);
        return $stmt->fetch();
    }

    // Outstanding dues per student (for reports)
    public function getOutstandingList(int $sessionId, int $classId = 0): array {
        $sql = "SELECT s.id, s.gr_no, s.name, s.father_name,
                    c.name AS class_name, sec.name AS section_name,
                    COALESCE(SUM(fl.net_amount - fl.paid_amount),0) AS balance
                FROM fee_ledger fl
                JOIN students s ON s.id=fl.student_id
                JOIN student_class_history sch ON sch.student_id=s.id AND sch.session_id=fl.session_id
                JOIN classes c ON c.id=sch.class_id
                LEFT JOIN sections sec ON sec.id=sch.section_id
                WHERE fl.session_id=? AND fl.status IN ('unpaid','partial')";
        $params = [$sessionId];
        if ($classId) { $sql .= " AND sch.class_id=?"; $params[] = $classId; }
        $sql .= " GROUP BY s.id HAVING balance > 0 ORDER BY balance DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
