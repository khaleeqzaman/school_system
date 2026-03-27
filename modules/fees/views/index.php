<!-- Fee Management Index -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Fee Management</h2>
        <p class="text-sm text-gray-500 mt-0.5">Collect fees, manage structure and view receipts</p>
    </div>
    <div class="flex items-center gap-2">
        <form method="GET" class="flex items-center gap-2">
            <select name="session_id" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">— Select Session —</option>
                <?php foreach ($sessions as $s): ?>
                <option value="<?= $s['id'] ?>" <?= ($sessionId == $s['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
        <?php if (Auth::can('fees.collect')): ?>
        <a href="<?= BASE_URL ?>/fees/collect"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Collect Fee
        </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($sessionId && $stats): ?>
<!-- Stats Row -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wide mb-1">Total Billed</p>
        <p class="text-2xl font-bold text-gray-800"><?= formatCurrency($stats['total_billed']) ?></p>
        <p class="text-xs text-gray-400 mt-1"><?= htmlspecialchars($currentSession['name'] ?? '') ?></p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-green-100 p-5">
        <p class="text-xs font-medium text-green-500 uppercase tracking-wide mb-1">Collected</p>
        <p class="text-2xl font-bold text-green-600"><?= formatCurrency($stats['total_collected']) ?></p>
        <?php $pct = $stats['total_billed'] > 0 ? round($stats['total_collected']/$stats['total_billed']*100) : 0; ?>
        <p class="text-xs text-green-400 mt-1"><?= $pct ?>% of billed</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-red-100 p-5">
        <p class="text-xs font-medium text-red-400 uppercase tracking-wide mb-1">Pending</p>
        <p class="text-2xl font-bold text-red-600"><?= formatCurrency($stats['total_pending']) ?></p>
        <p class="text-xs text-red-400 mt-1"><?= $stats['students_with_dues'] ?> students with dues</p>
    </div>
</div>

<!-- Progress bar -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex justify-between text-xs text-gray-500 mb-1.5">
        <span>Collection Progress</span>
        <span><?= $pct ?>%</span>
    </div>
    <div class="w-full bg-gray-100 rounded-full h-2.5">
        <div class="bg-green-500 h-2.5 rounded-full transition-all" style="width: <?= $pct ?>%"></div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <?php $actions = [
        ['url' => 'fees/structure', 'label' => 'Fee Structure', 'color' => 'purple', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['url' => 'fees/generate', 'label' => 'Generate Fees', 'color' => 'yellow', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
        ['url' => 'fees/collect', 'label' => 'Collect Fee', 'color' => 'blue', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
        ['url' => 'fees/outstanding', 'label' => 'Outstanding', 'color' => 'red', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z'],
    ]; ?>
    <?php foreach ($actions as $a):
        $colors = ['purple' => 'bg-purple-100 text-purple-600', 'yellow' => 'bg-yellow-100 text-yellow-600',
                   'blue' => 'bg-blue-100 text-blue-600', 'red' => 'bg-red-100 text-red-600'];
    ?>
    <a href="<?= BASE_URL ?>/<?= $a['url'] ?>"
       class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md hover:border-gray-200 transition-all flex flex-col items-center text-center gap-2">
        <div class="w-10 h-10 rounded-xl <?= $colors[$a['color']] ?> flex items-center justify-center">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="<?= $a['icon'] ?>"/>
            </svg>
        </div>
        <span class="text-sm font-medium text-gray-700"><?= $a['label'] ?></span>
    </a>
    <?php endforeach; ?>
</div>

<!-- Recent Receipts -->
<?php if (!empty($recentReceipts)): ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800 text-sm">Recent Receipts</h3>
        <a href="<?= BASE_URL ?>/fees/outstanding" class="text-xs text-blue-600 hover:underline">View Outstanding →</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50"><tr>
            <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-2.5">Receipt No.</th>
            <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-2.5">Student</th>
            <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-2.5">Class</th>
            <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-2.5">Amount</th>
            <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-2.5">Date</th>
            <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-2.5"></th>
        </tr></thead>
        <tbody class="divide-y divide-gray-50">
        <?php foreach ($recentReceipts as $r): ?>
        <tr class="hover:bg-gray-50">
            <td class="px-4 py-3 font-mono text-sm font-semibold text-blue-600"><?= htmlspecialchars($r['receipt_no']) ?></td>
            <td class="px-4 py-3">
                <p class="font-medium text-gray-800"><?= htmlspecialchars($r['student_name']) ?></p>
                <p class="text-xs text-gray-400">GR# <?= htmlspecialchars($r['gr_no']) ?></p>
            </td>
            <td class="px-4 py-3 text-gray-600 text-xs"><?= htmlspecialchars($r['class_name']) ?></td>
            <td class="px-4 py-3 font-semibold text-green-600"><?= formatCurrency($r['total_amount']) ?></td>
            <td class="px-4 py-3 text-gray-400 text-xs"><?= formatDate($r['payment_date']) ?></td>
            <td class="px-4 py-3 text-right">
                <a href="<?= BASE_URL ?>/fees/receipt/<?= $r['id'] ?>"
                   class="text-xs px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 font-medium">View</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php elseif ($sessionId): ?>
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-10 text-center">
    <p class="text-gray-400 text-sm">No receipts yet for this session.</p>
    <a href="<?= BASE_URL ?>/fees/collect" class="text-blue-600 text-sm hover:underline mt-1 inline-block">Start collecting fees →</a>
</div>
<?php endif; ?>
