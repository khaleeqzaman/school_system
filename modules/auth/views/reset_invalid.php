<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invalid Link — <?= setting('school_name', APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/tailwind.min.css">
    <style>body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }
    .login-bg { background: linear-gradient(135deg, #1e3a5f 0%, #0f2440 50%, #162d4a 100%); }
    .card-shadow { box-shadow: 0 25px 50px rgba(0,0,0,0.35); }</style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">
<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl p-8 card-shadow text-center">
        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-800 mb-2">Invalid or Expired Link</h2>
        <p class="text-gray-500 text-sm mb-6">This password reset link is invalid or has already been used. Reset links expire after 2 hours.</p>
        <a href="<?= BASE_URL ?>/auth/forgot"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm transition-colors">
            Request New Link
        </a>
        <p class="mt-4">
            <a href="<?= BASE_URL ?>/auth/login" class="text-gray-400 hover:text-gray-600 text-sm">Back to Login</a>
        </p>
    </div>
</div>
</body>
</html>
