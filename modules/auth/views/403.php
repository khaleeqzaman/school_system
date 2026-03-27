<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>403 - Access Denied</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/tailwind.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="text-center">
        <div class="text-8xl font-bold text-red-300 mb-4">403</div>
        <h1 class="text-2xl font-semibold text-gray-700 mb-2">Access Denied</h1>
        <p class="text-gray-500 mb-6">You don't have permission to access this page.</p>
        <a href="<?= BASE_URL ?>/dashboard/index" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Go to Dashboard
        </a>
    </div>
</body>
</html>
