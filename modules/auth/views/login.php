<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= setting('school_name', APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/tailwind.min.css">
    <style>
        body { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }
        .login-bg {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2440 50%, #162d4a 100%);
        }
        .card-shadow {
            box-shadow: 0 25px 50px rgba(0,0,0,0.35);
        }
        input:focus { outline: none; }
        .input-field {
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input-field:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
        }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        <!-- Logo / School Name -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white/10 backdrop-blur mb-4 border border-white/20">
                <?php if (setting('school_logo')): ?>
                    <img src="<?= BASE_URL . '/storage/uploads/logos/' . setting('school_logo') ?>" class="w-14 h-14 object-contain rounded-full">
                <?php else: ?>
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M12 14l6.16-3.422A12.083 12.083 0 0121 21H3a12.083 12.083 0 012.84-10.422L12 14z"/>
                    </svg>
                <?php endif; ?>
            </div>
            <h1 class="text-2xl font-bold text-white"><?= htmlspecialchars(setting('school_name', APP_NAME)) ?></h1>
            <p class="text-blue-200 text-sm mt-1">School Management System</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl p-8 card-shadow">
            <h2 class="text-xl font-semibold text-gray-800 mb-1">Sign in to your account</h2>
            <p class="text-gray-500 text-sm mb-6">Enter your credentials to access the system</p>

            <!-- Error Alert -->
            <?php if (!empty($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 mb-5 flex items-start gap-2 text-sm">
                <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" action="<?= BASE_URL ?>/auth/login" autocomplete="off">
                <?= csrfField() ?>

                <!-- Username -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5" for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        required
                        autocomplete="username"
                        placeholder="Enter your username"
                        class="input-field w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-800 text-sm"
                    >
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5" for="password">Password</label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="input-field w-full px-4 py-2.5 border border-gray-300 rounded-lg text-gray-800 text-sm pr-11"
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Forgot Password -->
                <div class="flex justify-end mb-4 -mt-2">
                    <a href="<?= BASE_URL ?>/auth/forgot"
                       class="text-xs text-blue-600 hover:text-blue-700 hover:underline">
                        Forgot password?
                    </a>
                </div>

                <!-- Submit -->
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold py-2.5 px-4 rounded-lg transition-colors duration-150 text-sm">
                    Sign In
                </button>
            </form>
        </div>

        <!-- Footer -->
        <p class="text-center text-blue-300/60 text-xs mt-6">
            &copy; <?= date('Y') ?> <?= htmlspecialchars(setting('school_name', 'School Management System')) ?>
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
        // Auto-focus username
        document.getElementById('username').focus();
    </script>
</body>
</html>
