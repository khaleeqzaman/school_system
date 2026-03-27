<!-- Generate Payroll -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/payroll/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Generate Payroll</h2>
        <p class="text-sm text-gray-500">Create salary entries for all active staff</p>
    </div>
</div>

<div class="max-w-lg">
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5 flex gap-3">
        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div class="text-sm text-blue-700 space-y-1">
            <p class="font-medium">How this works:</p>
            <ul class="text-xs space-y-0.5 text-blue-600 list-disc list-inside">
                <li>Creates a salary entry for every active staff member</li>
                <li>Calculates basic + allowances − deductions automatically</li>
                <li>Already-generated entries are skipped (safe to re-run)</li>
                <li>After generating, go to Payroll list to mark payments</li>
            </ul>
        </div>
    </div>

    <form method="POST" action="<?= BASE_URL ?>/payroll/runGenerate"
          class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?= csrfField() ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Session <span class="text-red-500">*</span></label>
            <select name="session_id" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                <option value="">— Select Session —</option>
                <?php foreach ($sessions as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $s['is_current'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Month <span class="text-red-500">*</span></label>
                <select name="month" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <?php
                    $months = ['','January','February','March','April','May','June',
                               'July','August','September','October','November','December'];
                    foreach ($months as $i => $m): if (!$i) continue; ?>
                    <option value="<?= $i ?>" <?= (int)date('n') == $i ? 'selected' : '' ?>><?= $m ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Year <span class="text-red-500">*</span></label>
                <select name="year"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <?php for ($y = (int)date('Y') - 1; $y <= (int)date('Y') + 1; $y++): ?>
                    <option value="<?= $y ?>" <?= (int)date('Y') == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="flex gap-3 pt-2 border-t border-gray-100">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
                Generate Salary Entries
            </button>
            <a href="<?= BASE_URL ?>/payroll/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>
