<!-- Staff Profile -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/staff/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Staff Profile</h2>
    <?php if (Auth::can('staff.edit')): ?>
    <a href="<?= BASE_URL ?>/staff/edit/<?= $staff['id'] ?>"
       class="ml-auto bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">Edit Profile</a>
        <?php if (Auth::can('payroll.view')): ?>
        <a href="<?= BASE_URL ?>/payroll/components/<?= $staff['id'] ?>"
           class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">Salary</a>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
        <div class="w-24 h-24 rounded-full bg-blue-100 mx-auto mb-4 flex items-center justify-center overflow-hidden">
            <?php if ($staff['photo']): ?>
            <img src="<?= BASE_URL ?>/storage/uploads/<?= htmlspecialchars($staff['photo']) ?>" class="w-24 h-24 object-cover">
            <?php else: ?>
            <span class="text-3xl font-bold text-blue-600"><?= strtoupper(substr($staff['name'], 0, 1)) ?></span>
            <?php endif; ?>
        </div>
        <h3 class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($staff['name']) ?></h3>
        <p class="text-gray-500 text-sm"><?= htmlspecialchars($staff['designation'] ?? '') ?></p>
        <p class="text-xs text-gray-400"><?= htmlspecialchars($staff['department'] ?? '') ?></p>
        <div class="mt-3">
            <?php
            $sc = ['active' => 'bg-green-100 text-green-700', 'inactive' => 'bg-gray-100 text-gray-500',
                   'terminated' => 'bg-red-100 text-red-700', 'resigned' => 'bg-yellow-100 text-yellow-700'];
            ?>
            <span class="px-3 py-1 rounded-full text-xs font-medium <?= $sc[$staff['status']] ?? 'bg-gray-100' ?>">
                <?= ucfirst($staff['status']) ?>
            </span>
        </div>
        <div class="mt-4 pt-4 border-t border-gray-100 text-left space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Employee Code</span>
                <span class="font-mono font-medium text-gray-700"><?= htmlspecialchars($staff['employee_code'] ?? '-') ?></span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Basic Salary</span>
                <span class="font-medium text-gray-700"><?= formatCurrency($staff['basic_salary']) ?></span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Joined</span>
                <span class="text-gray-700"><?= formatDate($staff['joining_date']) ?></span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Employment</span>
                <span class="text-gray-700"><?= ucwords(str_replace('_', ' ', $staff['employment_type'])) ?></span>
            </div>
        </div>
    </div>

    <!-- Details -->
    <div class="lg:col-span-2 space-y-5">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-semibold text-gray-800 mb-4">Personal Details</h4>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <?php $details = [
                    'CNIC' => $staff['cnic'], 'Mobile' => $staff['mobile'],
                    'Email' => $staff['email'], 'Gender' => ucfirst($staff['gender'] ?? ''),
                    'Date of Birth' => formatDate($staff['date_of_birth']),
                    'Religion' => $staff['religion'], 'Qualification' => $staff['qualification'],
                    'Father Name' => $staff['father_name'],
                ]; ?>
                <?php foreach ($details as $label => $value): ?>
                <div>
                    <p class="text-gray-400 text-xs"><?= $label ?></p>
                    <p class="font-medium text-gray-700"><?= htmlspecialchars($value ?: '-') ?></p>
                </div>
                <?php endforeach; ?>
                <?php if ($staff['address']): ?>
                <div class="col-span-2">
                    <p class="text-gray-400 text-xs">Address</p>
                    <p class="font-medium text-gray-700"><?= htmlspecialchars($staff['address']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Assignments -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h4 class="font-semibold text-gray-800">Teaching Assignments</h4>
                <?php if (Auth::can('staff.edit')): ?>
                <a href="<?= BASE_URL ?>/staff/assign/<?= $staff['id'] ?>"
                   class="text-xs px-3 py-1.5 bg-purple-50 text-purple-700 hover:bg-purple-100 rounded-lg font-medium">
                    Manage Assignments
                </a>
                <?php endif; ?>
            </div>
            <?php if (empty($assignments)): ?>
            <p class="text-sm text-gray-400 text-center py-4">No teaching assignments yet.</p>
            <?php else: ?>
            <div class="space-y-2">
                <?php foreach ($assignments as $a): ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg text-sm">
                    <div>
                        <span class="font-medium text-gray-800"><?= htmlspecialchars($a['class_name']) ?></span>
                        <?php if ($a['section_name']): ?><span class="text-gray-500"> — <?= htmlspecialchars($a['section_name']) ?></span><?php endif; ?>
                        <span class="text-gray-400 mx-2">|</span>
                        <span class="text-blue-600"><?= htmlspecialchars($a['subject_name']) ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if ($a['is_class_teacher']): ?>
                        <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded-full">Class Teacher</span>
                        <?php endif; ?>
                        <span class="text-xs text-gray-400"><?= htmlspecialchars($a['session_name']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
