<?php
// modules/export/controllers/ExportController.php

class ExportController extends Controller {

    public function __construct() {
        Auth::require();
    }

    // ─── EXPORT INDEX ─────────────────────────────────────────
    public function index(): void {
        Auth::requirePermission('students.view');
        $db       = Database::getInstance();
        $sessions = $db->query("SELECT * FROM sessions ORDER BY start_date DESC")->fetchAll();
        $classes  = $db->query("SELECT * FROM classes WHERE deleted_at IS NULL ORDER BY order_sequence")->fetchAll();
        $pageTitle = 'Export Data';
        ob_start(); include MODULE_PATH . '/export/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // ─── STUDENT LIST EXPORT ──────────────────────────────────
    public function students(): void {
        Auth::requirePermission('students.view');
        $sessionId = (int)($_GET['session_id'] ?? 0);
        $classId   = (int)($_GET['class_id']   ?? 0);
        $type      = $_GET['student_type']      ?? 'gr';
        $format    = $_GET['format']            ?? 'pdf';

        $db      = Database::getInstance();
        $session = $this->fetchOne($db, "SELECT name FROM sessions WHERE id=?", [$sessionId]);
        $class   = $this->fetchOne($db, "SELECT name FROM classes WHERE id=?", [$classId]);

        if ($type === 'pre') {
            $sql    = "SELECT p.*, c.name AS class_name FROM pre_students p
                       LEFT JOIN classes c ON c.id = p.class_id
                       WHERE p.deleted_at IS NULL";
            $params = [];
            if ($sessionId) { $sql .= " AND p.session_id=?"; $params[] = $sessionId; }
            if ($classId)   { $sql .= " AND p.class_id=?";   $params[] = $classId; }
            $sql .= " ORDER BY c.order_sequence, p.roll_no, p.name";
            $stmt = $db->prepare($sql); $stmt->execute($params);
            $students = $stmt->fetchAll();

            $columns = ['Roll#','Name','Father Name','Mother Name','Class','DOB','Gender','B-Form','Status'];
            $rows    = [];
            foreach ($students as $s) {
                $rows[] = [
                    $s['roll_no'] ?? '',
                    $s['name'],
                    $s['father_name'],
                    $s['mother_name'] ?? '',
                    $s['class_name'],
                    $s['date_of_birth'] ? date('d/m/Y', strtotime($s['date_of_birth'])) : '',
                    ucfirst($s['gender'] ?? ''),
                    $s['b_form_no'] ?? '',
                    ucfirst($s['status']),
                ];
            }
            $title = 'Pre-School Students List';
        } else {
            $sql    = "SELECT s.*, c.name AS class_name, sch.roll_no, sec.name AS section_name
                       FROM students s
                       JOIN student_class_history sch ON sch.student_id = s.id
                       LEFT JOIN classes c ON c.id = sch.class_id
                       LEFT JOIN sections sec ON sec.id = sch.section_id
                       WHERE s.deleted_at IS NULL AND sch.status='active'";
            $params = [];
            if ($sessionId) { $sql .= " AND sch.session_id=?"; $params[] = $sessionId; }
            if ($classId)   { $sql .= " AND sch.class_id=?";   $params[] = $classId; }
            $sql .= " ORDER BY c.order_sequence, sch.roll_no, s.name";
            $stmt = $db->prepare($sql); $stmt->execute($params);
            $students = $stmt->fetchAll();

            $columns = ['Roll#','GR No','Name','Father Name','Mother Name','Class','Section','DOB','Gender','B-Form','Status'];
            $rows    = [];
            foreach ($students as $s) {
                $rows[] = [
                    $s['roll_no'] ?? '',
                    $s['gr_no'],
                    $s['name'],
                    $s['father_name'],
                    $s['mother_name'] ?? '',
                    $s['class_name'],
                    $s['section_name'] ?? '',
                    $s['date_of_birth'] ? date('d/m/Y', strtotime($s['date_of_birth'])) : '',
                    ucfirst($s['gender'] ?? ''),
                    $s['b_form_no'] ?? '',
                    ucfirst($s['status']),
                ];
            }
            $title = 'Students List';
        }

        $subtitle = implode(' | ', array_filter([
            $session['name'] ?? null,
            $class['name']   ?? null,
        ]));

        if ($format === 'excel') {
            $this->exportExcel($title, $subtitle, $columns, $rows, 'students');
        } else {
            $this->exportPdf($title, $subtitle, $columns, $rows);
        }
    }

    // ─── GR REGISTER EXPORT ─── Full official GR fields ──────
    public function grRegister(): void {
        Auth::requirePermission('students.view');
        $sessionId = (int)($_GET['session_id'] ?? 0);
        $classId   = (int)($_GET['class_id']   ?? 0);
        $format    = $_GET['format']            ?? 'pdf';

        $db  = Database::getInstance();
        $sql = "SELECT s.gr_no, s.name, s.father_name, s.mother_name,
                       s.place_of_birth, s.date_of_birth, s.caste, s.religion,
                       s.previous_school, s.previous_gr_no, s.reason_of_leaving,
                       s.b_form_no, s.father_cnic, s.admission_date, s.status,
                       c.name AS class_name, sec.name AS section_name, sch.roll_no,
                       gr.tc_issued, gr.tc_date
                FROM general_register gr
                JOIN students s ON s.id = gr.student_id
                LEFT JOIN student_class_history sch ON sch.student_id=s.id AND sch.session_id=gr.session_id
                LEFT JOIN classes c  ON c.id  = sch.class_id
                LEFT JOIN sections sec ON sec.id = sch.section_id
                WHERE s.deleted_at IS NULL";
        $params = [];
        if ($sessionId) { $sql .= " AND gr.session_id=?"; $params[] = $sessionId; }
        if ($classId)   { $sql .= " AND sch.class_id=?";  $params[] = $classId; }
        $sql .= " ORDER BY CAST(s.gr_no AS UNSIGNED), s.gr_no";
        $stmt = $db->prepare($sql); $stmt->execute($params);
        $entries = $stmt->fetchAll();

        $session = $this->fetchOne($db, "SELECT name FROM sessions WHERE id=?", [$sessionId]);
        $class   = $this->fetchOne($db, "SELECT name FROM classes WHERE id=?",  [$classId]);
        $subtitle = implode(' | ', array_filter([$session['name'] ?? null, $class['name'] ?? null]));

        $columns = ['GR No','Roll#','Name','Father Name','Mother Name','Place of Birth',
                    'Date of Birth','Caste','Religion','From School','In Class','Section',
                    'Adm. Date','Prev. GR No','Reason of Leaving','B-Form No','Father CNIC',
                    'Status','TC'];
        $rows = [];
        foreach ($entries as $e) {
            $rows[] = [
                $e['gr_no'],
                $e['roll_no'] ?? '',
                $e['name'],
                $e['father_name'],
                $e['mother_name'] ?? '',
                $e['place_of_birth'] ?? '',
                $e['date_of_birth'] ? date('d/m/Y', strtotime($e['date_of_birth'])) : '',
                $e['caste'] ?? '',
                $e['religion'] ?? '',
                $e['previous_school'] ?? '',
                $e['class_name'] ?? '',
                $e['section_name'] ?? '',
                $e['admission_date'] ? date('d/m/Y', strtotime($e['admission_date'])) : '',
                $e['previous_gr_no'] ?? '',
                $e['reason_of_leaving'] ?? '',
                $e['b_form_no'] ?? '',
                $e['father_cnic'] ?? '',
                ucfirst($e['status']),
                $e['tc_issued'] ? 'Yes' . ($e['tc_date'] ? ' '.date('d/m/Y',strtotime($e['tc_date'])) : '') : 'No',
            ];
        }

        if ($format === 'excel') {
            $this->exportExcel('General Register', $subtitle, $columns, $rows, 'gr_register', true);
        } else {
            $this->exportPdf('General Register', $subtitle, $columns, $rows, 'landscape');
        }
    }

    // ─── STAFF LIST EXPORT ────────────────────────────────────
    public function staff(): void {
        Auth::requirePermission('staff.view');
        $format = $_GET['format'] ?? 'pdf';
        $db     = Database::getInstance();
        $staff  = $db->query(
            "SELECT name, designation, qualification, mobile, email, joining_date, status
             FROM staff WHERE deleted_at IS NULL ORDER BY name"
        )->fetchAll();

        $columns = ['#','Name','Designation','Qualification','Mobile','Email','Join Date','Status'];
        $rows    = [];
        foreach ($staff as $i => $s) {
            $rows[] = [
                $i + 1,
                $s['name'],
                $s['designation']  ?? '',
                $s['qualification']?? '',
                $s['mobile']       ?? '',
                $s['email']        ?? '',
                $s['joining_date'] ? date('d/m/Y', strtotime($s['joining_date'])) : '',
                ucfirst($s['status']),
            ];
        }

        if ($format === 'excel') {
            $this->exportExcel('Staff List', '', $columns, $rows, 'staff');
        } else {
            $this->exportPdf('Staff List', '', $columns, $rows);
        }
    }

    // ─── FEE COLLECTION EXPORT ────────────────────────────────
    public function fees(): void {
        Auth::requirePermission('fees.view');
        $sessionId = (int)($_GET['session_id'] ?? 0);
        $month     = (int)($_GET['month']      ?? 0);
        $format    = $_GET['format']           ?? 'pdf';

        $db  = Database::getInstance();
        $sql = "SELECT r.receipt_no, s.gr_no, s.name AS student_name,
                       c.name AS class_name, r.total_amount, r.payment_date,
                       r.payment_method, u.name AS received_by_name
                FROM receipts r
                JOIN students s ON s.id = r.student_id
                LEFT JOIN student_class_history sch ON sch.student_id=s.id AND sch.session_id=r.session_id AND sch.status='active'
                LEFT JOIN classes c ON c.id = sch.class_id
                LEFT JOIN users u ON u.id = r.received_by
                WHERE r.is_cancelled = 0";
        $params = [];
        if ($sessionId) { $sql .= " AND r.session_id=?";         $params[] = $sessionId; }
        if ($month)     { $sql .= " AND MONTH(r.payment_date)=?"; $params[] = $month; }
        $sql .= " ORDER BY r.payment_date DESC";
        $stmt = $db->prepare($sql); $stmt->execute($params);
        $receipts = $stmt->fetchAll();

        $columns = ['Receipt#','GR No','Student','Class','Amount','Date','Method','Received By'];
        $rows    = [];
        $total   = 0;
        foreach ($receipts as $r) {
            $total += $r['total_amount'];
            $rows[] = [
                $r['receipt_no'],
                $r['gr_no'],
                $r['student_name'],
                $r['class_name'] ?? '',
                number_format($r['total_amount'], 2),
                $r['payment_date'] ? date('d/m/Y', strtotime($r['payment_date'])) : '',
                ucfirst($r['payment_method'] ?? ''),
                $r['received_by_name'] ?? '',
            ];
        }
        $rows[] = ['','','TOTAL','', number_format($total, 2),'','',''];

        $session = $this->fetchOne($db, "SELECT name FROM sessions WHERE id=?", [$sessionId]);
        $subtitle = implode(' | ', array_filter([
            $session['name'] ?? null,
            $month ? date('F', mktime(0,0,0,$month,1)) : null,
        ]));

        if ($format === 'excel') {
            $this->exportExcel('Fee Collection Report', $subtitle, $columns, $rows, 'fees');
        } else {
            $this->exportPdf('Fee Collection Report', $subtitle, $columns, $rows);
        }
    }

    // ═══════════════════════════════════════════════════════════
    // PRIVATE HELPERS
    // ═══════════════════════════════════════════════════════════

    private function fetchOne(PDO $db, string $sql, array $params): array|false {
        if (empty(array_filter($params))) return false;
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() ?: false;
    }

    // ── PDF export (HTML → browser print) ─────────────────────
    private function exportPdf(string $title, string $subtitle, array $columns, array $rows, string $orientation = 'portrait'): void {
        $school     = setting('school_name')    ?? 'School Management System';
        $address    = setting('school_address') ?? '';
        $logoFile   = setting('school_logo')    ?? '';
        $logoPath   = UPLOAD_PATH . '/logos/' . $logoFile;
        $logoExists = $logoFile && file_exists($logoPath);
        $logoSrc    = $logoExists ? BASE_URL . '/storage/uploads/logos/' . htmlspecialchars($logoFile) : '';
        $isLandscape = $orientation === 'landscape';

        header('Content-Type: text/html; charset=utf-8');
        ?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($title) ?></title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;font-size:10px;color:#1a1a1a}
.page{padding:14px 20px}
.header{display:flex;align-items:center;gap:14px;padding-bottom:10px;border-bottom:2.5px solid #1e40af;margin-bottom:10px}
.logo img{width:58px;height:58px;object-fit:contain}
.logo-ph{width:58px;height:58px;background:#dbeafe;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#1e40af;font-weight:900}
.school-info{flex:1}
.school-name{font-size:16px;font-weight:900;color:#1e40af;line-height:1.2}
.school-addr{font-size:9px;color:#555;margin-top:2px}
.report-meta{text-align:right}
.report-title{font-size:13px;font-weight:700;color:#1e293b}
.report-sub{font-size:9px;color:#555;margin-top:2px}
.report-date{font-size:9px;color:#888;margin-top:3px}
table{width:100%;border-collapse:collapse;margin-top:8px}
th{background:#1e40af;color:white;padding:4px 6px;text-align:left;font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.02em;white-space:nowrap}
td{padding:3px 6px;border-bottom:1px solid #e2e8f0;font-size:9px}
tr:nth-child(even) td{background:#f8fafc}
.total-row td{background:#dbeafe!important;font-weight:700;border-top:2px solid #1e40af}
.footer{margin-top:14px;padding-top:6px;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;font-size:8px;color:#888}
.summary{margin-top:6px;font-size:9px;color:#444}
@media print{
  @page{<?= $isLandscape ? 'size:A4 landscape' : 'size:A4' ?>;margin:8mm}
  .no-print{display:none!important}
  body{print-color-adjust:exact;-webkit-print-color-adjust:exact}
}
</style>
</head>
<body>
<div class="no-print" style="background:#1e40af;padding:7px 14px;text-align:right">
    <button onclick="window.print()" style="background:white;color:#1e40af;border:none;padding:5px 16px;border-radius:4px;font-weight:700;cursor:pointer;font-size:13px">🖨 Print / Save PDF</button>
    <button onclick="window.close()" style="background:transparent;color:white;border:1px solid rgba(255,255,255,.4);padding:5px 12px;border-radius:4px;font-size:13px;cursor:pointer;margin-left:8px">✕ Close</button>
</div>
<div class="page">
    <div class="header">
        <div class="logo">
            <?php if ($logoSrc): ?><img src="<?= $logoSrc ?>" alt="Logo">
            <?php else: ?><div class="logo-ph"><?= strtoupper(substr($school,0,1)) ?></div><?php endif; ?>
        </div>
        <div class="school-info">
            <div class="school-name"><?= htmlspecialchars($school) ?></div>
            <?php if ($address): ?><div class="school-addr"><?= htmlspecialchars($address) ?></div><?php endif; ?>
        </div>
        <div class="report-meta">
            <div class="report-title"><?= htmlspecialchars($title) ?></div>
            <?php if ($subtitle): ?><div class="report-sub"><?= htmlspecialchars($subtitle) ?></div><?php endif; ?>
            <div class="report-date">Generated: <?= date('d/m/Y H:i') ?></div>
        </div>
    </div>
    <table>
        <thead><tr><?php foreach ($columns as $col): ?><th><?= htmlspecialchars($col) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $row):
            $isTotal = (($row[2] ?? '') === 'TOTAL' || ($row[0] ?? '') === 'TOTAL');
        ?>
        <tr class="<?= $isTotal ? 'total-row' : '' ?>">
            <?php foreach ($row as $cell): ?><td><?= htmlspecialchars((string)$cell) ?></td><?php endforeach; ?>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div class="summary">Total Records: <?= count($rows) - (in_array('TOTAL', array_column($rows, 2)) ? 1 : 0) ?></div>
    <div class="footer">
        <span><?= htmlspecialchars($school) ?></span>
        <span>Printed: <?= date('d/m/Y H:i') ?></span>
    </div>
</div>
</body></html>
<?php
        exit;
    }

    // ── Excel/CSV export with UTF-8 BOM ───────────────────────
    private function exportExcel(string $title, string $subtitle, array $columns, array $rows, string $filename, bool $wideColumns = false): void {
        $school  = setting('school_name')    ?? 'School Management System';
        $address = setting('school_address') ?? '';
        $safe    = preg_replace('/[^a-z0-9_]/i', '_', $filename);

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $safe . '_' . date('Ymd') . '.csv"');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');

        $fp = fopen('php://output', 'w');
        fputs($fp, "\xEF\xBB\xBF"); // UTF-8 BOM

        fputcsv($fp, [$school]);
        if ($address) fputcsv($fp, [$address]);
        fputcsv($fp, [$title . ($subtitle ? ' — ' . $subtitle : '')]);
        fputcsv($fp, ['Generated: ' . date('d/m/Y H:i')]);
        fputcsv($fp, []);
        fputcsv($fp, $columns);
        foreach ($rows as $row) { fputcsv($fp, $row); }
        fputcsv($fp, []);
        fputcsv($fp, ['Total Records: ' . (count($rows) - (in_array('TOTAL', array_column($rows, 2)) ? 1 : 0))]);

        fclose($fp);
        exit;
    }
}
