<!-- Student List Report -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/reports/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Student List</h2>
        <p class="text-sm text-gray-500">Filterable, printable student directory</p>
    </div>
    <?php if (!empty($students)): ?>
    <button onclick="window.print()" class="ml-auto border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">Print / PDF</button>
    <?php endif; ?>
</div>

<!-- Filters -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 no-print">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Type</label>
            <select name="type" onchange="this.form.submit()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="gr"  <?= ($type??'gr')==='gr'  ? 'selected':'' ?>>GR Students (Class 1–8)</option>
                <option value="pre" <?= ($type??'')==='pre' ? 'selected':'' ?>>Pre-School (Nursery/KG)</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Session</label>
            <select name="session_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php foreach ($sessions as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $sessionId==$s['id'] ? 'selected':'' ?>>
                    <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' ✓':'' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Class</label>
            <select name="class_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $classId==$c['id'] ? 'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Status</label>
            <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="active" <?= ($status??'active')==='active' ? 'selected':'' ?>>Active</option>
                <option value="inactive" <?= ($status??'')==='inactive' ? 'selected':'' ?>>Inactive</option>
                <option value="all" <?= ($status??'')==='all' ? 'selected':'' ?>>All</option>
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">Filter</button>
    </div>
</form>

<?php if (empty($students) && $sessionId): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
    <p class="text-yellow-700 text-sm">No students found matching the selected filters.</p>
</div>
<?php elseif (!empty($students)): ?>

<!-- Print Header -->
<div class="hidden print:block text-center mb-5">
    <h1 class="text-lg font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm font-semibold">Student List — <?= htmlspecialchars($currentSession['name'] ?? '') ?><?= $currentClass ? ' — ' . htmlspecialchars($currentClass['name']) : '' ?></p>
    <p class="text-xs text-gray-500">Generated: <?= date('d/m/Y') ?> · Total: <?= count($students) ?> students</p>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex justify-between items-center no-print">
        <span class="font-semibold text-gray-700 text-sm">
            <?= count($students) ?> students
            <?= $currentClass ? '— ' . htmlspecialchars($currentClass['name']) : '' ?>
        </span>
    </div>
    <table class="w-full text-sm">
        <thead class="border-b border-gray-100">
            <tr>
                <?php if ($type === 'gr'): ?>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Roll</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">GR No</th>
                <?php else: ?>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">#</th>
                <?php endif; ?>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Father's Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Class</th>
                <?php if ($type === 'gr'): ?>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Section</th>
                <?php endif; ?>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Mobile</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">DOB</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($students as $i => $s): ?>
            <tr class="hover:bg-gray-50">
                <?php if ($type === 'gr'): ?>
                <td class="px-4 py-2.5 text-gray-400 text-xs"><?= $s['roll_no'] ?? '—' ?></td>
                <td class="px-4 py-2.5 font-mono text-xs text-gray-600"><?= htmlspecialchars($s['gr_no'] ?? '') ?></td>
                <?php else: ?>
                <td class="px-4 py-2.5 text-gray-400 text-xs"><?= $i+1 ?></td>
                <?php endif; ?>
                <td class="px-4 py-2.5 font-medium text-gray-800"><?= htmlspecialchars($s['name']) ?></td>
                <td class="px-4 py-2.5 text-gray-600"><?= htmlspecialchars($s['father_name'] ?? '—') ?></td>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= htmlspecialchars($s['class_name'] ?? '') ?></td>
                <?php if ($type === 'gr'): ?>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= htmlspecialchars($s['section_name'] ?? '—') ?></td>
                <?php endif; ?>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= htmlspecialchars($s['mobile'] ?? '—') ?></td>
                <td class="px-4 py-2.5 text-gray-500 text-xs"><?= $s['date_of_birth'] ? formatDate($s['date_of_birth']) : '—' ?></td>
                <td class="px-4 py-2.5">
                    <?php $sc=['active'=>'bg-green-100 text-green-700','inactive'=>'bg-gray-100 text-gray-500']; ?>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$s['status']] ?? '' ?>">
                        <?= ucfirst($s['status']) ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
