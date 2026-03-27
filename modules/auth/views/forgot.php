<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — <?= setting('school_name', APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/tailwind.min.css">
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .login-bg { background: linear-gradient(135deg, #1e3a5f 0%, #0f2440 50%, #162d4a 100%); }
        .card-shadow { box-shadow: 0 25px 50px rgba(0,0,0,0.35); }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md">

    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/10 backdrop-blur mb-4 border border-white/20">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
            </svg>
        </div>
        <h1 class="text-xl font-bold text-white"><?= htmlspecialchars(setting('school_name', APP_NAME)) ?></h1>
    </div>

    <div class="bg-white rounded-2xl p-8 card-shadow text-center">
        <div class="w-14 h-14 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <h2 class="text-lg font-bold text-gray-800 mb-2">Forgot your password?</h2>
        <p class="text-gray-500 text-sm mb-4 leading-relaxed">
            Password resets are managed by your system administrator.<br>
            Please contact your admin and ask them to generate a reset link for your account.
        </p>
        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-6 text-left">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Admin steps:</p>
            <ol class="text-sm text-gray-600 space-y-1 list-decimal list-inside">
                <li>Log in to the system</li>
                <li>Go to <strong>Users</strong> in the sidebar</li>
                <li>Find your account and click <strong>Generate Reset Link</strong></li>
                <li>Share the link with you</li>
            </ol>
        </div>
        <a href="<?= BASE_URL ?>/auth/login"
           class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm transition-colors">
            Back to Login
        </a>
    </div>
</div>
</body>
</html>
