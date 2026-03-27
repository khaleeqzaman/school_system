<!-- Pre-School Students List -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Pre-School Students</h2>
        <p class="text-sm text-gray-500 mt-0.5">Nursery · KG-1 · KG-2</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="<?= BASE_URL ?>/students/index" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">GR Students</a>
        <?php if (Auth::can('students.create')): ?>
        <a href="<?= BASE_URL ?>/admissions/preAdmission"
           class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Pre-Admission
        </a>
        <?php endif; ?>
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
            <?php foreach ($classes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($classId == $c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
               placeholder="Search by name or father..."
               class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 w-64">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Search</button>
        <input type="hidden" name="session_id" value="<?= $sessionId ?>">
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Roll</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Student Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Father Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Class</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">D.O.B</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Admitted</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Status</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (!$sessionId): ?>
            <tr><td colspan="8" class="text-center py-10 text-gray-400 text-sm">Please select a session.</td></tr>
            <?php elseif (empty($students)): ?>
            <tr><td colspan="8" class="text-center py-10 text-gray-400 text-sm">No pre-school students found.</td></tr>
            <?php else: ?>
            <?php foreach ($students as $s): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-semibold text-gray-700"><?= htmlspecialchars($s['roll_no'] ?? '-') ?></td>
                <td class="px-4 py-3 font-semibold text-gray-800"><?= htmlspecialchars($s['name']) ?></td>
                <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($s['father_name']) ?></td>
                <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($s['class_name']) ?>
                    <?php if ($s['section_name']): ?><span class="text-gray-400">-<?= htmlspecialchars($s['section_name']) ?></span><?php endif; ?>
                </td>
                <td class="px-4 py-3 text-gray-400 text-xs"><?= formatDate($s['date_of_birth']) ?></td>
                <td class="px-4 py-3 text-gray-400 text-xs"><?= formatDate($s['admission_date']) ?></td>
                <td class="px-4 py-3">
                    <?php $sc = ['active' => 'bg-green-100 text-green-700', 'left' => 'bg-red-100 text-red-700', 'promoted' => 'bg-blue-100 text-blue-700']; ?>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$s['status']] ?? 'bg-gray-100 text-gray-500' ?>">
                        <?= ucfirst($s['status']) ?>
                    </span>
                </td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?= BASE_URL ?>/students/preProfile/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 hover:bg-gray-100 font-medium">View</a>
                        <?php if (Auth::can('students.edit')): ?>
                        <a href="<?= BASE_URL ?>/students/editPre/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">Edit</a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
