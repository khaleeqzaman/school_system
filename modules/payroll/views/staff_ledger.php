<!-- Staff Salary Ledger -->
<?php $months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']; ?>

<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/payroll/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Salary Ledger</h2>
        <p class="text-sm text-gray-500"><?= htmlspecialchars($staff['name']) ?> · <?= htmlspecialchars($staff['employee_code']) ?></p>
    </div>
    <div class="ml-auto flex items-center gap-2">
        <form method="GET">
            <select name="year" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php for ($y = (int)date('Y') - 2; $y <= (int)date('Y') + 1; $y++): ?>
                <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </form>
        <?php if (Auth::can('payroll.manage')): ?>
        <a href="<?= BASE_URL ?>/payroll/components/<?= $staff['id'] ?>"
           class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
            Salary Components
        </a>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Ledger Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Month</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Basic</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Gross</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Net</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Paid</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Status</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($ledger)): ?>
                    <tr><td colspan="7" class="text-center py-10 text-gray-400 text-sm">
                        No salary records for <?= $year ?>.
                    </td></tr>
                    <?php else:
                        $sc = ['paid' => 'bg-green-100 text-green-700', 'partial' => 'bg-yellow-100 text-yellow-700', 'unpaid' => 'bg-red-100 text-red-600'];
                        $totals = ['net' => 0, 'paid' => 0];
                    ?>
                    <?php foreach ($ledger as $l):
                        $totals['net'] += $l['net_salary'];
                        $totals['paid'] += $l['paid_amount'];
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-800">
                            <?= $months[$l['month']] ?> <?= $l['year'] ?>
                        </td>
                        <td class="px-4 py-3 text-right text-gray-500"><?= formatCurrency($l['basic_salary']) ?></td>
                        <td class="px-4 py-3 text-right text-gray-600"><?= formatCurrency($l['gross_salary']) ?></td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-800"><?= formatCurrency($l['net_salary']) ?></td>
                        <td class="px-4 py-3 text-right text-green-600"><?= formatCurrency($l['paid_amount']) ?></td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$l['status']] ?>">
                                <?= ucfirst($l['status']) ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= BASE_URL ?>/payroll/slip/<?= $l['id'] ?>"
                                   class="text-xs px-2.5 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 font-medium">Slip</a>
                                <?php if ($l['status'] !== 'paid' && Auth::can('payroll.manage')): ?>
                                <a href="<?= BASE_URL ?>/payroll/pay/<?= $l['id'] ?>"
                                   class="text-xs px-2.5 py-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 font-medium">Pay</a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="bg-gray-50 border-t-2 border-gray-200">
                        <td colspan="3" class="px-4 py-2.5 font-bold text-gray-700">Totals (<?= $year ?>)</td>
                        <td class="px-4 py-2.5 text-right font-bold text-gray-800"><?= formatCurrency($totals['net']) ?></td>
                        <td class="px-4 py-2.5 text-right font-bold text-green-600"><?= formatCurrency($totals['paid']) ?></td>
                        <td colspan="2" class="px-4 py-2.5">
                            <?php $balance = $totals['net'] - $totals['paid']; ?>
                            <span class="text-xs font-bold <?= $balance > 0 ? 'text-red-600' : 'text-green-600' ?>">
                                <?= $balance > 0 ? 'Bal: ' . formatCurrency($balance) : '✓ Cleared' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Current Salary Breakdown -->
    <div class="space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h3 class="font-semibold text-gray-800 text-sm mb-3">Current Salary Structure</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between py-1.5 border-b border-gray-50">
                    <span class="text-gray-600">Basic Salary</span>
                    <span class="font-medium"><?= formatCurrency($calc['basic_salary']) ?></span>
                </div>
                <?php foreach ($calc['components'] as $c): ?>
                <div class="flex justify-between py-1.5 border-b border-gray-50">
                    <span class="<?= $c['component_type'] === 'allowance' ? 'text-green-700' : 'text-red-600' ?> text-xs">
                        <?= $c['component_type'] === 'allowance' ? '+' : '-' ?> <?= htmlspecialchars($c['name']) ?>
                    </span>
                    <span class="<?= $c['component_type'] === 'allowance' ? 'text-green-600' : 'text-red-500' ?> text-xs font-medium">
                        <?= formatCurrency($c['amount']) ?>
                    </span>
                </div>
                <?php endforeach; ?>
                <div class="flex justify-between py-2 border-t-2 border-gray-200">
                    <span class="font-bold text-gray-800">Net Salary</span>
                    <span class="font-bold text-gray-800"><?= formatCurrency($calc['net_salary']) ?></span>
                </div>
            </div>
            <?php if (Auth::can('payroll.manage')): ?>
            <a href="<?= BASE_URL ?>/payroll/components/<?= $staff['id'] ?>"
               class="mt-3 block text-center text-xs text-blue-600 hover:underline">Edit Components →</a>
            <?php endif; ?>
        </div>
    </div>
</div>
