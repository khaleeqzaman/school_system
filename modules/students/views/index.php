<!-- Students List (GR Students) -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Students</h2>
        <p class="text-sm text-gray-500 mt-0.5">Class 1 — Class 8 · GR registered students</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="<?= BASE_URL ?>/students/grRegister"
           class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            GR Register
        </a>
        <a href="<?= BASE_URL ?>/students/preList"
           class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
            Pre-School List
        </a>
        <?php if (Auth::can('students.create')): ?>
        <a href="<?= BASE_URL ?>/admissions/grAdmission"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Admission
        </a>
        <?php endif; ?>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
    <form method="GET" class="flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-700 whitespace-nowrap">Session:</label>
            <select name="session_id" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">— Select —</option>
                <?php foreach ($sessions as $s): ?>
                <option value="<?= $s['id'] ?>" <?= ($sessionId == $s['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-700">Class:</label>
            <select name="class_id" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">All Classes</option>
                <?php foreach ($classes as $c): if ($c['is_pre_gr']) continue; ?>
                <option value="<?= $c['id'] ?>" <?= ($classId == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="flex items-center gap-2 flex-1">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                   placeholder="Search by name, GR, father..."
                   class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 w-full max-w-xs">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm hover:bg-blue-700">Search</button>
            <?php if ($search || $classId): ?>
            <a href="<?= BASE_URL ?>/students/index?session_id=<?= $sessionId ?>" class="text-sm text-gray-500 hover:text-gray-700">Clear</a>
            <?php endif; ?>
        </div>
        <input type="hidden" name="session_id" value="<?= $sessionId ?>">
    </form>
</div>

<!-- Count -->
<?php if ($sessionId): ?>
<p class="text-sm text-gray-500 mb-3">
    Showing <span class="font-semibold text-gray-800"><?= count($students) ?></span> students
    <?= $currentSession ? 'in <span class="font-semibold text-gray-800">' . htmlspecialchars($currentSession['name']) . '</span>' : '' ?>
    <?= $classId ? '· ' . htmlspecialchars(array_values(array_filter($classes, fn($c) => $c['id'] == $classId))[0]['name'] ?? '') : '' ?>
</p>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">GR No.</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Roll</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Student Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Father Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Class</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Admitted</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Status</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (!$sessionId): ?>
            <tr><td colspan="8" class="text-center py-10 text-gray-400 text-sm">Please select a session to view students.</td></tr>
            <?php elseif (empty($students)): ?>
            <tr><td colspan="8" class="text-center py-10 text-gray-400 text-sm">
                No students found.
                <?php if (Auth::can('students.create')): ?>
                <a href="<?= BASE_URL ?>/admissions/grAdmission" class="text-blue-600 hover:underline">Add first student</a>
                <?php endif; ?>
            </td></tr>
            <?php else: ?>
            <?php foreach ($students as $s): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-blue-600 font-semibold"><?= htmlspecialchars($s['gr_no']) ?></td>
                <td class="px-4 py-3 text-gray-500"><?= htmlspecialchars($s['roll_no'] ?? '-') ?></td>
                <td class="px-4 py-3 font-semibold text-gray-800"><?= htmlspecialchars($s['name']) ?></td>
                <td class="px-4 py-3 text-gray-600"><?= htmlspecialchars($s['father_name']) ?></td>
                <td class="px-4 py-3 text-gray-600">
                    <?= htmlspecialchars($s['class_name']) ?>
                    <?php if ($s['section_name']): ?>
                    <span class="text-gray-400">-<?= htmlspecialchars($s['section_name']) ?></span>
                    <?php endif; ?>
                </td>
                <td class="px-4 py-3 text-gray-400 text-xs"><?= formatDate($s['admission_date']) ?></td>
                <td class="px-4 py-3">
                    <?php
                    $sc = ['active' => 'bg-green-100 text-green-700', 'left' => 'bg-red-100 text-red-700',
                           'promoted' => 'bg-blue-100 text-blue-700', 'tc_issued' => 'bg-yellow-100 text-yellow-700',
                           'passed_out' => 'bg-purple-100 text-purple-700'];
                    ?>
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$s['status']] ?? 'bg-gray-100 text-gray-500' ?>">
                        <?= ucfirst(str_replace('_', ' ', $s['status'])) ?>
                    </span>
                </td>
                <td class="px-4 py-3 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?= BASE_URL ?>/students/profile/<?= $s['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 hover:bg-gray-100 font-medium">View</a>
                        <?php if (Auth::can('students.edit')): ?>
                        <a href="<?= BASE_URL ?>/students/edit/<?= $s['id'] ?>"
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
