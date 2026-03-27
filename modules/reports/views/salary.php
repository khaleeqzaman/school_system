<!-- Salary Report -->
<?php $monthNames = ['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>

<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/reports/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Salary Report</h2>
        <p class="text-sm text-gray-500">Monthly payroll summary</p>
    </div>
    <?php if (!empty($ledger)): ?>
    <button onclick="window.print()" class="ml-auto border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">Print / PDF</button>
    <?php endif; ?>
</div>

<!-- Filters -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 flex items-end gap-4 no-print">
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1.5">Month</label>
        <select name="month" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <?php foreach ($monthNames as $i => $m): if (!$i) continue; ?>
            <option value="<?= $i ?>" <?= $month==$i?'selected':'' ?>><?= $m ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1.5">Year</label>
        <select name="year" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <?php for ($y=(int)date('Y')-2; $y<=(int)date('Y')+1; $y++): ?>
            <option value="<?= $y ?>" <?= $year==$y?'selected':'' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">View</button>
</form>

<!-- Print Header -->
<div class="hidden print:block text-center mb-5">
    <h1 class="text-lg font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm font-semibold">Salary Report — <?= $monthNames[$month] ?> <?= $year ?></p>
</div>

<?php if (empty($ledger)): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
    <p class="text-yellow-700 text-sm">No salary data for <?= $monthNames[$month] ?> <?= $year ?>. Generate payroll first.</p>
    <a href="<?= BASE_URL ?>/payroll/generate" class="text-blue-600 text-sm hover:underline mt-1 inline-block no-print">Generate Payroll →</a>
</div>
<?php else: ?>

<!-- Summary -->
<div class="grid grid-cols-3 gap-4 mb-5 no-print">
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-gray-800"><?= count($ledger) ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Staff Members</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-blue-700"><?= formatCurrency($totals['net']) ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Total Net Payable</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-green-700"><?= formatCurrency($totals['paid']) ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Total Paid</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Employee</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Designation</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Gross</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Deductions</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Net</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Paid</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($ledger as $l):
                $sc = ['paid'=>'bg-green-100 text-green-700','partial'=>'bg-yellow-100 text-yellow-700','unpaid'=>'bg-red-100 text-red-600'];
            ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2.5">
                    <p class="font-medium text-gray-800"><?= htmlspecialchars($l['staff_name']) ?></p>
                    <p class="text-xs text-gray-400 font-mono"><?= htmlspecialchars($l['employee_code']) ?></p>
                </td>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= htmlspecialchars($l['designation'] ?? '—') ?></td>
                <td class="px-4 py-2.5 text-right text-gray-600"><?= formatCurrency($l['gross_salary']) ?></td>
                <td class="px-4 py-2.5 text-right text-red-500">-<?= formatCurrency($l['total_deductions']) ?></td>
                <td class="px-4 py-2.5 text-right font-bold text-gray-800"><?= formatCurrency($l['net_salary']) ?></td>
                <td class="px-4 py-2.5 text-right text-green-600"><?= formatCurrency($l['paid_amount']) ?></td>
                <td class="px-4 py-2.5">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$l['status']] ?>">
                        <?= ucfirst($l['status']) ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr class="bg-gray-50 border-t-2 border-gray-200">
                <td colspan="2" class="px-4 py-2.5 font-bold text-gray-700">Totals</td>
                <td class="px-4 py-2.5 text-right font-bold text-gray-700"><?= formatCurrency($totals['gross']) ?></td>
                <td class="px-4 py-2.5"></td>
                <td class="px-4 py-2.5 text-right font-bold text-gray-800"><?= formatCurrency($totals['net']) ?></td>
                <td class="px-4 py-2.5 text-right font-bold text-green-700"><?= formatCurrency($totals['paid']) ?></td>
                <td class="px-4 py-2.5">
                    <?php $bal = $totals['net'] - $totals['paid']; ?>
                    <span class="text-xs font-bold <?= $bal>0?'text-red-600':'text-green-600' ?>">
                        <?= $bal>0 ? 'Bal: '.formatCurrency($bal) : '✓ Cleared' ?>
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<?php endif; ?>
