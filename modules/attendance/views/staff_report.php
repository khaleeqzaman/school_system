<!-- Staff Attendance Monthly Report -->
<?php $monthNames = ['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>

<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/attendance/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Staff Attendance Report</h2>
        <p class="text-sm text-gray-500">Monthly summary for all staff</p>
    </div>
    <?php if (!empty($summary)): ?>
    <button onclick="window.print()" class="ml-auto border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">Print</button>
    <?php endif; ?>
</div>

<!-- Filter -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 flex items-end gap-4 no-print">
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1.5">Month</label>
        <select name="month" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <?php foreach ($monthNames as $i => $m): if(!$i) continue; ?>
            <option value="<?= $i ?>" <?= $month==$i ? 'selected':'' ?>><?= $m ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium text-gray-500 mb-1.5">Year</label>
        <select name="year" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <?php for ($y=(int)date('Y')-2; $y<=(int)date('Y')+1; $y++): ?>
            <option value="<?= $y ?>" <?= $year==$y ? 'selected':'' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">View</button>
</form>

<!-- Print Header -->
<div class="hidden print:block text-center mb-5">
    <h1 class="text-lg font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm font-semibold">Staff Attendance Report — <?= $monthNames[$month] ?> <?= $year ?></p>
</div>

<?php if (empty($summary)): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
    <p class="text-yellow-700 text-sm">No staff attendance data for <?= $monthNames[$month] ?> <?= $year ?>.</p>
</div>
<?php else: ?>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-4 py-3 bg-gray-50 border-b border-gray-100">
        <span class="font-semibold text-gray-800"><?= $monthNames[$month] ?> <?= $year ?></span>
        <span class="text-sm text-gray-400 ml-3"><?= count($summary) ?> staff members</span>
    </div>
    <table class="w-full text-sm">
        <thead class="border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Staff Member</th>
                <th class="text-center text-xs font-semibold text-green-600 uppercase px-3 py-3">Present</th>
                <th class="text-center text-xs font-semibold text-red-500 uppercase px-3 py-3">Absent</th>
                <th class="text-center text-xs font-semibold text-yellow-600 uppercase px-3 py-3">Late</th>
                <th class="text-center text-xs font-semibold text-blue-500 uppercase px-3 py-3">Leave</th>
                <th class="text-center text-xs font-semibold text-orange-500 uppercase px-3 py-3">½ Day</th>
                <th class="text-center text-xs font-semibold text-gray-500 uppercase px-3 py-3">Total Marked</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($summary as $r): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2.5">
                    <p class="font-medium text-gray-800"><?= htmlspecialchars($r['name']) ?></p>
                    <p class="text-xs text-gray-400"><?= htmlspecialchars($r['employee_code']) ?> · <?= htmlspecialchars($r['designation'] ?? '') ?></p>
                </td>
                <td class="px-3 py-2.5 text-center font-semibold text-green-700"><?= $r['present_days'] ?></td>
                <td class="px-3 py-2.5 text-center font-semibold text-red-600"><?= $r['absent_days'] ?></td>
                <td class="px-3 py-2.5 text-center text-yellow-600"><?= $r['late_days'] ?></td>
                <td class="px-3 py-2.5 text-center text-blue-500"><?= $r['leave_days'] ?></td>
                <td class="px-3 py-2.5 text-center text-orange-500"><?= $r['half_days'] ?></td>
                <td class="px-3 py-2.5 text-center text-gray-500"><?= $r['total_marked'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
