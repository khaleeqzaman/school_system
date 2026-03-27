<!-- Staff Index -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Staff / HR</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage employees and teaching staff</p>
    </div>
    <?php if (Auth::can('staff.create')): ?>
    <a href="<?= BASE_URL ?>/staff/create"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Staff
    </a>
    <?php endif; ?>
</div>

<!-- Stats row -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <?php
    $total    = count($staff);
    $active   = count(array_filter($staff, fn($s) => $s['status'] === 'active'));
    $teachers = count(array_filter($staff, fn($s) => stripos($s['designation'] ?? '', 'teacher') !== false));
    ?>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
        <p class="text-2xl font-bold text-gray-800"><?= $total ?></p>
        <p class="text-xs text-gray-500 mt-1">Total Staff</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
        <p class="text-2xl font-bold text-green-600"><?= $active ?></p>
        <p class="text-xs text-gray-500 mt-1">Active</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
        <p class="text-2xl font-bold text-blue-600"><?= $total - $active ?></p>
        <p class="text-xs text-gray-500 mt-1">Inactive</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 text-center">
        <p class="text-2xl font-bold text-purple-600"><?= $teachers ?></p>
        <p class="text-xs text-gray-500 mt-1">Teachers</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Staff</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Code</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Designation</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Mobile</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Salary</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Status</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($staff)): ?>
            <tr><td colspan="7" class="text-center py-10 text-gray-400 text-sm">
                No staff records found.
                <?php if (Auth::can('staff.create')): ?>
                <a href="<?= BASE_URL ?>/staff/create" class="text-blue-600 hover:underline">Add first staff member</a>
                <?php endif; ?>
            </td></tr>
            <?php else: ?>
            <?php foreach ($staff as $s): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                            <?php if ($s['photo']): ?>
                            <img src="<?= BASE_URL ?>/storage/uploads/<?= htmlspecialchars($s['photo']) ?>" class="w-9 h-9 object-cover">
                            <?php else: ?>
                            <span class="text-blue-600 font-semibold text-sm"><?= strtoupper(substr($s['name'], 0, 1)) ?></span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800"><?= htmlspecialchars($s['name']) ?></p>
                            <p class="text-xs text-gray-400"><?= htmlspecialchars($s['department'] ?? '') ?></p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3.5 font-mono text-xs text-gray-500"><?= htmlspecialchars($s['employee_code'] ?? '-') ?></td>
                <td class="px-5 py-3.5 text-gray-600"><?= htmlspecialchars($s['designation'] ?? '-') ?></td>
                <td class="px-5 py-3.5 text-gray-600"><?= htmlspecialchars($s['mobile'] ?? '-') ?></td>
                <td class="px-5 py-3.5 text-gray-700 font-medium"><?= formatCurrency($s['basic_salary']) ?></td>
                <td class="px-5 py-3.5">
                    <?php
                    $sc = ['active' => 'bg-green-100 text-green-700', 'inactive' => 'bg-gray-100 text-gray-500',
                           'terminated' => 'bg-red-100 text-red-700', 'resigned' => 'bg-yellow-100 text-yellow-700'];
                    ?>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$s['status']] ?? 'bg-gray-100 text-gray-500' ?>">
                        <?= ucfirst($s['status']) ?>
                    </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?= BASE_URL ?>/staff/profile/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 hover:bg-gray-100 font-medium">View</a>
                        <?php if (Auth::can('staff.edit')): ?>
                        <a href="<?= BASE_URL ?>/staff/edit/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">Edit</a>
                        <a href="<?= BASE_URL ?>/staff/assign/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 font-medium">Assign</a>
                        <?php endif; ?>
                        <?php if (Auth::can('staff.delete')): ?>
                        <form method="POST" action="<?= BASE_URL ?>/staff/delete/<?= $s['id'] ?>"
                              onsubmit="return confirm('Delete <?= htmlspecialchars(addslashes($s['name'])) ?>?')">
                            <?= csrfField() ?>
                            <button class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-medium">Delete</button>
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
