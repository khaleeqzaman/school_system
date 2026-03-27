<!-- Staff Attendance Marking -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/attendance/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Staff Attendance</h2>
        <p class="text-sm text-gray-500">Mark daily staff attendance</p>
    </div>
    <?php if (!empty($staffList)): ?>
    <div class="ml-auto flex items-center gap-2 no-print">
        <button onclick="markAll('present')" class="text-xs px-3 py-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 font-medium">All Present</button>
        <button onclick="markAll('absent')"  class="text-xs px-3 py-1.5 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 font-medium">All Absent</button>
        <button onclick="window.print()" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">Print</button>
    </div>
    <?php endif; ?>
</div>

<!-- Date Picker -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 flex items-end gap-4 no-print">
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1.5">Date</label>
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>"
               max="<?= date('Y-m-d') ?>"
               class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
    </div>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">Load</button>
</form>

<?php if (empty($staffList)): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
    <p class="text-yellow-700 text-sm">No active staff members found.</p>
</div>
<?php else: ?>

<?php if ($isMarked): ?>
<div class="bg-blue-50 border border-blue-200 rounded-xl p-3 mb-4 flex items-center gap-2 no-print">
    <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"/>
    </svg>
    <p class="text-sm text-blue-700">Attendance already marked for <?= formatDate($date) ?>. You can update below.</p>
</div>
<?php endif; ?>

<!-- Stats -->
<?php
$present  = count(array_filter($staffList, fn($s) => $s['status'] === 'present'));
$absent   = count(array_filter($staffList, fn($s) => $s['status'] === 'absent'));
$late     = count(array_filter($staffList, fn($s) => $s['status'] === 'late'));
$leave    = count(array_filter($staffList, fn($s) => $s['status'] === 'leave'));
$halfday  = count(array_filter($staffList, fn($s) => $s['status'] === 'half_day'));
?>
<div class="grid grid-cols-5 gap-3 mb-4 no-print">
    <div class="bg-green-50 rounded-lg p-3 text-center"><p class="text-xl font-bold text-green-700" id="cnt-present"><?= $present ?></p><p class="text-xs text-green-600">Present</p></div>
    <div class="bg-red-50 rounded-lg p-3 text-center"><p class="text-xl font-bold text-red-600" id="cnt-absent"><?= $absent ?></p><p class="text-xs text-red-500">Absent</p></div>
    <div class="bg-yellow-50 rounded-lg p-3 text-center"><p class="text-xl font-bold text-yellow-600" id="cnt-late"><?= $late ?></p><p class="text-xs text-yellow-500">Late</p></div>
    <div class="bg-blue-50 rounded-lg p-3 text-center"><p class="text-xl font-bold text-blue-600" id="cnt-leave"><?= $leave ?></p><p class="text-xs text-blue-500">Leave</p></div>
    <div class="bg-orange-50 rounded-lg p-3 text-center"><p class="text-xl font-bold text-orange-600" id="cnt-half_day"><?= $halfday ?></p><p class="text-xs text-orange-500">Half Day</p></div>
</div>

<!-- Print Header -->
<div class="hidden print:block text-center mb-4">
    <h1 class="text-lg font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm">Staff Attendance — <?= formatDate($date) ?></p>
</div>

<form method="POST">
    <?= csrfField() ?>
    <input type="hidden" name="date" value="<?= $date ?>">
    <input type="hidden" name="save_attendance" value="1">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-500 px-4 py-3">Staff Member</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">P</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">A</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">Late</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">Leave</th>
                    <th class="text-center text-xs font-semibold text-gray-500 px-2 py-3 no-print">½ Day</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-4 py-3 print:hidden">Status</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-3 py-3 no-print">Check In</th>
                    <th class="text-left text-xs font-semibold text-gray-500 px-3 py-3 no-print">Note</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="att-table">
                <?php foreach ($staffList as $s):
                    $sid    = $s['staff_id'];
                    $status = $s['status'] ?? 'present';
                ?>
                <tr class="hover:bg-gray-50 att-row" data-status="<?= $status ?>">
                    <td class="px-4 py-2.5">
                        <p class="font-medium text-gray-800"><?= htmlspecialchars($s['name']) ?></p>
                        <p class="text-xs text-gray-400"><?= htmlspecialchars($s['employee_code']) ?> · <?= htmlspecialchars($s['designation'] ?? '') ?></p>
                    </td>
                    <?php foreach (['present','absent','late','leave','half_day'] as $opt): ?>
                    <td class="px-2 py-2.5 text-center no-print">
                        <input type="radio" name="status[<?= $sid ?>]" value="<?= $opt ?>"
                               <?= $status === $opt ? 'checked' : '' ?>
                               onchange="updateRow(this)"
                               class="w-4 h-4">
                    </td>
                    <?php endforeach; ?>
                    <!-- Print status -->
                    <td class="px-4 py-2.5 print:table-cell hidden">
                        <?php $sc=['present'=>'text-green-700','absent'=>'text-red-600','late'=>'text-yellow-600','leave'=>'text-blue-600','half_day'=>'text-orange-600']; ?>
                        <span class="text-xs font-medium <?= $sc[$status] ?>"><?= ucfirst(str_replace('_',' ',$status)) ?></span>
                    </td>
                    <td class="px-3 py-2.5 no-print">
                        <input type="time" name="check_in[<?= $sid ?>]"
                               value="<?= htmlspecialchars($s['check_in_time'] ?? '') ?>"
                               class="px-2 py-1 border border-gray-200 rounded text-xs focus:outline-none focus:border-blue-400 w-24">
                    </td>
                    <td class="px-3 py-2.5 no-print">
                        <input type="text" name="note[<?= $sid ?>]"
                               value="<?= htmlspecialchars($s['note'] ?? '') ?>"
                               placeholder="optional"
                               class="w-full px-2 py-1 border border-gray-200 rounded text-xs focus:outline-none focus:border-blue-400">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex items-center gap-3 no-print">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
            Save Attendance
        </button>
        <a href="<?= BASE_URL ?>/attendance/staff" class="text-sm text-gray-500 hover:text-gray-700">Reset</a>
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
    radio.closest('tr').dataset.status = radio.value;
    updateCounts();
}
function updateCounts() {
    const counts = {present:0,absent:0,late:0,leave:0,half_day:0};
    document.querySelectorAll('.att-row').forEach(r => { if(counts[r.dataset.status]!==undefined) counts[r.dataset.status]++; });
    Object.keys(counts).forEach(k => { const el=document.getElementById('cnt-'+k); if(el) el.textContent=counts[k]; });
}
updateCounts();
</script>
