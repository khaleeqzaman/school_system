<!-- User Form -->
<?php $isEdit = isset($user); ?>
<div class="max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="<?= BASE_URL ?>/users/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800"><?= $isEdit ? 'Edit User' : 'Add User' ?></h2>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-5">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?= csrfField() ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? $user['name'] ?? '') ?>"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
        </div>

        <?php if (!$isEdit): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Username <span class="text-red-500">*</span></label>
            <input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
        </div>
        <?php else: ?>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Username</label>
            <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled
                   class="w-full px-4 py-2.5 border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-500">
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Role <span class="text-red-500">*</span></label>
                <select name="role_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                    <?php foreach ($roles as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= ($_POST['role_id'] ?? $user['role_id'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mobile</label>
                <input type="text" name="mobile" value="<?= htmlspecialchars($_POST['mobile'] ?? $user['mobile'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
        </div>

        <?php if ($isEdit): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
            <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="active" <?= ($user['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= ($user['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <?php endif; ?>

        <div class="border-t border-gray-100 pt-4">
            <p class="text-sm font-medium text-gray-700 mb-3"><?= $isEdit ? 'Change Password (leave blank to keep current)' : 'Password' ?></p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-gray-500 mb-1"><?= $isEdit ? 'New Password' : 'Password' ?> <?= !$isEdit ? '<span class="text-red-500">*</span>' : '' ?></label>
                    <input type="password" name="<?= $isEdit ? 'new_password' : 'password' ?>"
                           <?= !$isEdit ? 'required' : '' ?>
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Confirm Password</label>
                    <input type="password" name="confirm_password"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
                <?= $isEdit ? 'Update User' : 'Create User' ?>
            </button>
            <a href="<?= BASE_URL ?>/users/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>
