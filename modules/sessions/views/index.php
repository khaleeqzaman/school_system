<!-- Sessions Index -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Academic Sessions</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage academic years / sessions</p>
    </div>
    <?php if (Auth::can('sessions.create')): ?>
    <a href="<?= BASE_URL ?>/sessions/create"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Session
    </a>
    <?php endif; ?>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">#</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Session Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Start Date</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">End Date</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Status</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($sessions)): ?>
            <tr>
                <td colspan="6" class="text-center py-10 text-gray-400">
                    No sessions found. <a href="<?= BASE_URL ?>/sessions/create" class="text-blue-600 hover:underline">Add first session</a>
                </td>
            </tr>
            <?php else: ?>
            <?php foreach ($sessions as $i => $s): ?>
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3.5 text-gray-400"><?= $i + 1 ?></td>
                <td class="px-5 py-3.5">
                    <span class="font-semibold text-gray-800"><?= htmlspecialchars($s['name']) ?></span>
                    <?php if ($s['is_current']): ?>
                    <span class="ml-2 px-2 py-0.5 bg-green-100 text-green-700 text-xs rounded-full font-medium">Current</span>
                    <?php endif; ?>
                </td>
                <td class="px-5 py-3.5 text-gray-600"><?= formatDate($s['start_date']) ?></td>
                <td class="px-5 py-3.5 text-gray-600"><?= formatDate($s['end_date']) ?></td>
                <td class="px-5 py-3.5">
                    <?php
                    $statusColors = [
                        'active'   => 'bg-green-100 text-green-700',
                        'inactive' => 'bg-gray-100 text-gray-600',
                        'closed'   => 'bg-red-100 text-red-700',
                    ];
                    $sc = $statusColors[$s['status']] ?? 'bg-gray-100 text-gray-600';
                    ?>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc ?>">
                        <?= ucfirst($s['status']) ?>
                    </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <?php if (!$s['is_current'] && Auth::can('sessions.edit')): ?>
                        <form method="POST" action="<?= BASE_URL ?>/sessions/activate/<?= $s['id'] ?>"
                              onsubmit="return confirm('Set \'<?= htmlspecialchars(addslashes($s['name'])) ?>\' as the active session?')">
                            <?= csrfField() ?>
                            <button type="submit"
                                class="text-xs px-3 py-1.5 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 font-medium">
                                Activate
                            </button>
                        </form>
                        <?php endif; ?>
                        <?php if (Auth::can('sessions.edit')): ?>
                        <a href="<?= BASE_URL ?>/sessions/edit/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">
                            Edit
                        </a>
                        <?php endif; ?>
                        <?php if (Auth::can('sessions.delete') && !$s['is_current']): ?>
                        <form method="POST" action="<?= BASE_URL ?>/sessions/delete/<?= $s['id'] ?>"
                              onsubmit="return confirm('Delete this session? This cannot be undone.')">
                            <?= csrfField() ?>
                            <button type="submit"
                                class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-medium">
                                Delete
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
