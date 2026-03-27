<?php
// modules/dashboard/controllers/DashboardController.php

class DashboardController extends Controller {

    public function index(): void {
        Auth::require();
        $db    = Database::getInstance();
        $today = date('Y-m-d');
        $month = (int)date('n');
        $year  = (int)date('Y');

        $stats          = [];
        $recentStudents = [];
        $recentReceipts = [];
        $classBreakdown = [];
        $todayAtt       = [];
        $staffAttToday  = [];
        $recentActivity = [];
        $activeSession  = null;

        try {
            // ── Active session ──────────────────────────────
            $stmt = $db->query("SELECT * FROM sessions WHERE is_current = 1 LIMIT 1");
            $activeSession = $stmt->fetch();
            $sessionId = $activeSession['id'] ?? null;

            // ── Student counts ──────────────────────────────
            if ($sessionId) {
                $stmt = $db->prepare(
                    "SELECT COUNT(*) FROM student_class_history
                     WHERE session_id = ? AND status = 'active'"
                );
                $stmt->execute([$sessionId]);
                $stats['total_students'] = (int)$stmt->fetchColumn();

                $stmt = $db->prepare(
                    "SELECT COUNT(*) FROM pre_students
                     WHERE session_id = ? AND status = 'active' AND deleted_at IS NULL"
                );
                $stmt->execute([$sessionId]);
                $stats['pre_students'] = (int)$stmt->fetchColumn();

                // Class-wise breakdown
                $stmt = $db->prepare(
                    "SELECT c.name AS class_name, c.order_sequence,
                            COUNT(sch.id) AS total
                     FROM student_class_history sch
                     JOIN classes c ON c.id = sch.class_id
                     WHERE sch.session_id = ? AND sch.status = 'active'
                       AND c.deleted_at IS NULL
                     GROUP BY sch.class_id
                     ORDER BY c.order_sequence"
                );
                $stmt->execute([$sessionId]);
                $classBreakdown = $stmt->fetchAll();
            } else {
                $stats['total_students'] = 0;
                $stats['pre_students']   = 0;
            }

            // ── Staff count ─────────────────────────────────
            $stmt = $db->query(
                "SELECT COUNT(*) FROM staff WHERE status = 'active' AND deleted_at IS NULL"
            );
            $stats['total_staff'] = (int)$stmt->fetchColumn();

            // ── Fee stats ────────────────────────────────────
            if ($sessionId) {
                // Collected this month (from receipts.total_amount)
                $stmt = $db->prepare(
                    "SELECT COALESCE(SUM(total_amount), 0)
                     FROM receipts
                     WHERE session_id = ? AND is_cancelled = 0
                       AND MONTH(payment_date) = ? AND YEAR(payment_date) = ?"
                );
                $stmt->execute([$sessionId, $month, $year]);
                $stats['fee_collected_month'] = (float)$stmt->fetchColumn();

                // Total billed this session (from fee_ledger)
                $stmt = $db->prepare(
                    "SELECT COALESCE(SUM(net_amount), 0) FROM fee_ledger WHERE session_id = ?"
                );
                $stmt->execute([$sessionId]);
                $stats['fee_billed_total'] = (float)$stmt->fetchColumn();

                // Total paid this session
                $stmt = $db->prepare(
                    "SELECT COALESCE(SUM(paid_amount), 0) FROM fee_ledger WHERE session_id = ?"
                );
                $stmt->execute([$sessionId]);
                $stats['fee_collected_total'] = (float)$stmt->fetchColumn();

                $stats['fee_pending'] = max(0, $stats['fee_billed_total'] - $stats['fee_collected_total']);
                $stats['fee_pct']     = $stats['fee_billed_total'] > 0
                    ? round($stats['fee_collected_total'] / $stats['fee_billed_total'] * 100)
                    : 0;
            } else {
                $stats['fee_collected_month']  = 0;
                $stats['fee_billed_total']      = 0;
                $stats['fee_collected_total']   = 0;
                $stats['fee_pending']           = 0;
                $stats['fee_pct']               = 0;
            }

            // ── Today's attendance ──────────────────────────
            if ($sessionId) {
                $stmt = $db->prepare(
                    "SELECT
                        COUNT(*)                    AS marked,
                        SUM(status = 'present')     AS present,
                        SUM(status = 'absent')      AS absent,
                        SUM(status = 'late')        AS late,
                        SUM(status = 'leave')       AS on_leave
                     FROM student_attendance
                     WHERE date = ? AND session_id = ?"
                );
                $stmt->execute([$today, $sessionId]);
                $todayAtt = $stmt->fetch();
            }

            // Staff attendance today
            $stmt = $db->prepare(
                "SELECT COUNT(*) AS marked,
                        SUM(status = 'present') AS present,
                        SUM(status = 'absent')  AS absent
                 FROM staff_attendance WHERE date = ?"
            );
            $stmt->execute([$today]);
            $staffAttToday = $stmt->fetch();

            // ── Recent admissions (last 6) ───────────────────
            $stmt = $db->query(
                "SELECT s.name, s.gr_no, s.admission_date, c.name AS class_name
                 FROM students s
                 JOIN student_class_history sch ON sch.student_id = s.id
                 JOIN classes c ON c.id = sch.class_id
                 WHERE s.deleted_at IS NULL
                 ORDER BY s.created_at DESC LIMIT 6"
            );
            $recentStudents = $stmt->fetchAll();

            // ── Recent receipts (last 5) ─────────────────────
            if ($sessionId) {
                $stmt = $db->prepare(
                    "SELECT r.receipt_no, r.total_amount, r.payment_date,
                            s.name AS student_name, s.gr_no
                     FROM receipts r
                     JOIN students s ON s.id = r.student_id
                     WHERE r.session_id = ? AND r.is_cancelled = 0
                     ORDER BY r.id DESC LIMIT 5"
                );
                $stmt->execute([$sessionId]);
                $recentReceipts = $stmt->fetchAll();
            }

            // ── Recent activity log (last 8) ─────────────────
            $stmt = $db->query(
                "SELECT al.action, al.module, al.description, al.created_at,
                        u.name AS user_name
                 FROM activity_logs al
                 LEFT JOIN users u ON u.id = al.user_id
                 ORDER BY al.id DESC LIMIT 8"
            );
            $recentActivity = $stmt->fetchAll();

        } catch (Exception $e) {
            $stats = [
                'total_students' => 0, 'pre_students' => 0, 'total_staff' => 0,
                'fee_collected_month' => 0, 'fee_billed_total' => 0,
                'fee_collected_total' => 0, 'fee_pending' => 0, 'fee_pct' => 0,
            ];
            $recentStudents = $recentReceipts = $classBreakdown = [];
            $todayAtt = $staffAttToday = $recentActivity = [];
        }

        $pageTitle = 'Dashboard';
        ob_start();
        include MODULE_PATH . '/dashboard/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }
}
