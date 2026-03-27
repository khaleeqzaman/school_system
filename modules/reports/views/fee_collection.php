<!-- Fee Collection Report -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/reports/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Fee Collection Report</h2>
        <p class="text-sm text-gray-500">Receipts issued within a date range</p>
    </div>
    <?php if (!empty($receipts)): ?>
    <button onclick="window.print()" class="ml-auto border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">Print / PDF</button>
    <?php endif; ?>
</div>

<!-- Filters -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 no-print">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Session</label>
            <select name="session_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php foreach ($sessions as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $sessionId==$s['id']?'selected':'' ?>>
                    <?= htmlspecialchars($s['name']) ?><?= $s['is_current']?' ✓':'' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">From Date</label>
            <input type="date" name="from" value="<?= htmlspecialchars($from) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">To Date</label>
            <input type="date" name="to" value="<?= htmlspecialchars($to) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">Filter</button>
    </div>
</form>

<!-- Print Header -->
<div class="hidden print:block text-center mb-5">
    <h1 class="text-lg font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm font-semibold">Fee Collection Report — <?= htmlspecialchars($currentSession['name'] ?? '') ?></p>
    <p class="text-xs">Period: <?= formatDate($from) ?> to <?= formatDate($to) ?></p>
</div>

<?php if (!empty($receipts)): ?>

<!-- Summary -->
<div class="grid grid-cols-2 gap-4 mb-5 no-print">
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-blue-700"><?= $totals['count'] ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Total Receipts</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-green-700"><?= formatCurrency($totals['total']) ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Total Collected</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Receipt #</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Date</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Student</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Class</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Amount</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3 no-print">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($receipts as $r): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2.5 font-mono text-xs text-blue-600"><?= htmlspecialchars($r['receipt_no']) ?></td>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= formatDate($r['payment_date']) ?></td>
                <td class="px-4 py-2.5">
                    <p class="font-medium text-gray-800"><?= htmlspecialchars($r['student_name']) ?></p>
                    <p class="text-xs text-gray-400 font-mono"><?= htmlspecialchars($r['gr_no']) ?></p>
                </td>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= htmlspecialchars($r['class_name']) ?></td>
                <td class="px-4 py-2.5 text-right font-semibold text-gray-800"><?= formatCurrency($r['total_amount']) ?></td>
                <td class="px-4 py-2.5 no-print">
                    <a href="<?= BASE_URL ?>/fees/receipt/<?= $r['id'] ?>"
                       class="text-xs px-2.5 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 font-medium">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr class="bg-gray-50 border-t-2 border-gray-200">
                <td colspan="4" class="px-4 py-2.5 font-bold text-gray-700">Total</td>
                <td class="px-4 py-2.5 text-right font-bold text-green-700 text-base"><?= formatCurrency($totals['total']) ?></td>
                <td class="no-print"></td>
            </tr>
        </tbody>
    </table>
</div>

<?php elseif ($sessionId): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
    <p class="text-yellow-700 text-sm">No receipts found for the selected period.</p>
</div>
<?php endif; ?>
