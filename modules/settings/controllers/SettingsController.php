<?php
// modules/settings/controllers/SettingsController.php

class SettingsController extends Controller {

    public function __construct() {
        Auth::require();
    }

    public function index(): void {
        Auth::requirePermission('settings.manage');

        $db   = Database::getInstance();
        $stmt = $db->query("SELECT * FROM settings ORDER BY group_name, id");
        $rows = $stmt->fetchAll();

        // Group by group_name
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['group_name']][$r['key_name']] = $r;
        }

        $errors  = [];
        $success = false;

        if ($this->isPost()) {
            if (!self::validateCsrf()) {
                $errors[] = 'Invalid request.';
            } else {
                // Handle logo upload
                $logoPath = null;
                if (!empty($_FILES['school_logo']['name'])) {
                    $file     = $_FILES['school_logo'];
                    $allowed  = ['image/jpeg','image/png','image/gif','image/webp'];
                    $maxSize  = 2 * 1024 * 1024; // 2MB

                    if (!in_array($file['type'], $allowed)) {
                        $errors[] = 'Logo must be a JPG, PNG, GIF or WebP image.';
                    } elseif ($file['size'] > $maxSize) {
                        $errors[] = 'Logo file size must be under 2MB.';
                    } else {
                        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
                        $filename = 'logo_' . time() . '.' . $ext;
                        $dest     = UPLOAD_PATH . '/logos/' . $filename;
                        if (move_uploaded_file($file['tmp_name'], $dest)) {
                            $logoPath = $filename;
                        } else {
                            $errors[] = 'Failed to upload logo. Check folder permissions.';
                        }
                    }
                }

                if (empty($errors)) {
                    $fields = [
                        'school_name', 'school_address', 'school_phone',
                        'school_email', 'currency_symbol', 'receipt_prefix', 'gr_prefix',
                    ];

                    $update = $db->prepare(
                        "UPDATE settings SET value = ? WHERE key_name = ?"
                    );

                    foreach ($fields as $key) {
                        $val = trim($_POST[$key] ?? '');
                        $update->execute([$val, $key]);
                    }

                    if ($logoPath) {
                        // Delete old logo
                        $old = setting('school_logo');
                        if ($old && file_exists(UPLOAD_PATH . '/logos/' . $old)) {
                            @unlink(UPLOAD_PATH . '/logos/' . $old);
                        }
                        $update->execute([$logoPath, 'school_logo']);
                    }

                    reloadSettings();
                    Auth::logActivity('edit', 'settings', 'Updated school settings');
                    $this->flash('success', 'Settings saved successfully.');
                    $this->redirect('settings/index');
                }
            }
        }

        $pageTitle = 'Settings';
        ob_start(); include MODULE_PATH . '/settings/views/index.php';
        $content = ob_get_clean();
        include MODULE_PATH . '/dashboard/views/layout.php';
    }

    // Remove logo
    public function removeLogo(): void {
        Auth::requirePermission('settings.manage');
        if (!self::validateCsrf()) { $this->flash('error','Invalid request.'); $this->redirect('settings/index'); }

        $old = setting('school_logo');
        if ($old && file_exists(UPLOAD_PATH . '/logos/' . $old)) {
            @unlink(UPLOAD_PATH . '/logos/' . $old);
        }
        $db = Database::getInstance();
        $db->prepare("UPDATE settings SET value = '' WHERE key_name = 'school_logo'")->execute();
        reloadSettings();
        $this->flash('success', 'Logo removed.');
        $this->redirect('settings/index');
    }
}
