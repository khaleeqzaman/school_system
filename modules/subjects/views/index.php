<!-- Subjects Index -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">
            Subjects <?= $selectedClass ? '— ' . htmlspecialchars($selectedClass['name']) : '' ?>
        </h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage subjects per class</p>
    </div>
    <?php if (Auth::can('subjects.create')): ?>
    <a href="<?= BASE_URL ?>/subjects/create<?= $filterClassId ? "?class_id={$filterClassId}" : '' ?>"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Subject
    </a>
    <?php endif; ?>
</div>

<!-- Filter by class -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
    <form method="GET" class="flex items-center gap-3">
        <label class="text-sm font-medium text-gray-700">Filter by Class:</label>
        <select name="class_id" onchange="this.form.submit()"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <option value="">All Classes</option>
            <?php foreach ($classes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $filterClassId == $c['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <?php if ($filterClassId): ?>
        <a href="<?= BASE_URL ?>/subjects/index" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
        <?php endif; ?>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">#</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Subject Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Code</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Class</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Type</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Order</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($subjects)): ?>
            <tr><td colspan="7" class="text-center py-10 text-gray-400 text-sm">
                No subjects found.
                <?php if (Auth::can('subjects.create')): ?>
                <a href="<?= BASE_URL ?>/subjects/create" class="text-blue-600 hover:underline">Add first subject</a>
                <?php endif; ?>
            </td></tr>
            <?php else: ?>
            <?php foreach ($subjects as $i => $s): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3.5 text-gray-400"><?= $i + 1 ?></td>
                <td class="px-5 py-3.5 font-semibold text-gray-800"><?= htmlspecialchars($s['name']) ?></td>
                <td class="px-5 py-3.5 font-mono text-xs text-gray-500"><?= htmlspecialchars($s['code'] ?? '-') ?></td>
                <td class="px-5 py-3.5 text-gray-600"><?= htmlspecialchars($s['class_name'] ?? '') ?></td>
                <td class="px-5 py-3.5">
                    <?php if ($s['is_optional']): ?>
                    <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded-full">Optional</span>
                    <?php else: ?>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded-full">Core</span>
                    <?php endif; ?>
                </td>
                <td class="px-5 py-3.5 text-gray-500"><?= $s['order_sequence'] ?></td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <?php if (Auth::can('subjects.edit')): ?>
                        <a href="<?= BASE_URL ?>/subjects/edit/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">Edit</a>
                        <?php endif; ?>
                        <?php if (Auth::can('subjects.delete')): ?>
                        <form method="POST" action="<?= BASE_URL ?>/subjects/delete/<?= $s['id'] ?>"
                              onsubmit="return confirm('Delete subject: <?= htmlspecialchars(addslashes($s['name'])) ?>?')">
                            <?= csrfField() ?>
                            <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-medium">Delete</button>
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
