<!-- Student Attendance Monthly Report -->
<?php $monthNames = ['','January','February','March','April','May','June','July','August','September','October','November','December']; ?>

<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/attendance/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Student Attendance Report</h2>
        <p class="text-sm text-gray-500">Monthly class-wise summary</p>
    </div>
    <?php if (!empty($summary)): ?>
    <button onclick="window.print()" class="ml-auto border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg no-print">Print</button>
    <?php endif; ?>
</div>

<!-- Filter -->
<form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 no-print">
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Session</label>
            <select name="session_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php foreach ($sessions as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $sessionId == $s['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' ✓' : '' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Class</label>
            <select name="class_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <option value="">— Select —</option>
                <?php foreach ($classes as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $classId == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Month</label>
            <select name="month" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php foreach ($monthNames as $i => $m): if(!$i) continue; ?>
                <option value="<?= $i ?>" <?= $month==$i ? 'selected' : '' ?>><?= $m ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-500 mb-1.5">Year</label>
            <select name="year" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php for ($y=(int)date('Y')-2; $y<=(int)date('Y')+1; $y++): ?>
                <option value="<?= $y ?>" <?= $year==$y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-lg text-sm">View Report</button>
        </div>
    </div>
</form>

<?php if ($classId && empty($summary)): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-5 text-center">
    <p class="text-yellow-700 text-sm">No attendance data found for this class in <?= $monthNames[$month] ?> <?= $year ?>.</p>
</div>

<?php elseif (!empty($summary)): ?>

<!-- Print Header -->
<div class="hidden print:block text-center mb-5">
    <h1 class="text-lg font-bold"><?= htmlspecialchars(setting('school_name')) ?></h1>
    <p class="text-sm font-semibold">Attendance Report — <?= htmlspecialchars($currentClass['name'] ?? '') ?></p>
    <p class="text-sm"><?= $monthNames[$month] ?> <?= $year ?> · Working Days: <?= $workingDays ?></p>
</div>

<!-- Summary Cards -->
<?php
$totalStudents = count($summary);
$fullPresent   = count(array_filter($summary, fn($r) => $r['absent_days'] == 0 && $r['total_marked'] > 0));
?>
<div class="grid grid-cols-3 gap-4 mb-5 no-print">
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-gray-800"><?= $totalStudents ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Total Students</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-blue-700"><?= $workingDays ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Working Days</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-4 text-center">
        <p class="text-2xl font-bold text-green-700"><?= $fullPresent ?></p>
        <p class="text-xs text-gray-400 mt-0.5">Full Attendance</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
        <span class="font-semibold text-gray-800"><?= htmlspecialchars($currentClass['name'] ?? '') ?> — <?= $monthNames[$month] ?> <?= $year ?></span>
        <span class="text-sm text-gray-400">Working Days: <strong><?= $workingDays ?></strong></span>
    </div>
    <table class="w-full text-sm">
        <thead class="border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Roll</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Student</th>
                <th class="text-center text-xs font-semibold text-green-600 uppercase px-3 py-3">Present</th>
                <th class="text-center text-xs font-semibold text-red-500 uppercase px-3 py-3">Absent</th>
                <th class="text-center text-xs font-semibold text-yellow-600 uppercase px-3 py-3">Late</th>
                <th class="text-center text-xs font-semibold text-blue-500 uppercase px-3 py-3">Leave</th>
                <th class="text-center text-xs font-semibold text-gray-500 uppercase px-3 py-3">%</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($summary as $r):
                $pct = $workingDays > 0 ? round($r['present_days'] / $workingDays * 100) : 0;
                $pctColor = $pct >= 75 ? 'text-green-600' : ($pct >= 50 ? 'text-yellow-600' : 'text-red-600');
            ?>
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2.5 text-gray-400 text-xs"><?= $r['roll_no'] ?? '—' ?></td>
                <td class="px-4 py-2.5">
                    <p class="font-medium text-gray-800"><?= htmlspecialchars($r['name']) ?></p>
                    <p class="text-xs text-gray-400 font-mono"><?= htmlspecialchars($r['gr_no'] ?? '') ?></p>
                </td>
                <td class="px-3 py-2.5 text-center font-semibold text-green-700"><?= $r['present_days'] ?></td>
                <td class="px-3 py-2.5 text-center font-semibold text-red-600"><?= $r['absent_days'] ?></td>
                <td class="px-3 py-2.5 text-center text-yellow-600"><?= $r['late_days'] ?></td>
                <td class="px-3 py-2.5 text-center text-blue-500"><?= $r['leave_days'] ?></td>
                <td class="px-3 py-2.5 text-center">
                    <span class="font-bold text-sm <?= $pctColor ?>"><?= $pct ?>%</span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
