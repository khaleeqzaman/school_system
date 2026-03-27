<?php
// modules/import/controllers/ImportController.php

class ImportController extends Controller {

    public function __construct() {
        Auth::require();
        Auth::requirePermission('students.create');
    }

    public function index(): void {
        $db       = Database::getInstance();
        $sessions = $db->query("SELECT * FROM sessions ORDER BY start_date DESC")->fetchAll();
        $classes  = $db->query("SELECT * FROM classes WHERE deleted_at IS NULL AND status='active' ORDER BY order_sequence")->fetchAll();
        $pageTitle = 'Import Students';
        ob_start(); include MODULE_PATH . '/import/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    public function template(string $type): void {
        $type = in_array($type, ['gr', 'pre']) ? $type : 'gr';
        if ($type === 'gr') {
            $headers = ['name','father_name','mother_name','date_of_birth','gender','mobile','address','admission_date','gr_no'];
            $notes   = ['(required)','(required)','(optional)','YYYY-MM-DD','male/female/other','(optional)','(optional)','YYYY-MM-DD','leave blank for auto'];
            $sample  = ['Ahmed Khan','Mohammad Khan','Fatima Khan','2010-05-15','male','03001234567','House 12 Street 3','2024-01-15',''];
        } else {
            $headers = ['name','father_name','mother_name','date_of_birth','gender','mobile','address'];
            $notes   = ['(required)','(required)','(optional)','YYYY-MM-DD','male/female/other','(optional)','(optional)'];
            $sample  = ['Sara Ali','Ali Hassan','Amna Hassan','2019-03-10','female','03007654321','Block 5 Karachi'];
        }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="template_' . $type . '_students.csv"');
        $fp = fopen('php://output', 'w');
        fputs($fp, "\xEF\xBB\xBF");
        fputcsv($fp, $headers);
        fputcsv($fp, $notes);
        fputcsv($fp, $sample);
        fclose($fp);
        exit;
    }

    public function process(): void {
        if (!self::validateCsrf() || !$this->isPost()) {
            $this->flash('error', 'Invalid request.'); $this->redirect('import/index');
        }
        $type      = in_array($_POST['type'] ?? '', ['gr','pre']) ? $_POST['type'] : 'gr';
        $sessionId = (int)($_POST['session_id'] ?? 0);
        $classId   = (int)($_POST['class_id']   ?? 0);

        if (!$sessionId || !$classId) {
            $this->flash('error', 'Please select session and class.');
            $this->redirect('import/index');
        }
        if (empty($_FILES['csv_file']['tmp_name']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            $this->flash('error', 'Please upload a valid CSV file.');
            $this->redirect('import/index');
        }

        $fp = fopen($_FILES['csv_file']['tmp_name'], 'r');
        if (!$fp) { $this->flash('error', 'Cannot read file.'); $this->redirect('import/index'); }

        $db = Database::getInstance();
        $headers = null; $imported = 0; $skipped = 0; $errMsgs = []; $rowNum = 0;

        while (($line = fgetcsv($fp)) !== false) {
            $rowNum++;
            if ($rowNum === 1) { $headers = array_map('trim', $line); continue; }
            // Skip notes row (starts with parenthesis)
            if ($rowNum === 2 && isset($line[0]) && str_starts_with(trim($line[0]), '(')) continue;
            if (empty(array_filter(array_map('trim', $line)))) continue;
            if (!$headers) { $skipped++; continue; }

            $data = [];
            foreach ($headers as $i => $col) {
                $data[strtolower(trim($col))] = trim($line[$i] ?? '');
            }
            $name = $data['name'] ?? '';
            if (empty($name)) { $skipped++; continue; }

            $gender = strtolower($data['gender'] ?? 'male');
            if (!in_array($gender, ['male','female','other'])) $gender = 'male';
            $dob = $this->parseDate($data['date_of_birth'] ?? '');

            try {
                if ($type === 'gr') {
                    $grNo    = trim($data['gr_no'] ?? '');
                    $admDate = $this->parseDate($data['admission_date'] ?? '') ?: date('Y-m-d');
                    if ($grNo) {
                        $chk = $db->prepare("SELECT id FROM students WHERE gr_no=?");
                        $chk->execute([$grNo]);
                        if ($chk->fetch()) { $skipped++; continue; }
                    } else {
                        $grNo = generateGrNumber();
                    }
                    $db->prepare(
                        "INSERT INTO students (name,father_name,mother_name,date_of_birth,gender,mobile,address,gr_no,admission_date,status)
                         VALUES (?,?,?,?,?,?,?,?,?,'active')"
                    )->execute([$name,$data['father_name']??'',$data['mother_name']??'',$dob,$gender,$data['mobile']??'',$data['address']??'',$grNo,$admDate]);
                    $newId = (int)$db->lastInsertId();
                    $db->prepare("INSERT INTO general_register (student_id,gr_no,admission_date,class_id,session_id) VALUES (?,?,?,?,?)")
                       ->execute([$newId,$grNo,$admDate,$classId,$sessionId]);
                    $rollStmt = $db->prepare("SELECT COALESCE(MAX(roll_no),0)+1 FROM student_class_history WHERE class_id=? AND session_id=?");
                    $rollStmt->execute([$classId,$sessionId]);
                    $roll = (int)$rollStmt->fetchColumn();
                    $db->prepare("INSERT INTO student_class_history (student_id,session_id,class_id,roll_no,status) VALUES (?,?,?,?,'active')")
                       ->execute([$newId,$sessionId,$classId,$roll]);
                    $imported++;
                } else {
                    $chk = $db->prepare("SELECT id FROM pre_students WHERE name=? AND father_name=? AND class_id=? AND session_id=? AND deleted_at IS NULL");
                    $chk->execute([$name,$data['father_name']??'',$classId,$sessionId]);
                    if ($chk->fetch()) { $skipped++; continue; }
                    $db->prepare(
                        "INSERT INTO pre_students (name,father_name,mother_name,date_of_birth,gender,mobile,address,class_id,session_id,status)
                         VALUES (?,?,?,?,?,?,?,?,?,'active')"
                    )->execute([$name,$data['father_name']??'',$data['mother_name']??'',$dob,$gender,$data['mobile']??'',$data['address']??'',$classId,$sessionId]);
                    $imported++;
                }
            } catch (Exception $e) {
                $errMsgs[] = "Row {$rowNum}: " . $e->getMessage();
            }
        }
        fclose($fp);
        Auth::logActivity('create', 'import', "Imported {$imported} {$type} students (skipped: {$skipped})");
        $msg = "Done — Imported: {$imported}, Skipped (blank/duplicate): {$skipped}.";
        if (!empty($errMsgs)) {
            $this->flash('error', $msg . ' Errors: ' . implode('; ', array_slice($errMsgs, 0, 3)));
        } else {
            $this->flash('success', $msg);
        }
        $this->redirect('import/index');
    }

    private function parseDate(string $val): ?string {
        if (empty(trim($val))) return null;
        $ts = strtotime($val);
        return $ts ? date('Y-m-d', $ts) : null;
    }
}
