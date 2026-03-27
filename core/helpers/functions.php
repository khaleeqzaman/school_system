<?php
// ============================================================
// GLOBAL HELPER FUNCTIONS
// core/helpers/functions.php
// ============================================================

// Get a setting value from DB (cached in session)
function setting(string $key, string $default = ''): string {
    if (!isset($_SESSION['settings'])) {
        try {
            $db   = Database::getInstance();
            $stmt = $db->query("SELECT key_name, value FROM settings");
            $_SESSION['settings'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (Exception $e) {
            return $default;
        }
    }
    return $_SESSION['settings'][$key] ?? $default;
}

// Reload settings (call after saving settings)
function reloadSettings(): void {
    unset($_SESSION['settings']);
}

// Format date for display (Y-m-d → d/m/Y)
function formatDate(?string $date, string $format = 'd/m/Y'): string {
    if (!$date) return '-';
    return date($format, strtotime($date));
}

// Format currency
function formatCurrency(float $amount): string {
    return setting('currency_symbol', 'Rs.') . ' ' . number_format($amount, 2);
}

// Get month name
function monthName(int $month): string {
    return date('F', mktime(0, 0, 0, $month, 1));
}

// Generate CSRF token input field
function csrfField(): string {
    $token = Controller::generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

// Generate next GR number
function generateGrNumber(): string {
    $db     = Database::getInstance();
    $prefix = setting('gr_prefix', '');

    // Get current sequence
    $stmt = $db->prepare("SELECT value FROM settings WHERE key_name = 'gr_sequence' FOR UPDATE");
    $stmt->execute();
    $seq = (int)($stmt->fetchColumn() ?? 0);
    $seq++;

    // Update sequence
    $db->prepare("UPDATE settings SET value = ? WHERE key_name = 'gr_sequence'")->execute([$seq]);

    $grNumber = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    return $grNumber;
}

// Generate next receipt number
function generateReceiptNumber(): string {
    $db     = Database::getInstance();
    $prefix = setting('receipt_prefix', 'RCP');

    $stmt = $db->prepare(
        "SELECT receipt_no FROM receipts ORDER BY id DESC LIMIT 1"
    );
    $stmt->execute();
    $last = $stmt->fetchColumn();

    if ($last) {
        // Extract numeric part
        $num = (int)preg_replace('/[^0-9]/', '', $last) + 1;
    } else {
        $num = 1;
    }

    return $prefix . '-' . str_pad($num, 5, '0', STR_PAD_LEFT);
}

// Get next roll number for a class/section/session
function getNextRollNumber(int $classId, int $sessionId, ?int $sectionId = null): int {
    $db = Database::getInstance();

    // Check in students table (class history)
    $sql = "SELECT MAX(roll_no) FROM student_class_history
            WHERE class_id = ? AND session_id = ?";
    $params = [$classId, $sessionId];

    if ($sectionId) {
        $sql .= " AND section_id = ?";
        $params[] = $sectionId;
    }

    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $maxStudent = (int)$stmt->fetchColumn();

    // Also check pre_students
    $sql2 = "SELECT MAX(roll_no) FROM pre_students
             WHERE class_id = ? AND session_id = ?";
    $params2 = [$classId, $sessionId];
    if ($sectionId) {
        $sql2 .= " AND section_id = ?";
        $params2[] = $sectionId;
    }
    $stmt2 = $db->prepare($sql2);
    $stmt2->execute($params2);
    $maxPre = (int)$stmt2->fetchColumn();

    return max($maxStudent, $maxPre) + 1;
}

// Pagination HTML helper
function paginationLinks(array $paginationData, string $baseUrl): string {
    $currentPage = $paginationData['current_page'];
    $lastPage    = $paginationData['last_page'];

    if ($lastPage <= 1) return '';

    $html = '<div class="flex items-center gap-1">';

    // Previous
    if ($currentPage > 1) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($currentPage - 1) . '" class="px-3 py-1 rounded border border-gray-300 text-sm hover:bg-gray-50">←</a>';
    }

    // Page numbers
    for ($i = max(1, $currentPage - 2); $i <= min($lastPage, $currentPage + 2); $i++) {
        $active = $i === $currentPage ? 'bg-blue-600 text-white border-blue-600' : 'border-gray-300 hover:bg-gray-50';
        $html .= '<a href="' . $baseUrl . '?page=' . $i . '" class="px-3 py-1 rounded border text-sm ' . $active . '">' . $i . '</a>';
    }

    // Next
    if ($currentPage < $lastPage) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($currentPage + 1) . '" class="px-3 py-1 rounded border border-gray-300 text-sm hover:bg-gray-50">→</a>';
    }

    $html .= '</div>';
    return $html;
}

// Alert/flash HTML helper
function flashAlert(): string {
    $flash = Controller::getFlash();
    if (!$flash) return '';

    $colors = [
        'success' => 'bg-green-50 border-green-400 text-green-800',
        'error'   => 'bg-red-50 border-red-400 text-red-800',
        'warning' => 'bg-yellow-50 border-yellow-400 text-yellow-800',
        'info'    => 'bg-blue-50 border-blue-400 text-blue-800',
    ];
    $color = $colors[$flash['type']] ?? $colors['info'];

    return '<div class="border-l-4 p-4 mb-4 rounded ' . $color . '" id="flash-alert">
                <div class="flex justify-between items-start">
                    <p>' . htmlspecialchars($flash['message']) . '</p>
                    <button onclick="document.getElementById(\'flash-alert\').remove()" class="ml-4 font-bold opacity-50 hover:opacity-100">×</button>
                </div>
            </div>';
}

// Safe redirect back
function redirectBack(string $fallback = ''): void {
    $back = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/' . $fallback);
    header('Location: ' . $back);
    exit;
}
