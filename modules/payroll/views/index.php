<!-- Payroll Monthly Overview -->
<?php
$monthNames = ['','January','February','March','April','May','June',
               'July','August','September','October','November','December'];
?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Payroll</h2>
        <p class="text-sm text-gray-500 mt-0.5"><?= $monthNames[$month] ?> <?= $year ?></p>
    </div>
    <div class="flex items-center gap-2">
        <!-- Month/Year picker -->
        <form method="GET" class="flex items-center gap-2">
            <select name="month" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php foreach ($monthNames as $i => $m): if (!$i) continue; ?>
                <option value="<?= $i ?>" <?= $month == $i ? 'selected' : '' ?>><?= $m ?></option>
                <?php endforeach; ?>
            </select>
            <select name="year" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php for ($y = (int)date('Y') - 2; $y <= (int)date('Y') + 1; $y++): ?>
                <option value="<?= $y ?>" <?= $year == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </form>
        <?php if (Auth::can('payroll.manage')): ?>
        <a href="<?= BASE_URL ?>/payroll/generate"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Generate Payroll
        </a>
        <?php endif; ?>
        <button onclick="window.print()" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">Print</button>
    </div>
</div>

<!-- Stats -->
<?php if ($stats && $stats['total_staff'] > 0): ?>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <?php
    $cards = [
        ['label' => 'Total Staff',   'value' => $stats['total_staff'],                        'color' => 'gray',  'fmt' => false],
        ['label' => 'Total Payable', 'value' => formatCurrency($stats['total_payable']),       'color' => 'blue',  'fmt' => true],
        ['label' => 'Total Paid',    'value' => formatCurrency($stats['total_paid']),          'color' => 'green', 'fmt' => true],
        ['label' => 'Pending',       'value' => formatCurrency($stats['total_payable'] - $stats['total_paid']), 'color' => 'red', 'fmt' => true],
    ];
    $colors = ['gray' => 'text-gray-800', 'blue' => 'text-blue-600', 'green' => 'text-green-600', 'red' => 'text-red-600'];
    foreach ($cards as $c):
    ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1"><?= $c['label'] ?></p>
        <p class="text-xl font-bold <?= $colors[$c['color']] ?>"><?= $c['value'] ?></p>
        <?php if ($c['label'] === 'Total Paid' && $stats['total_payable'] > 0): ?>
        <p class="text-xs text-gray-400 mt-0.5"><?= round($stats['total_paid'] / $stats['total_payable'] * 100) ?>% of payable</p>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Payroll Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Employee</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Designation</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Basic</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Allowances</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Deductions</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Net</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Status</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3 no-print">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($payroll)): ?>
            <tr><td colspan="8" class="text-center py-10">
                <p class="text-gray-400 text-sm">No payroll entries for <?= $monthNames[$month] ?> <?= $year ?>.</p>
                <?php if (Auth::can('payroll.manage')): ?>
                <a href="<?= BASE_URL ?>/payroll/generate" class="text-blue-600 text-sm hover:underline">Generate payroll →</a>
                <?php endif; ?>
            </td></tr>
            <?php else: ?>
            <?php foreach ($payroll as $p):
                $sc = ['paid' => 'bg-green-100 text-green-700', 'partial' => 'bg-yellow-100 text-yellow-700', 'unpaid' => 'bg-red-100 text-red-600'];
            ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <p class="font-semibold text-gray-800"><?= htmlspecialchars($p['staff_name']) ?></p>
                    <p class="text-xs text-gray-400"><?= htmlspecialchars($p['employee_code']) ?></p>
                </td>
                <td class="px-4 py-3 text-gray-500 text-xs"><?= htmlspecialchars($p['designation'] ?? '—') ?></td>
                <td class="px-4 py-3 text-right text-gray-600"><?= formatCurrency($p['basic_salary']) ?></td>
                <td class="px-4 py-3 text-right text-green-600">+<?= formatCurrency($p['total_allowances']) ?></td>
                <td class="px-4 py-3 text-right text-red-500">-<?= formatCurrency($p['total_deductions']) ?></td>
                <td class="px-4 py-3 text-right font-bold text-gray-800"><?= formatCurrency($p['net_salary']) ?></td>
                <td class="px-4 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$p['status']] ?>">
                        <?= ucfirst($p['status']) ?>
                    </span>
                    <?php if ($p['payment_date']): ?>
                    <p class="text-xs text-gray-400 mt-0.5"><?= formatDate($p['payment_date']) ?></p>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 text-right no-print">
                    <div class="flex items-center justify-end gap-1.5">
                        <a href="<?= BASE_URL ?>/payroll/slip/<?= $p['id'] ?>"
                           class="text-xs px-2.5 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 font-medium">Slip</a>
                        <?php if ($p['status'] !== 'paid' && Auth::can('payroll.manage')): ?>
                        <a href="<?= BASE_URL ?>/payroll/pay/<?= $p['id'] ?>"
                           class="text-xs px-2.5 py-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 font-medium">Pay</a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
