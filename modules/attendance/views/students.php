<!-- Student Attendance Marking -->
<?php $monthNames = ['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>

<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/attendance/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Student Attendance</h2>
        <p class="text-sm text-gray-500">Mark daily class attendance</p>
    </div>
    <?php if (!empty($students)): ?>
    <div class="ml-auto flex items-center gap-2 no-print">
        <button onclick="markAll('present')" class="text-xs px-3 py-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 font-medium">All Present</button>
        <button onclick="markAll('absent')"  class="text-xs px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 font-medium">All Absent</button>
        <button onclick="window.print()" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">Print</button>
    </div>
    <?php endif; ?>
</div>

<!-- Filter Form -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 no-print">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Date</label>
            <input type="date" name="date" value="<?= htmlspecialchars($date) ?>"
                   max="<?= date('Y-m-d') ?>"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Class</label>
            <select name="class_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">— Select Class —</option>
                <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $classId == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if (!empty($sections)): ?>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Section</label>
            <select name="section_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">All Sections</option>
                <?php foreach ($sections as $sec): ?>
                <option value="<?= $sec['id'] ?>" <?= $sectionId == $sec['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($sec['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        <input type="hidden" name="session_id" value="<?= $sessionId ?>">
        <div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">
                Load Students
            </button>
        </div>
    </div>
</form>

<?php if ($classId && empty($students)): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
    <p class="text-yellow-700 text-sm">No active students found in this class for the current session.</p>
</div>

<?php elseif (!empty($students)): ?>

<!-- Print Header -->
<div class="hidden print:block text-center mb-6">
    <h1 class="text-lg font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm">Student Attendance — <?= htmlspecialchars($currentClass['name'] ?? '') ?> — <?= formatDate($date) ?></p>
</div>

<?php if ($isMarked): ?>
<div class="bg-blue-50 border border-blue-200 rounded-xl p-3 mb-4 flex items-center gap-2 no-print">
    <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"/>
    </svg>
    <p class="text-sm text-blue-700">Attendance already marked for this class on <?= formatDate($date) ?>. You can update it below.</p>
</div>
<?php endif; ?>

<!-- Stats Bar -->
<?php
$present = count(array_filter($students, fn($s) => $s['status'] === 'present'));
$absent  = count(array_filter($students, fn($s) => $s['status'] === 'absent'));
$late    = count(array_filter($students, fn($s) => $s['status'] === 'late'));
$leave   = count(array_filter($students, fn($s) => $s['status'] === 'leave'));
$total   = count($students);
?>
<div class="grid grid-cols-4 gap-3 mb-4 no-print" id="stats-bar">
    <div class="bg-green-50 rounded-lg p-3 text-center">
        <p class="text-xl font-bold text-green-700" id="cnt-present"><?= $present ?: '0' ?></p>
        <p class="text-xs text-green-600">Present</p>
    </div>
    <div class="bg-red-50 rounded-lg p-3 text-center">
        <p class="text-xl font-bold text-red-600" id="cnt-absent"><?= $absent ?: '0' ?></p>
        <p class="text-xs text-red-500">Absent</p>
    </div>
    <div class="bg-yellow-50 rounded-lg p-3 text-center">
        <p class="text-xl font-bold text-yellow-600" id="cnt-late"><?= $late ?: '0' ?></p>
        <p class="text-xs text-yellow-500">Late</p>
    </div>
    <div class="bg-blue-50 rounded-lg p-3 text-center">
        <p class="text-xl font-bold text-blue-600" id="cnt-leave"><?= $leave ?: '0' ?></p>
        <p class="text-xs text-blue-500">Leave</p>
    </div>
</div>

<form method="POST">
    <?= csrfField() ?>
    <input type="hidden" name="class_id"   value="<?= $classId ?>">
    <input type="hidden" name="session_id" value="<?= $sessionId ?>">
    <input type="hidden" name="section_id" value="<?= $sectionId ?>">
    <input type="hidden" name="date"       value="<?= $date ?>">
    <input type="hidden" name="save_attendance" value="1">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Class Header -->
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
            <div>
                <span class="font-semibold text-gray-800"><?= htmlspecialchars($currentClass['name'] ?? '') ?></span>
                <span class="text-gray-400 text-sm ml-2"><?= formatDate($date) ?></span>
            </div>
            <span class="text-sm text-gray-500"><?= $total ?> students</span>
        </div>

        <table class="w-full text-sm">
            <thead class="border-b border-gray-100">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-500 px-4 py-3 w-10">#</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-4 py-3">Student</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-4 py-3">GR No</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">Present</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">Absent</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">Late</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">Leave</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-4 py-3 print:hidden">Status</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-4 py-3 no-print">Note</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="att-table">
                <?php foreach ($students as $i => $s):
                    $sid    = $s['student_id'];
                    $status = $s['status'] ?? 'present';
                    $note   = $s['note'] ?? '';
                    $colors = [
                        'present' => 'bg-green-50',
                        'absent'  => 'bg-red-50',
                        'late'    => 'bg-yellow-50',
                        'leave'   => 'bg-blue-50',
                    ];
                ?>
                <tr class="hover:bg-gray-50 att-row" data-status="<?= $status ?>">
                    <td class="px-4 py-2.5 text-gray-400 text-xs"><?= $s['roll_no'] ?? ($i+1) ?></td>
                    <td class="px-4 py-2.5 font-medium text-gray-800"><?= htmlspecialchars($s['name']) ?></td>
                    <td class="px-4 py-2.5 text-gray-400 text-xs font-mono"><?= htmlspecialchars($s['gr_no'] ?? '—') ?></td>

                    <?php foreach (['present','absent','late','leave'] as $opt): ?>
                    <td class="px-2 py-2.5 text-center no-print">
                        <input type="radio" name="status[<?= $sid ?>]" value="<?= $opt ?>"
                               <?= $status === $opt ? 'checked' : '' ?>
                               onchange="updateRow(this)"
                               class="w-4 h-4 <?= $opt==='present'?'text-green-600':($opt==='absent'?'text-red-600':($opt==='late'?'text-yellow-600':'text-blue-600')) ?>">
                    </td>
                    <?php endforeach; ?>

                    <!-- Print-only status -->
                    <td class="px-4 py-2.5 print:table-cell hidden">
                        <?php $sc=['present'=>'text-green-700','absent'=>'text-red-600','late'=>'text-yellow-600','leave'=>'text-blue-600']; ?>
                        <span class="font-medium text-xs <?= $sc[$status] ?>"><?= ucfirst($status) ?></span>
                    </td>

                    <td class="px-4 py-2.5 no-print">
                        <input type="text" name="note[<?= $sid ?>]" value="<?= htmlspecialchars($note) ?>"
                               placeholder="optional"
                               class="w-full px-2 py-1 border border-gray-200 rounded text-xs focus:outline-none focus:border-blue-400">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex items-center gap-3 no-print">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
            Save Attendance
        </button>
        <a href="<?= BASE_URL ?>/attendance/students" class="text-sm text-gray-500 hover:text-gray-700">Reset</a>
    </div>
</form>
<?php endif; ?>

<script>
function markAll(status) {
    document.querySelectorAll(`input[type=radio][value="${status}"]`).forEach(r => {
        r.checked = true;
        updateRow(r);
    });
}

function updateRow(radio) {
    const row = radio.closest('tr');
    row.dataset.status = radio.value;
    updateCounts();
}

function updateCounts() {
    const rows = document.querySelectorAll('.att-row');
    const counts = {present:0, absent:0, late:0, leave:0};
    rows.forEach(r => { if (counts[r.dataset.status] !== undefined) counts[r.dataset.status]++; });
    Object.keys(counts).forEach(k => {
        const el = document.getElementById('cnt-' + k);
        if (el) el.textContent = counts[k];
    });
}

// Init counts on load
updateCounts();
</script>
