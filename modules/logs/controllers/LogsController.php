<?php
// modules/logs/controllers/LogsController.php

class LogsController extends Controller {

    public function __construct() {
        Auth::require();
        Auth::requirePermission('settings.manage'); // admin only
    }

    public function index(): void {
        $db = Database::getInstance();

        $page    = max(1, (int)($_GET['page']   ?? 1));
        $perPage = 50;
        $offset  = ($page - 1) * $perPage;

        // Filters
        $userId  = (int)($_GET['user_id'] ?? 0);
        $module  = $this->input('module') ?? '';
        $action  = $this->input('action') ?? '';
        $from    = $_GET['from'] ?? '';
        $to      = $_GET['to']   ?? '';

        $where  = ['1=1'];
        $params = [];

        if ($userId)  { $where[] = 'al.user_id = ?';                      $params[] = $userId; }
        if ($module)  { $where[] = 'al.module = ?';                        $params[] = $module; }
        if ($action)  { $where[] = 'al.action = ?';                        $params[] = $action; }
        if ($from)    { $where[] = 'DATE(al.created_at) >= ?';             $params[] = $from; }
        if ($to)      { $where[] = 'DATE(al.created_at) <= ?';             $params[] = $to; }

        $whereStr = implode(' AND ', $where);

        // Total count
        $countStmt = $db->prepare("SELECT COUNT(*) FROM activity_logs al WHERE {$whereStr}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        // Records
        $stmt = $db->prepare(
            "SELECT al.*, u.name AS user_name, u.username
             FROM activity_logs al
             LEFT JOIN users u ON u.id = al.user_id
             WHERE {$whereStr}
             ORDER BY al.id DESC
             LIMIT {$perPage} OFFSET {$offset}"
        );
        $stmt->execute($params);
        $logs = $stmt->fetchAll();

        // For filter dropdowns
        $users = $db->query("SELECT id, name, username FROM users WHERE deleted_at IS NULL ORDER BY name")->fetchAll();
        $modules = $db->query("SELECT DISTINCT module FROM activity_logs WHERE module IS NOT NULL ORDER BY module")->fetchAll(PDO::FETCH_COLUMN);
        $actions = $db->query("SELECT DISTINCT action FROM activity_logs ORDER BY action")->fetchAll(PDO::FETCH_COLUMN);

        $totalPages = (int)ceil($total / $perPage);

        $pageTitle = 'Activity Log';
        ob_start(); include MODULE_PATH . '/logs/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }
}
