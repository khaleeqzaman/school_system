<!-- Pay Salary Form -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/payroll/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Pay Salary</h2>
</div>

<?php $months = ['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>

<div class="max-w-2xl space-y-5">

    <!-- Staff Summary -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-start justify-between">
            <div>
                <p class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($entry['staff_name']) ?></p>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($entry['employee_code']) ?> · <?= htmlspecialchars($entry['designation'] ?? '') ?></p>
                <p class="text-sm text-blue-600 font-medium mt-1">
                    <?= $months[$entry['month']] ?> <?= $entry['year'] ?>
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400">Net Salary</p>
                <p class="text-2xl font-bold text-gray-800"><?= formatCurrency($entry['net_salary']) ?></p>
            </div>
        </div>

        <!-- Breakdown -->
        <div class="grid grid-cols-3 gap-3 mt-4 pt-4 border-t border-gray-100 text-sm">
            <div>
                <p class="text-xs text-gray-400">Basic Salary</p>
                <p class="font-semibold text-gray-700"><?= formatCurrency($entry['basic_salary']) ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Allowances</p>
                <p class="font-semibold text-green-600">+<?= formatCurrency($entry['total_allowances']) ?></p>
            </div>
            <div>
                <p class="text-xs text-gray-400">Deductions</p>
                <p class="font-semibold text-red-500">-<?= formatCurrency($entry['total_deductions']) ?></p>
            </div>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Payment Form -->
    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">
        <?= csrfField() ?>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Amount to Pay <span class="text-red-500">*</span>
                </label>
                <input type="number" name="paid_amount" step="0.01" min="0.01"
                       value="<?= $_POST['paid_amount'] ?? number_format($entry['net_salary'], 2, '.', '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                       required>
                <p class="text-xs text-gray-400 mt-1">Full: <?= formatCurrency($entry['net_salary']) ?></p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Payment Date</label>
                <input type="date" name="payment_date"
                       value="<?= $_POST['payment_date'] ?? date('Y-m-d') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Notes <span class="text-gray-400 text-xs">(optional)</span></label>
            <input type="text" name="notes" value="<?= htmlspecialchars($_POST['notes'] ?? '') ?>"
                   placeholder="e.g. Cash payment, Bank transfer ref#"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <div class="flex gap-3 pt-2 border-t border-gray-100">
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
                Confirm Payment &amp; Generate Slip
            </button>
            <a href="<?= BASE_URL ?>/payroll/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>
