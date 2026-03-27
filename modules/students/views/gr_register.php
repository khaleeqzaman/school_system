<!-- General Register (GR Book) -->
<?php $extraHead = '<style>
@media print {
    .no-print { display: none !important; }
    body { font-size: 11px; }
    table { font-size: 10px; }
    th, td { padding: 4px 6px !important; }
}
</style>'; ?>

<div class="flex items-center justify-between mb-6 no-print">
    <div>
        <h2 class="text-xl font-bold text-gray-800">General Register (GR Book)</h2>
        <p class="text-sm text-gray-500 mt-0.5">Official record of all GR-registered students</p>
    </div>
    <div class="flex items-center gap-3">
        <!-- Filters -->
        <form method="GET" class="flex items-center gap-2 flex-wrap">
            <select name="session_id" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">All Sessions</option>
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
        </form>
        <button onclick="window.print()"
                class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print GR
        </button>
    </div>
</div>

<!-- Print Header (visible only in print) -->
<div class="hidden print:block text-center mb-4">
    <h1 class="text-xl font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm"><?= htmlspecialchars(setting('school_address')) ?></p>
    <h2 class="text-lg font-bold mt-2">General Register</h2>
    <?php if ($currentSession): ?><p class="text-sm">Session: <?= htmlspecialchars($currentSession['name']) ?></p><?php endif; ?>
</div>

<p class="text-sm text-gray-500 mb-3 no-print">
    Total: <span class="font-semibold text-gray-800"><?= count($entries) ?></span> students
    <?= $currentSession ? '· Session: <span class="font-semibold">' . htmlspecialchars($currentSession['name']) . '</span>' : '' ?>
</p>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">GR No.</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Roll#</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Student Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Father Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Mother Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Place of Birth</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">D.O.B</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Caste</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Religion</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">From School</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Class</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Adm. Date</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Prev. GR</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Reason Leaving</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">B-Form</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3">Father CNIC</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-3 py-3 no-print">TC</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-3 py-3 no-print">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($entries)): ?>
            <tr><td colspan="18" class="text-center py-10 text-gray-400 text-sm">No GR entries found.</td></tr>
            <?php else: ?>
            <?php foreach ($entries as $e): ?>
            <tr class="hover:bg-gray-50 text-xs">
                <td class="px-3 py-2.5 font-mono font-bold text-blue-600"><?= htmlspecialchars($e['gr_no']) ?></td>
                <td class="px-3 py-2.5 text-gray-600"><?= htmlspecialchars($e['roll_no'] ?? '—') ?></td>
                <td class="px-3 py-2.5 font-semibold text-gray-800 whitespace-nowrap"><?= htmlspecialchars($e['name']) ?></td>
                <td class="px-3 py-2.5 text-gray-600 whitespace-nowrap"><?= htmlspecialchars($e['father_name']) ?></td>
                <td class="px-3 py-2.5 text-gray-600 whitespace-nowrap"><?= htmlspecialchars($e['mother_name'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-500"><?= htmlspecialchars($e['place_of_birth'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-500 whitespace-nowrap"><?= formatDate($e['date_of_birth']) ?></td>
                <td class="px-3 py-2.5 text-gray-500"><?= htmlspecialchars($e['caste'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-500"><?= htmlspecialchars($e['religion'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-500"><?= htmlspecialchars($e['previous_school'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-600 whitespace-nowrap"><?= htmlspecialchars($e['class_name']) ?><?= $e['section_name'] ? ' – '.$e['section_name'] : '' ?></td>
                <td class="px-3 py-2.5 text-gray-500 whitespace-nowrap"><?= formatDate($e['admission_date']) ?></td>
                <td class="px-3 py-2.5 text-gray-500 font-mono"><?= htmlspecialchars($e['previous_gr_no'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-500"><?= htmlspecialchars($e['reason_of_leaving'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-500 font-mono"><?= htmlspecialchars($e['b_form_no'] ?? '—') ?></td>
                <td class="px-3 py-2.5 text-gray-500 font-mono"><?= htmlspecialchars($e['father_cnic'] ?? '—') ?></td>
                <td class="px-3 py-2.5 no-print">
                    <?php if ($e['tc_issued']): ?>
                    <span class="px-2 py-0.5 bg-orange-100 text-orange-700 text-xs rounded-full">Issued</span>
                    <?php else: ?>
                    <span class="text-gray-300 text-xs">—</span>
                    <?php endif; ?>
                </td>
                <td class="px-3 py-2.5 text-right no-print">
                    <a href="<?= BASE_URL ?>/students/profile/<?= $e['student_id'] ?>"
                       class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
