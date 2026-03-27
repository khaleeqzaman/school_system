<!-- Receipt View & Print -->
<?php $extraHead = '<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; }
    #main-content { margin-left: 0 !important; }
    .receipt-box { box-shadow: none !important; border: 1px solid #ddd !important; max-width: 100% !important; }
}
</style>'; ?>

<div class="no-print flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="<?= BASE_URL ?>/fees/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Receipt</h2>
    </div>
    <div class="flex items-center gap-2">
        <button onclick="window.print()"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print
        </button>
        <?php if (!$receipt['is_cancelled'] && Auth::can('fees.manage')): ?>
        <form method="POST" action="<?= BASE_URL ?>/fees/cancelReceipt/<?= $receipt['id'] ?>"
              onsubmit="return confirm('Cancel this receipt and reverse payment?')">
            <?= csrfField() ?>
            <button type="submit"
                    class="border border-red-300 text-red-600 hover:bg-red-50 text-sm font-medium px-4 py-2 rounded-lg">
                Cancel Receipt
            </button>
        </form>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/fees/ledger/<?= $receipt['student_id'] ?>?session_id=<?= $receipt['session_id'] ?>"
           class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">
            View Ledger
        </a>
    </div>
</div>

<?php if ($receipt['is_cancelled']): ?>
<div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4 no-print">
    <p class="text-sm text-red-700 font-medium">⚠ This receipt has been cancelled. Payment has been reversed.</p>
</div>
<?php endif; ?>

<!-- Receipt Document -->
<div class="receipt-box bg-white rounded-xl shadow-sm border border-gray-200 max-w-2xl mx-auto p-8 relative">

    <?php if ($receipt['is_cancelled']): ?>
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none opacity-20">
        <span class="text-6xl font-black text-red-600 rotate-[-30deg] tracking-widest">CANCELLED</span>
    </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="text-center mb-6 pb-5 border-b-2 border-gray-200">
        <h1 class="text-xl font-bold text-gray-900"><?= htmlspecialchars(setting('school_name')) ?></h1>
        <p class="text-sm text-gray-500 mt-0.5"><?= htmlspecialchars(setting('school_address', '')) ?></p>
        <p class="text-sm text-gray-500"><?= htmlspecialchars(setting('school_phone', '')) ?></p>
        <div class="mt-3">
            <span class="text-lg font-bold text-blue-700 tracking-wider uppercase">Fee Receipt</span>
        </div>
    </div>

    <!-- Receipt Meta -->
    <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
        <div>
            <p class="text-gray-400 text-xs">Receipt No.</p>
            <p class="font-bold text-gray-900 font-mono text-base"><?= htmlspecialchars($receipt['receipt_no']) ?></p>
        </div>
        <div class="text-right">
            <p class="text-gray-400 text-xs">Payment Date</p>
            <p class="font-semibold text-gray-800"><?= formatDate($receipt['payment_date']) ?></p>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Student Name</p>
            <p class="font-semibold text-gray-800"><?= htmlspecialchars($receipt['student_name']) ?></p>
        </div>
        <div class="text-right">
            <p class="text-gray-400 text-xs">GR Number</p>
            <p class="font-semibold text-gray-800 font-mono"><?= htmlspecialchars($receipt['gr_no']) ?></p>
        </div>
        <div>
            <p class="text-gray-400 text-xs">Class</p>
            <p class="font-semibold text-gray-800">
                <?= htmlspecialchars($student['class_name'] ?? '') ?>
                <?= $student['section_name'] ? '- ' . htmlspecialchars($student['section_name']) : '' ?>
            </p>
        </div>
        <div class="text-right">
            <p class="text-gray-400 text-xs">Session</p>
            <p class="font-semibold text-gray-800"><?= htmlspecialchars($receipt['session_name']) ?></p>
        </div>
    </div>

    <!-- Fee Items Table -->
    <table class="w-full text-sm mb-6">
        <thead>
            <tr class="bg-gray-50 border-y border-gray-200">
                <th class="text-left font-semibold text-gray-700 px-3 py-2">#</th>
                <th class="text-left font-semibold text-gray-700 px-3 py-2">Fee Description</th>
                <th class="text-center font-semibold text-gray-700 px-3 py-2">Month</th>
                <th class="text-right font-semibold text-gray-700 px-3 py-2">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $months = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
            foreach ($items as $i => $item):
            ?>
            <tr class="border-b border-gray-100">
                <td class="px-3 py-2 text-gray-400"><?= $i + 1 ?></td>
                <td class="px-3 py-2 text-gray-800"><?= htmlspecialchars($item['fee_type_name']) ?></td>
                <td class="px-3 py-2 text-center text-gray-500">
                    <?= $item['month'] ? $months[$item['month']] . ' ' . $item['year'] : '—' ?>
                </td>
                <td class="px-3 py-2 text-right font-medium text-gray-800"><?= formatCurrency($item['amount_paid']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="border-t-2 border-gray-300 bg-gray-50">
                <td colspan="3" class="px-3 py-2.5 font-bold text-gray-800 text-right">Total Paid</td>
                <td class="px-3 py-2.5 font-bold text-green-700 text-right text-base"><?= formatCurrency($receipt['total_amount']) ?></td>
            </tr>
        </tfoot>
    </table>

    <!-- Payment Method + Notes -->
    <div class="flex justify-between items-end text-sm text-gray-500 border-t border-gray-100 pt-4">
        <div>
            <p>Payment: <span class="font-medium capitalize text-gray-700"><?= htmlspecialchars($receipt['payment_method']) ?></span>
            <?php if ($receipt['bank_reference']): ?>
            · Ref: <span class="font-medium text-gray-700"><?= htmlspecialchars($receipt['bank_reference']) ?></span>
            <?php endif; ?>
            </p>
            <?php if ($receipt['notes']): ?><p class="mt-1 text-xs italic"><?= htmlspecialchars($receipt['notes']) ?></p><?php endif; ?>
            <p class="mt-1 text-xs">Received by: <?= htmlspecialchars($receipt['received_by_name'] ?? '—') ?></p>
        </div>
        <div class="text-right">
            <p class="text-xs text-gray-400 mb-8">Authorised Signature</p>
            <p class="border-t border-gray-400 pt-1 text-xs text-gray-400 w-36">Principal / Cashier</p>
        </div>
    </div>
</div>
