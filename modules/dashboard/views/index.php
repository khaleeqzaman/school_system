<!-- Dashboard -->
<?php $today = date('Y-m-d'); ?>

<!-- Row 1: Stat Cards -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <a href="<?= BASE_URL ?>/students/index" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Students</p>
                <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['total_students']) ?></p>
                <p class="text-xs text-gray-400 mt-1">+<?= number_format($stats['pre_students']) ?> Nursery/KG</p>
            </div>
            <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>
    </a>
    <a href="<?= BASE_URL ?>/staff/index" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Staff</p>
                <p class="text-3xl font-bold text-gray-800 mt-1"><?= number_format($stats['total_staff']) ?></p>
                <p class="text-xs text-gray-400 mt-1">Active employees</p>
            </div>
            <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
    </a>
    <a href="<?= BASE_URL ?>/fees/index" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Collected</p>
                <p class="text-3xl font-bold text-gray-800 mt-1"><?= formatCurrency($stats['fee_collected_month']) ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= date('F') ?> collection</p>
            </div>
            <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>
    </a>
    <a href="<?= BASE_URL ?>/fees/outstanding" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-medium text-gray-400 uppercase tracking-wide">Pending</p>
                <p class="text-3xl font-bold text-red-600 mt-1"><?= formatCurrency($stats['fee_pending']) ?></p>
                <p class="text-xs text-gray-400 mt-1"><?= $stats['fee_pct'] ?>% collected</p>
            </div>
            <div class="w-11 h-11 bg-red-50 rounded-xl flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
        </div>
    </a>
</div>

<!-- Row 2: Attendance + Fee Progress -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
    <!-- Student Attendance Today -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-gray-800 text-sm">Student Attendance Today</h3>
            <a href="<?= BASE_URL ?>/attendance/students" class="text-xs text-blue-600 hover:underline">Mark →</a>
        </div>
        <?php if (!empty($todayAtt) && $todayAtt['marked'] > 0): ?>
        <div class="grid grid-cols-4 gap-2 mb-2">
            <?php foreach ([['Present',$todayAtt['present'],'text-green-600','bg-green-50'],['Absent',$todayAtt['absent'],'text-red-600','bg-red-50'],['Late',$todayAtt['late'],'text-yellow-600','bg-yellow-50'],['Leave',$todayAtt['on_leave'],'text-blue-600','bg-blue-50']] as $a): ?>
            <div class="<?= $a[3] ?> rounded-lg p-2 text-center">
                <p class="text-lg font-bold <?= $a[2] ?>"><?= $a[1] ?></p>
                <p class="text-xs text-gray-400"><?= $a[0] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="text-xs text-gray-400"><?= $todayAtt['marked'] ?> records · <?= date('d F') ?></p>
        <?php else: ?>
        <div class="text-center py-5"><p class="text-gray-400 text-sm">Not marked yet</p><a href="<?= BASE_URL ?>/attendance/students" class="text-blue-600 text-xs hover:underline mt-1 inline-block">Mark now →</a></div>
        <?php endif; ?>
    </div>

    <!-- Staff Attendance Today -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-gray-800 text-sm">Staff Attendance Today</h3>
            <a href="<?= BASE_URL ?>/attendance/staff" class="text-xs text-blue-600 hover:underline">Mark →</a>
        </div>
        <?php if (!empty($staffAttToday) && $staffAttToday['marked'] > 0): ?>
        <div class="grid grid-cols-3 gap-2 mb-2">
            <?php foreach ([['Present',$staffAttToday['present'],'text-green-600','bg-green-50'],['Absent',$staffAttToday['absent'],'text-red-600','bg-red-50'],['Total',$staffAttToday['marked'],'text-gray-700','bg-gray-50']] as $a): ?>
            <div class="<?= $a[3] ?> rounded-lg p-2 text-center">
                <p class="text-lg font-bold <?= $a[2] ?>"><?= $a[1] ?></p>
                <p class="text-xs text-gray-400"><?= $a[0] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
        <p class="text-xs text-gray-400"><?= date('l, d F') ?></p>
        <?php else: ?>
        <div class="text-center py-5"><p class="text-gray-400 text-sm">Not marked yet</p><a href="<?= BASE_URL ?>/attendance/staff" class="text-blue-600 text-xs hover:underline mt-1 inline-block">Mark now →</a></div>
        <?php endif; ?>
    </div>

    <!-- Fee Progress -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-gray-800 text-sm">Session Fee Progress</h3>
            <a href="<?= BASE_URL ?>/fees/index" class="text-xs text-blue-600 hover:underline">Details →</a>
        </div>
        <?php if ($stats['fee_billed_total'] > 0): ?>
        <div class="mb-3">
            <div class="flex justify-between text-xs text-gray-500 mb-1"><span>Collected</span><span><?= $stats['fee_pct'] ?>%</span></div>
            <div class="w-full bg-gray-100 rounded-full h-2.5"><div class="bg-green-500 h-2.5 rounded-full" style="width:<?= min(100,$stats['fee_pct']) ?>%"></div></div>
        </div>
        <div class="space-y-1.5 text-sm">
            <div class="flex justify-between"><span class="text-gray-500">Billed</span><span class="font-medium"><?= formatCurrency($stats['fee_billed_total']) ?></span></div>
            <div class="flex justify-between"><span class="text-gray-500">Collected</span><span class="font-medium text-green-600"><?= formatCurrency($stats['fee_collected_total']) ?></span></div>
            <div class="flex justify-between border-t border-gray-100 pt-1.5"><span class="text-gray-500">Pending</span><span class="font-bold text-red-600"><?= formatCurrency($stats['fee_pending']) ?></span></div>
        </div>
        <?php else: ?>
        <div class="text-center py-5"><p class="text-gray-400 text-sm">No fee data yet</p><a href="<?= BASE_URL ?>/fees/structure" class="text-blue-600 text-xs hover:underline mt-1 inline-block">Setup fee structure →</a></div>
        <?php endif; ?>
    </div>
