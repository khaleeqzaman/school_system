<!-- Settings -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Settings</h2>
    <p class="text-sm text-gray-500 mt-0.5">Manage school information and system preferences</p>
</div>

<?php if (!empty($errors)): ?>
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
    <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="space-y-6 max-w-2xl">
    <?= csrfField() ?>

    <!-- School Information -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-100">
            <h3 class="font-semibold text-gray-700 text-sm">School Information</h3>
        </div>
        <div class="p-5 space-y-4">

            <!-- Logo -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">School Logo</label>
                <?php $logo = setting('school_logo'); ?>
                <?php if ($logo && file_exists(UPLOAD_PATH . '/logos/' . $logo)): ?>
                <div class="flex items-center gap-4 mb-3">
                    <img src="<?= BASE_URL ?>/storage/uploads/logos/<?= htmlspecialchars($logo) ?>"
                         alt="School Logo" class="h-16 w-auto rounded-lg border border-gray-200 object-contain p-1">
                    <form method="POST" action="<?= BASE_URL ?>/settings/removeLogo" class="inline">
                        <?= csrfField() ?>
                        <button type="submit" class="text-xs text-red-500 hover:text-red-700"
                                onclick="return confirm('Remove logo?')">Remove</button>
                    </form>
                </div>
                <?php endif; ?>
                <input type="file" name="school_logo" accept="image/*"
                       class="block w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP — max 2MB. Appears on receipts and salary slips.</p>
            </div>

            <!-- School Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">School Name <span class="text-red-500">*</span></label>
                <input type="text" name="school_name"
                       value="<?= htmlspecialchars($_POST['school_name'] ?? setting('school_name')) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                       required>
            </div>

            <!-- Address -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
                <textarea name="school_address" rows="2"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 resize-none"><?= htmlspecialchars($_POST['school_address'] ?? setting('school_address')) ?></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
                    <input type="text" name="school_phone"
                           value="<?= htmlspecialchars($_POST['school_phone'] ?? setting('school_phone')) ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="school_email"
                           value="<?= htmlspecialchars($_POST['school_email'] ?? setting('school_email')) ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>
        </div>
    </div>

    <!-- System Preferences -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-100">
            <h3 class="font-semibold text-gray-700 text-sm">System Preferences</h3>
        </div>
        <div class="p-5 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Currency Symbol</label>
                    <input type="text" name="currency_symbol"
                           value="<?= htmlspecialchars($_POST['currency_symbol'] ?? setting('currency_symbol', 'Rs.')) ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <p class="text-xs text-gray-400 mt-1">Shown on all fee receipts and salary slips.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Receipt Prefix</label>
                    <input type="text" name="receipt_prefix"
                           value="<?= htmlspecialchars($_POST['receipt_prefix'] ?? setting('receipt_prefix', 'RCP')) ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <p class="text-xs text-gray-400 mt-1">e.g. RCP → RCP-0001</p>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">GR Number Prefix</label>
                <input type="text" name="gr_prefix"
                       value="<?= htmlspecialchars($_POST['gr_prefix'] ?? setting('gr_prefix', '')) ?>"
                       placeholder="Leave blank for no prefix"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                <p class="text-xs text-gray-400 mt-1">e.g. GR → GR-0001. Only affects new GR numbers.</p>
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
            Save Settings
        </button>
        <p class="text-xs text-gray-400">Changes take effect immediately across the system.</p>
    </div>
</form>
