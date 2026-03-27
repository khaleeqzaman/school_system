<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — <?= setting('school_name', APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/tailwind.min.css">
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .login-bg { background: linear-gradient(135deg, #1e3a5f 0%, #0f2440 50%, #162d4a 100%); }
        .card-shadow { box-shadow: 0 25px 50px rgba(0,0,0,0.35); }
        .input-field:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.15); outline: none; }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md">

    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/10 backdrop-blur mb-4 border border-white/20">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1 class="text-xl font-bold text-white"><?= htmlspecialchars(setting('school_name', APP_NAME)) ?></h1>
        <p class="text-blue-200 text-sm mt-1">Set New Password</p>
    </div>

    <div class="bg-white rounded-2xl p-8 card-shadow">
        <h2 class="text-xl font-semibold text-gray-800 mb-1">Reset Password</h2>
        <p class="text-sm text-gray-500 mb-1">Setting password for: <strong class="text-gray-700"><?= htmlspecialchars($reset['name']) ?></strong></p>
        <p class="text-xs text-gray-400 mb-6">Link expires: <?= date('d M Y, h:i A', strtotime($reset['expires_at'])) ?></p>

        <?php if (!empty($error)): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 text-sm">
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <?= csrfField() ?>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                <input type="password" name="new_password"
                       required minlength="6" autofocus
                       placeholder="Minimum 6 characters"
                       class="input-field w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition-all">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm"
                       required
                       placeholder="Repeat new password"
                       class="input-field w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm transition-all">
                <p class="text-xs text-red-500 mt-1 hidden" id="mismatch">Passwords do not match</p>
            </div>
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition-colors">
                Set New Password
            </button>
        </form>
    </div>
</div>
<script>
document.getElementById('confirm').addEventListener('input', function() {
    const pw = document.querySelector('[name="new_password"]').value;
    document.getElementById('mismatch').classList.toggle('hidden', this.value === pw || !this.value);
});
</script>
</body>
</html>