</div>

<!-- Row 3: Quick Actions + Recent Admissions + Activity -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 text-sm mb-3">Quick Actions</h3>
        <div class="space-y-1">
            <?php
            $actions = [
                ['perm'=>'students.create',  'url'=>'admissions/create',   'label'=>'New Admission',    'bg'=>'bg-blue-100',   'ic'=>'text-blue-600',   'path'=>'M12 4v16m8-8H4'],
                ['perm'=>'attendance.manage','url'=>'attendance/students',  'label'=>'Mark Attendance',  'bg'=>'bg-green-100',  'ic'=>'text-green-600',  'path'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                ['perm'=>'fees.collect',     'url'=>'fees/collect',         'label'=>'Collect Fee',      'bg'=>'bg-yellow-100', 'ic'=>'text-yellow-600', 'path'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['perm'=>'payroll.manage',   'url'=>'payroll/generate',     'label'=>'Generate Payroll', 'bg'=>'bg-purple-100', 'ic'=>'text-purple-600', 'path'=>'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15'],
                ['perm'=>'reports.view',     'url'=>'reports/index',        'label'=>'View Reports',     'bg'=>'bg-red-100',    'ic'=>'text-red-600',    'path'=>'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['perm'=>'settings.manage',  'url'=>'settings/index',       'label'=>'Settings',         'bg'=>'bg-gray-100',   'ic'=>'text-gray-600',   'path'=>'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            ];
            foreach ($actions as $a): if (!Auth::can($a['perm'])) continue; ?>
            <a href="<?= BASE_URL ?>/<?= $a['url'] ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-gray-50 group">
                <div class="w-8 h-8 <?= $a['bg'] ?> rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 <?= $a['ic'] ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $a['path'] ?>"/></svg>
                </div>
                <span class="text-sm font-medium text-gray-700"><?= $a['label'] ?></span>
                <svg class="w-3.5 h-3.5 text-gray-300 ml-auto group-hover:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Recent Admissions -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-3">
            <h3 class="font-semibold text-gray-800 text-sm">Recent Admissions</h3>
            <a href="<?= BASE_URL ?>/students/index" class="text-xs text-blue-600 hover:underline">All →</a>
        </div>
        <?php if (!empty($recentStudents)): ?>
        <div class="space-y-3">
            <?php foreach ($recentStudents as $s): ?>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-xs font-bold text-blue-600"><?= strtoupper(substr($s['name'],0,1)) ?></span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate"><?= htmlspecialchars($s['name']) ?></p>
                    <p class="text-xs text-gray-400"><?= htmlspecialchars($s['class_name']) ?> · <?= formatDate($s['admission_date']) ?></p>
                </div>
                <span class="text-xs font-mono text-blue-500 flex-shrink-0"><?= htmlspecialchars($s['gr_no']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-6 text-gray-400"><p class="text-sm">No admissions yet</p><?php if(Auth::can('students.create')): ?><a href="<?= BASE_URL ?>/admissions/create" class="text-blue-600 text-xs hover:underline mt-1 inline-block">Add first student →</a><?php endif; ?></div>
        <?php endif; ?>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 text-sm mb-3">Recent Activity</h3>
        <?php if (!empty($recentActivity)): ?>
        <div class="space-y-3">
            <?php $ac=['create'=>'bg-green-100 text-green-600','edit'=>'bg-blue-100 text-blue-600','delete'=>'bg-red-100 text-red-600','login'=>'bg-purple-100 text-purple-600'];
            foreach ($recentActivity as $act): $color=$ac[$act['action']]??'bg-gray-100 text-gray-500'; ?>
            <div class="flex items-start gap-2">
                <span class="px-1.5 py-0.5 rounded text-xs font-medium <?= $color ?> flex-shrink-0 mt-0.5"><?= ucfirst($act['action']) ?></span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs text-gray-700 truncate"><?= htmlspecialchars($act['description'] ?? ucfirst($act['module'])) ?></p>
                    <p class="text-xs text-gray-400"><?= htmlspecialchars($act['user_name']??'System') ?> · <?= date('d M H:i',strtotime($act['created_at'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-6"><p class="text-gray-400 text-sm">No activity yet</p></div>
        <?php endif; ?>
    </div>
</div>

<!-- Row 4: Class Breakdown -->
<?php if (!empty($classBreakdown)): ?>
<div class="mt-5 bg-white rounded-xl shadow-sm border border-gray-100 p-5">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-gray-800 text-sm">Students by Class</h3>
        <?php if ($activeSession): ?><span class="text-xs text-gray-400">Session: <?= htmlspecialchars($activeSession['name']) ?></span><?php endif; ?>
    </div>
    <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-11 gap-2">
        <?php foreach ($classBreakdown as $c): ?>
        <div class="bg-gray-50 rounded-lg p-2.5 text-center">
            <p class="text-lg font-bold text-gray-800"><?= $c['total'] ?></p>
            <p class="text-xs text-gray-400 truncate"><?= htmlspecialchars($c['class_name']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
