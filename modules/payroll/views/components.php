<!-- Salary Components -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/staff/profile/<?= $staff['id'] ?>" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Salary Components</h2>
        <p class="text-sm text-gray-500"><?= htmlspecialchars($staff['name']) ?> · <?= htmlspecialchars($staff['employee_code']) ?></p>
    </div>
    <a href="<?= BASE_URL ?>/payroll/staffLedger/<?= $staff['id'] ?>"
       class="ml-auto border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
       View Ledger
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Components List -->
    <div class="space-y-4">
        <!-- Allowances -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 py-3 bg-green-50 border-b border-green-100 flex items-center justify-between">
                <h3 class="font-semibold text-green-800 text-sm">Allowances</h3>
                <span class="text-xs font-medium text-green-600">
                    Total: <?= formatCurrency(array_sum(array_column(array_filter($components, fn($c) => $c['component_type'] === 'allowance'), 'amount'))) ?>
                </span>
            </div>
            <div class="divide-y divide-gray-50">
                <?php $allowances = array_filter($components, fn($c) => $c['component_type'] === 'allowance'); ?>
                <?php if (empty($allowances)): ?>
                <p class="text-center py-5 text-gray-400 text-xs">No allowances added</p>
                <?php endif; ?>
                <?php foreach ($allowances as $c): ?>
                <div class="flex items-center justify-between px-4 py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-800"><?= htmlspecialchars($c['name']) ?></p>
                        <p class="text-xs text-gray-400"><?= $c['is_recurring'] ? 'Monthly' : 'One-time' ?></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-semibold text-green-600 text-sm"><?= formatCurrency($c['amount']) ?></span>
                        <?php $sc = ['active' => 'bg-green-100 text-green-700', 'inactive' => 'bg-gray-100 text-gray-500']; ?>
                        <span class="text-xs px-2 py-0.5 rounded-full <?= $sc[$c['status']] ?>"><?= ucfirst($c['status']) ?></span>
                        <form method="POST" action="<?= BASE_URL ?>/payroll/deleteComponent/<?= $c['id'] ?>"
                              onsubmit="return confirm('Remove this component?')">
                            <?= csrfField() ?>
                            <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Deductions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-4 py-3 bg-red-50 border-b border-red-100 flex items-center justify-between">
                <h3 class="font-semibold text-red-800 text-sm">Deductions</h3>
                <span class="text-xs font-medium text-red-600">
                    Total: <?= formatCurrency(array_sum(array_column(array_filter($components, fn($c) => $c['component_type'] === 'deduction'), 'amount'))) ?>
                </span>
            </div>
            <div class="divide-y divide-gray-50">
                <?php $deductions = array_filter($components, fn($c) => $c['component_type'] === 'deduction'); ?>
                <?php if (empty($deductions)): ?>
                <p class="text-center py-5 text-gray-400 text-xs">No deductions added</p>
                <?php endif; ?>
                <?php foreach ($deductions as $c): ?>
                <div class="flex items-center justify-between px-4 py-3">
                    <div>
                        <p class="text-sm font-medium text-gray-800"><?= htmlspecialchars($c['name']) ?></p>
                        <p class="text-xs text-gray-400"><?= $c['is_recurring'] ? 'Monthly' : 'One-time' ?></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-semibold text-red-500 text-sm"><?= formatCurrency($c['amount']) ?></span>
                        <form method="POST" action="<?= BASE_URL ?>/payroll/deleteComponent/<?= $c['id'] ?>"
                              onsubmit="return confirm('Remove this component?')">
                            <?= csrfField() ?>
                            <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Net Summary -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Basic Salary</span>
                    <span class="font-medium"><?= formatCurrency($calc['basic_salary']) ?></span>
                </div>
                <div class="flex justify-between text-green-600">
                    <span>+ Total Allowances</span>
                    <span class="font-medium"><?= formatCurrency($calc['total_allowances']) ?></span>
                </div>
                <div class="flex justify-between text-red-500">
                    <span>- Total Deductions</span>
                    <span class="font-medium"><?= formatCurrency($calc['total_deductions']) ?></span>
                </div>
                <div class="flex justify-between border-t pt-2 font-bold text-gray-800">
                    <span>Net Salary</span>
                    <span class="text-lg"><?= formatCurrency($calc['net_salary']) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Component Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 h-fit">
        <h3 class="font-semibold text-gray-800 mb-4">Add Component</h3>
        <form method="POST" action="<?= BASE_URL ?>/payroll/addComponent/<?= $staff['id'] ?>" class="space-y-4">
            <?= csrfField() ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Type <span class="text-red-500">*</span></label>
                <select name="component_type" required
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="allowance">Allowance</option>
                    <option value="deduction">Deduction</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" required
                       placeholder="e.g. House Rent, Medical, EOBI"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Amount <span class="text-red-500">*</span></label>
                <input type="number" name="amount" step="0.01" min="0" required
                       placeholder="0.00"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_recurring" id="is_recurring" value="1" checked class="w-4 h-4 rounded text-blue-600">
                <label for="is_recurring" class="text-sm text-gray-700">Recurring monthly</label>
            </div>
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm">
                Add Component
            </button>
        </form>
    </div>
</div>
