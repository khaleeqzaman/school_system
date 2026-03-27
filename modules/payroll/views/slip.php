<!-- Salary Slip -->
<?php $extraHead = '<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; }
    #main-content { margin-left: 0 !important; }
    .slip-box { box-shadow: none !important; border: 1px solid #ccc !important; max-width: 100% !important; }
}
</style>'; ?>

<?php $months = ['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>

<div class="no-print flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="<?= BASE_URL ?>/payroll/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Salary Slip</h2>
    </div>
    <div class="flex items-center gap-2">
        <a href="<?= BASE_URL ?>/payroll/staffLedger/<?= $entry['staff_id'] ?>"
           class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">
            Full Ledger
        </a>
        <?php if ($entry['status'] !== 'paid' && Auth::can('payroll.manage')): ?>
        <a href="<?= BASE_URL ?>/payroll/pay/<?= $entry['id'] ?>"
           class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg no-print">
            Pay Salary
        </a>
        <?php endif; ?>
        <button onclick="window.print()"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2 no-print">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print
        </button>
    </div>
</div>

<!-- Slip Document -->
<div class="slip-box bg-white rounded-xl shadow-sm border border-gray-200 max-w-2xl mx-auto p-8">

    <!-- Header -->
    <div class="text-center mb-6 pb-5 border-b-2 border-gray-200">
        <h1 class="text-xl font-bold text-gray-900"><?= htmlspecialchars(setting('school_name')) ?></h1>
        <p class="text-sm text-gray-500"><?= htmlspecialchars(setting('school_address', '')) ?></p>
        <p class="text-sm text-gray-500"><?= htmlspecialchars(setting('school_phone', '')) ?></p>
        <div class="mt-3">
            <span class="text-lg font-bold text-blue-700 tracking-wider uppercase">Salary Slip</span>
        </div>
        <p class="text-sm text-gray-500 mt-1">
            <?= $months[$entry['month']] ?> <?= $entry['year'] ?>
            · Session: <?= htmlspecialchars($entry['session_name']) ?>
        </p>
    </div>

    <!-- Employee Details -->
    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
        <div>
            <p class="text-gray-400 text-xs">Employee Name</p>
            <p class="font-semibold text-gray-800"><?= htmlspecialchars($entry['staff_name']) ?></p>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Employee Code</p>
            <p class="font-semibold text-gray-800 font-mono"><?= htmlspecialchars($entry['employee_code']) ?></p>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Designation</p>
            <p class="font-semibold text-gray-800"><?= htmlspecialchars($entry['designation'] ?? '—') ?></p>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Department</p>
            <p class="font-semibold text-gray-800"><?= htmlspecialchars($entry['department'] ?? '—') ?></p>
        </div>
        <?php if (!empty($entry['cnic'])): ?>
        <div>
            <p class="text-gray-400 text-xs">CNIC</p>
            <p class="font-semibold text-gray-800 font-mono"><?= htmlspecialchars($entry['cnic']) ?></p>
        </div>
        <?php endif; ?>
        <div>
            <p class="text-gray-400 text-xs">Payment Date</p>
            <p class="font-semibold text-gray-800"><?= $entry['payment_date'] ? formatDate($entry['payment_date']) : '—' ?></p>
        </div>
    </div>

    <!-- Earnings & Deductions -->
    <div class="grid grid-cols-2 gap-6 mb-6">
        <!-- Earnings -->
        <div>
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 pb-1 border-b border-gray-200">Earnings</h3>
            <table class="w-full text-sm">
                <tr class="border-b border-gray-50">
                    <td class="py-1.5 text-gray-700">Basic Salary</td>
                    <td class="py-1.5 text-right font-medium"><?= formatCurrency($entry['basic_salary']) ?></td>
                </tr>
                <?php foreach ($components as $c): if ($c['component_type'] !== 'allowance') continue; ?>
                <tr class="border-b border-gray-50">
                    <td class="py-1.5 text-gray-600"><?= htmlspecialchars($c['name']) ?></td>
                    <td class="py-1.5 text-right text-green-600"><?= formatCurrency($c['amount']) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="border-t border-gray-200 bg-gray-50">
                    <td class="py-2 font-bold text-gray-800 px-1">Gross Salary</td>
                    <td class="py-2 text-right font-bold text-gray-800"><?= formatCurrency($entry['gross_salary']) ?></td>
                </tr>
            </table>
        </div>

        <!-- Deductions -->
        <div>
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 pb-1 border-b border-gray-200">Deductions</h3>
            <table class="w-full text-sm">
                <?php $hasDeductions = false; ?>
                <?php foreach ($components as $c): if ($c['component_type'] !== 'deduction') continue; $hasDeductions = true; ?>
                <tr class="border-b border-gray-50">
                    <td class="py-1.5 text-gray-600"><?= htmlspecialchars($c['name']) ?></td>
                    <td class="py-1.5 text-right text-red-500"><?= formatCurrency($c['amount']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$hasDeductions): ?>
                <tr><td colspan="2" class="py-2 text-gray-400 text-xs italic">No deductions</td></tr>
                <?php endif; ?>
                <tr class="border-t border-gray-200 bg-gray-50">
                    <td class="py-2 font-bold text-gray-800 px-1">Total Deductions</td>
                    <td class="py-2 text-right font-bold text-red-600">-<?= formatCurrency($entry['total_deductions']) ?></td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Net Salary -->
    <div class="bg-gray-800 text-white rounded-xl p-4 flex items-center justify-between mb-6">
        <div>
            <p class="text-gray-400 text-xs uppercase tracking-wide">Net Salary Payable</p>
            <p class="text-2xl font-bold mt-0.5"><?= formatCurrency($entry['net_salary']) ?></p>
        </div>
        <div class="text-right">
            <?php $sc = ['paid' => 'bg-green-500', 'partial' => 'bg-yellow-500', 'unpaid' => 'bg-red-500']; ?>
            <span class="px-3 py-1 rounded-full text-sm font-semibold <?= $sc[$entry['status']] ?>">
                <?= ucfirst($entry['status']) ?>
            </span>
            <?php if ($entry['paid_amount'] > 0 && $entry['status'] !== 'paid'): ?>
            <p class="text-gray-400 text-xs mt-1">Paid: <?= formatCurrency($entry['paid_amount']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="flex justify-between items-end text-sm text-gray-500 border-t border-gray-100 pt-4">
        <div>
            <?php if ($entry['notes']): ?>
            <p class="text-xs italic">Notes: <?= htmlspecialchars($entry['notes']) ?></p>
            <?php endif; ?>
            <p class="text-xs mt-1">Processed by: <?= htmlspecialchars($entry['paid_by_name'] ?? '—') ?></p>
        </div>
        <div class="text-right">
            <p class="text-xs text-gray-400 mb-8">Employee Signature</p>
            <p class="border-t border-gray-400 pt-1 text-xs text-gray-400 w-36">Received By</p>
        </div>
    </div>
</div>
