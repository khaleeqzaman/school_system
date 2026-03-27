<!-- Change Password -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/profile/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Change Password</h2>
        <p class="text-sm text-gray-500">Update your login password</p>
    </div>
</div>

<div class="max-w-md">
    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
        <?= csrfField() ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Current Password <span class="text-red-500">*</span></label>
            <input type="password" name="current_password" required autocomplete="current-password"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password <span class="text-red-500">*</span></label>
            <input type="password" name="new_password" id="new_password" required
                   minlength="6" autocomplete="new-password"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            <p class="text-xs text-gray-400 mt-1">Minimum 6 characters</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm New Password <span class="text-red-500">*</span></label>
            <input type="password" name="confirm_password" id="confirm_password" required
                   autocomplete="new-password"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            <p class="text-xs text-red-500 mt-1 hidden" id="mismatch">Passwords do not match</p>
        </div>

        <div class="pt-2 border-t border-gray-100">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                Update Password
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('confirm_password').addEventListener('input', function() {
    const match = this.value === document.getElementById('new_password').value;
    document.getElementById('mismatch').classList.toggle('hidden', match || !this.value);
});
</script>
