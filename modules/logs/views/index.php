<!-- Activity Log -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Activity Log</h2>
        <p class="text-sm text-gray-500 mt-0.5">System-wide audit trail — <?= number_format($total) ?> records</p>
    </div>
    <button onclick="window.print()" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">Print</button>
</div>

<!-- Filters -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 no-print">
    <div class="grid grid-cols-2 md:grid-cols-6 gap-3 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">User</label>
            <select name="user_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                <option value="">All Users</option>
                <?php foreach ($users as $u): ?>
                <option value="<?= $u['id'] ?>" <?= $userId==$u['id']?'selected':'' ?>>
                    <?= htmlspecialchars($u['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Module</label>
            <select name="module" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                <option value="">All Modules</option>
                <?php foreach ($modules as $m): ?>
                <option value="<?= htmlspecialchars($m) ?>" <?= $module===$m?'selected':'' ?>><?= ucfirst($m) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">Action</label>
            <select name="action" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                <option value="">All Actions</option>
                <?php foreach ($actions as $a): ?>
                <option value="<?= htmlspecialchars($a) ?>" <?= $action===$a?'selected':'' ?>><?= ucfirst($a) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
            <input type="date" name="from" value="<?= htmlspecialchars($from) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
            <input type="date" name="to" value="<?= htmlspecialchars($to) ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium px-3 py-2 rounded-lg text-xs">Filter</button>
            <a href="<?= BASE_URL ?>/logs/index" class="px-3 py-2 border border-gray-300 text-gray-500 rounded-lg text-xs hover:bg-gray-50">Reset</a>
        </div>
    </div>
</form>

<!-- Log Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Time</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">User</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Action</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Module</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Description</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3 no-print">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($logs)): ?>
            <tr><td colspan="6" class="text-center py-10 text-gray-400 text-sm">No activity logs found.</td></tr>
            <?php else:
                $ac = [
                    'create' => 'bg-green-100 text-green-700',
                    'edit'   => 'bg-blue-100 text-blue-700',
                    'delete' => 'bg-red-100 text-red-600',
                    'login'  => 'bg-purple-100 text-purple-700',
                    'logout' => 'bg-gray-100 text-gray-600',
                ];
            ?>
            <?php foreach ($logs as $log): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2.5 text-gray-500 text-xs whitespace-nowrap">
                    <?= date('d M Y', strtotime($log['created_at'])) ?><br>
                    <span class="text-gray-400"><?= date('H:i:s', strtotime($log['created_at'])) ?></span>
                </td>
                <td class="px-4 py-2.5">
                    <p class="font-medium text-gray-800 text-xs"><?= htmlspecialchars($log['user_name'] ?? 'System') ?></p>
                    <p class="text-xs text-gray-400">@<?= htmlspecialchars($log['username'] ?? '—') ?></p>
                </td>
                <td class="px-4 py-2.5">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $ac[$log['action']] ?? 'bg-gray-100 text-gray-600' ?>">
                        <?= ucfirst($log['action']) ?>
                    </span>
                </td>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= ucfirst($log['module'] ?? '—') ?></td>
                <td class="px-4 py-2.5 text-gray-700 text-xs max-w-xs truncate"><?= htmlspecialchars($log['description'] ?? '') ?></td>
                <td class="px-4 py-2.5 text-gray-400 text-xs font-mono no-print"><?= htmlspecialchars($log['ip_address'] ?? '') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php if ($totalPages > 1): ?>
<div class="flex items-center justify-between mt-4 no-print">
    <p class="text-sm text-gray-500">
        Showing <?= number_format(($page-1)*$perPage + 1) ?>–<?= number_format(min($page*$perPage, $total)) ?> of <?= number_format($total) ?>
    </p>
    <div class="flex items-center gap-1">
        <?php
        $qs = http_build_query(array_merge($_GET, ['page' => null]));
        for ($p = max(1, $page-3); $p <= min($totalPages, $page+3); $p++):
        ?>
        <a href="?<?= $qs ?>&page=<?= $p ?>"
           class="px-3 py-1.5 rounded-lg text-sm <?= $p===$page ? 'bg-blue-600 text-white font-medium' : 'text-gray-600 hover:bg-gray-100' ?>">
            <?= $p ?>
        </a>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>
