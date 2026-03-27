<?php
/**
 * ============================================================
 * ADMIN PASSWORD RESET UTILITY
 * School Management System
 * ============================================================
 *
 * HOW TO USE:
 *   1. Upload this file to your school_system/ root folder
 *   2. Open in browser: http://yourdomain.com/school_system/reset.php
 *   3. Enter the new admin password and submit
 *   4. DELETE THIS FILE IMMEDIATELY after use
 *
 * SECURITY WARNING:
 *   This file bypasses authentication completely.
 *   Anyone who can access this URL can change the admin password.
 *   DELETE IT after use. Do not leave it on the server.
 *
 * ============================================================
 */

// ── Load DB config ──────────────────────────────────────────
$configFile = __DIR__ . '/core/config/database.php';
if (!file_exists($configFile)) {
    die('<p style="color:red;font-family:sans-serif;">ERROR: Cannot find core/config/database.php. Make sure this file is in the school_system/ root folder.</p>');
}
require_once $configFile;

$message = '';
$success = false;

// ── Handle form submission ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $secret   = trim($_POST['secret']   ?? '');
    $newPass  = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');
    $username = trim($_POST['username'] ?? 'admin');

    // Simple secret key to prevent casual access
    // Change 'reset123' below to something only you know before uploading
    $requiredSecret = 'reset123';

    if ($secret !== $requiredSecret) {
        $message = 'ERROR: Wrong secret key.';
    } elseif (strlen($newPass) < 6) {
        $message = 'ERROR: Password must be at least 6 characters.';
    } elseif ($newPass !== $confirm) {
        $message = 'ERROR: Passwords do not match.';
    } else {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER, DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            // Check user exists
            $stmt = $pdo->prepare("SELECT id, username FROM users WHERE username = ? AND deleted_at IS NULL LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                $message = 'ERROR: Username "' . htmlspecialchars($username) . '" not found in the database.';
            } else {
                $hashed = password_hash($newPass, PASSWORD_BCRYPT);
                $pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?")
                    ->execute([$hashed, $user['id']]);
                $message = 'SUCCESS: Password for "' . htmlspecialchars($username) . '" has been reset. DELETE THIS FILE NOW.';
                $success = true;
            }
        } catch (PDOException $e) {
            $message = 'DATABASE ERROR: ' . $e->getMessage();
        }
    }
}

// ── Show all users (helpful to confirm username) ────────────
$users = [];
try {
    if (!isset($pdo)) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
    $users = $pdo->query("SELECT id, username, name, status FROM users WHERE deleted_at IS NULL ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Password Reset</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: system-ui, sans-serif; background: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px; }
    .card { background: white; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,0.1); padding: 32px; width: 100%; max-width: 460px; }
    h1 { font-size: 20px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
    .subtitle { font-size: 13px; color: #64748b; margin-bottom: 24px; }
    .warning { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 12px 14px; margin-bottom: 20px; font-size: 13px; color: #991b1b; line-height: 1.5; }
    .warning strong { display: block; margin-bottom: 4px; }
    .field { margin-bottom: 16px; }
    label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
    input[type=text], input[type=password] { width: 100%; padding: 10px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; color: #1e293b; transition: border 0.2s; }
    input:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
    button { width: 100%; background: #2563eb; color: white; font-weight: 700; font-size: 15px; padding: 11px; border: none; border-radius: 8px; cursor: pointer; margin-top: 4px; }
    button:hover { background: #1d4ed8; }
    .msg { padding: 12px 14px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
    .msg.success { background: #f0fdf4; border: 1px solid #86efac; color: #166534; }
    .msg.error   { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }
    .users-table { margin-top: 24px; border-top: 1px solid #e5e7eb; padding-top: 20px; }
    .users-table h3 { font-size: 13px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 10px; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th { text-align: left; padding: 6px 8px; background: #f8fafc; color: #64748b; font-weight: 600; }
    td { padding: 6px 8px; border-top: 1px solid #f1f5f9; color: #374151; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge.active   { background: #dcfce7; color: #16a34a; }
    .badge.inactive { background: #fee2e2; color: #dc2626; }
    .delete-note { margin-top: 20px; padding: 10px 14px; background: #fff7ed; border: 1px solid #fed7aa; border-radius: 8px; font-size: 12px; color: #9a3412; }
</style>
</head>
<body>
<div class="card">
    <h1>🔑 Admin Password Reset</h1>
    <p class="subtitle">School Management System — Emergency Utility</p>

    <div class="warning">
        <strong>⚠ Security Warning</strong>
        This file must be deleted immediately after use. Anyone who can access this URL can change user passwords.
    </div>

    <?php if ($message): ?>
    <div class="msg <?= $success ? 'success' : 'error' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (!$success): ?>
    <form method="POST">
        <div class="field">
            <label>Secret Key</label>
            <input type="password" name="secret" placeholder="Enter the secret key (default: reset123)" required>
        </div>
        <div class="field">
            <label>Username to Reset</label>
            <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? 'admin') ?>" required>
        </div>
        <div class="field">
            <label>New Password</label>
            <input type="password" name="password" placeholder="Minimum 6 characters" minlength="6" required>
        </div>
        <div class="field">
            <label>Confirm New Password</label>
            <input type="password" name="confirm" placeholder="Repeat new password" required>
        </div>
        <button type="submit">Reset Password</button>
    </form>
    <?php endif; ?>

    <?php if (!empty($users)): ?>
    <div class="users-table">
        <h3>Users in Database</h3>
        <table>
            <tr><th>ID</th><th>Username</th><th>Name</th><th>Status</th></tr>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><span class="badge <?= $u['status'] ?>"><?= $u['status'] ?></span></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php endif; ?>

    <div class="delete-note">
        📁 This file is located at: <strong>/school_system/reset.php</strong><br>
        Delete it via FTP/cPanel File Manager after use.
    </div>
</div>
</body>
</html>
