<!-- My Profile -->
<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-xl font-bold text-gray-800">My Profile</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage your account information</p>
    </div>
    <a href="<?= BASE_URL ?>/profile/password"
       class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
        Change Password
    </a>
</div>

<div class="max-w-lg space-y-5">

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Avatar + Role -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center gap-4">
        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
            <span class="text-2xl font-bold text-white"><?= strtoupper(substr($fullUser['name'], 0, 1)) ?></span>
        </div>
        <div>
            <p class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($fullUser['name']) ?></p>
            <p class="text-sm text-gray-500">@<?= htmlspecialchars($fullUser['username']) ?></p>
            <span class="inline-block mt-1 px-2.5 py-0.5 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                <?= htmlspecialchars($fullUser['role_name']) ?>
            </span>
        </div>
    </div>

    <!-- Edit Form -->
    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
        <?= csrfField() ?>
        <input type="hidden" name="update_profile" value="1">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($_POST['name'] ?? $fullUser['name']) ?>"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                   required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
            <input type="email" name="email"
                   value="<?= htmlspecialchars($_POST['email'] ?? $fullUser['email'] ?? '') ?>"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Mobile</label>
            <input type="text" name="mobile"
                   value="<?= htmlspecialchars($_POST['mobile'] ?? $fullUser['mobile'] ?? '') ?>"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <div class="pt-1 border-t border-gray-100">
            <p class="text-xs text-gray-400 mb-3">
                Username: <span class="font-mono font-medium text-gray-600"><?= htmlspecialchars($fullUser['username']) ?></span>
                · Last login: <?= $fullUser['last_login'] ? formatDate($fullUser['last_login']) : 'N/A' ?>
            </p>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                Save Changes
            </button>
        </div>
    </form>
</div>
