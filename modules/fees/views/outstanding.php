<!-- Outstanding Dues -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Outstanding Dues</h2>
        <p class="text-sm text-gray-500 mt-0.5">Students with unpaid or partial fees</p>
    </div>
    <div class="flex items-center gap-2">
        <button onclick="window.print()" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">Print</button>
        <a href="<?= BASE_URL ?>/fees/index" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">← Back</a>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-3">
        <select name="session_id" onchange="this.form.submit()"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <option value="">— Select Session —</option>
            <?php foreach ($sessions as $s): ?>
            <option value="<?= $s['id'] ?>" <?= ($sessionId == $s['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
            </option>
            <?php endforeach; ?>
        </select>
        <select name="class_id" onchange="this.form.submit()"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <option value="">All Classes</option>
            <?php foreach ($classes as $c): if ($c['is_pre_gr']) continue; ?>
            <option value="<?= $c['id'] ?>" <?= ($classId == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <input type="hidden" name="session_id" value="<?= $sessionId ?>">
    </form>
</div>

<?php if ($sessionId && !empty($list)): ?>
<div class="flex items-center justify-between mb-3">
    <p class="text-sm text-gray-500">
        <span class="font-semibold text-gray-800"><?= count($list) ?></span> students with outstanding dues
    </p>
    <p class="text-sm font-semibold text-red-600">
        Total: <?= formatCurrency(array_sum(array_column($list, 'balance'))) ?>
    </p>
</div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">GR No.</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Student</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Father</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Class</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Balance</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3 no-print">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (!$sessionId): ?>
            <tr><td colspan="6" class="text-center py-10 text-gray-400 text-sm">Please select a session.</td></tr>
            <?php elseif (empty($list)): ?>
            <tr><td colspan="6" class="text-center py-10">
                <p class="text-green-600 font-semibold text-sm">🎉 No outstanding dues!</p>
                <p class="text-gray-400 text-xs mt-1">All fees are cleared for this session.</p>
            </td></tr>
            <?php else: ?>
            <?php foreach ($list as $item): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-blue-600 font-semibold text-xs"><?= htmlspecialchars($item['gr_no']) ?></td>
                <td class="px-4 py-3 font-semibold text-gray-800"><?= htmlspecialchars($item['name']) ?></td>
                <td class="px-4 py-3 text-gray-500 text-xs"><?= htmlspecialchars($item['father_name']) ?></td>
                <td class="px-4 py-3 text-gray-600 text-xs">
                    <?= htmlspecialchars($item['class_name']) ?>
                    <?= $item['section_name'] ? '- ' . htmlspecialchars($item['section_name']) : '' ?>
                </td>
                <td class="px-4 py-3 text-right font-bold text-red-600"><?= formatCurrency($item['balance']) ?></td>
                <td class="px-4 py-3 text-right no-print">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?= BASE_URL ?>/fees/ledger/<?= $item['id'] ?>?session_id=<?= $sessionId ?>"
                           class="text-xs px-3 py-1.5 bg-gray-50 text-gray-700 rounded-lg hover:bg-gray-100 font-medium">Ledger</a>
                        <a href="<?= BASE_URL ?>/fees/collectForm/<?= $item['id'] ?>?session_id=<?= $sessionId ?>"
                           class="text-xs px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 font-medium">Collect</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
