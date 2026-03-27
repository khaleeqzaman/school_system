<!-- Student Profile -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/students/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Student Profile</h2>
    <div class="ml-auto flex gap-2">
        <?php if (Auth::can('students.edit')): ?>
        <a href="<?= BASE_URL ?>/students/edit/<?= $student['id'] ?>"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">Edit</a>
        <a href="<?= BASE_URL ?>/students/tc/<?= $student['id'] ?>"
           class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">TC</a>
        <?php endif; ?>
        <a href="javascript:print()" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">Print</a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="text-center mb-5">
            <div class="w-20 h-20 rounded-full bg-blue-100 mx-auto flex items-center justify-center text-3xl font-bold text-blue-600 mb-3">
                <?= strtoupper(substr($student['name'], 0, 1)) ?>
            </div>
            <h3 class="font-bold text-gray-800 text-lg"><?= htmlspecialchars($student['name']) ?></h3>
            <p class="text-gray-500 text-sm"><?= htmlspecialchars($student['father_name']) ?></p>
        </div>

        <!-- GR Badge -->
        <div class="bg-blue-50 rounded-xl p-4 text-center mb-4">
            <p class="text-xs text-blue-500 font-medium uppercase tracking-wide mb-1">GR Number</p>
            <p class="text-2xl font-bold text-blue-700 font-mono"><?= htmlspecialchars($student['gr_no']) ?></p>
        </div>

        <div class="space-y-2.5 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-400">Current Class</span>
                <span class="font-medium text-gray-700"><?= htmlspecialchars($student['class_name'] ?? '—') ?>
                    <?php if ($student['section_name']): ?> - <?= htmlspecialchars($student['section_name']) ?><?php endif; ?>
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Roll No.</span>
                <span class="font-medium text-gray-700"><?= htmlspecialchars($student['roll_no'] ?? '—') ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Admitted</span>
                <span class="font-medium text-gray-700"><?= formatDate($student['admission_date']) ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Status</span>
                <?php
                $sc = ['active' => 'bg-green-100 text-green-700', 'left' => 'bg-red-100 text-red-700',
                       'promoted' => 'bg-blue-100 text-blue-700', 'tc_issued' => 'bg-yellow-100 text-yellow-700'];
                ?>
                <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$student['status']] ?? 'bg-gray-100' ?>">
                    <?= ucfirst(str_replace('_', ' ', $student['status'])) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- Right Details -->
    <div class="lg:col-span-2 space-y-5">
        <!-- Personal Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-semibold text-gray-800 mb-4">Personal Details</h4>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <?php $fields = [
                    'Father Name'     => $student['father_name'],
                    'Mother Name'     => $student['mother_name'] ?? '',
                    'Date of Birth'   => formatDate($student['date_of_birth']),
                    'Place of Birth'  => $student['place_of_birth'],
                    'Caste'           => $student['caste'],
                    'Religion'        => $student['religion'],
                    'Student B-Form'  => $student['b_form_no'],
                    'Father CNIC'     => $student['father_cnic'],
                    'Previous School' => $student['previous_school'],
                    'Previous GR No.' => $student['previous_gr_no'],
                ]; ?>
                <?php foreach ($fields as $label => $value): ?>
                <div>
                    <p class="text-gray-400 text-xs"><?= $label ?></p>
                    <p class="font-medium text-gray-700"><?= htmlspecialchars($value ?: '—') ?></p>
                </div>
                <?php endforeach; ?>
                <?php if ($student['reason_of_leaving']): ?>
                <div class="col-span-2">
                    <p class="text-gray-400 text-xs">Reason of Leaving Previous School</p>
                    <p class="font-medium text-gray-700"><?= htmlspecialchars($student['reason_of_leaving']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Class History -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h4 class="font-semibold text-gray-800 mb-4">Class History</h4>
            <?php if (empty($history)): ?>
            <p class="text-sm text-gray-400">No history records.</p>
            <?php else: ?>
            <div class="space-y-2">
                <?php foreach ($history as $h): ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg text-sm">
                    <div>
                        <span class="font-medium text-gray-800"><?= htmlspecialchars($h['class_name']) ?></span>
                        <?php if ($h['section_name']): ?> - <?= htmlspecialchars($h['section_name']) ?><?php endif; ?>
                        <span class="text-gray-400 ml-2 text-xs">Roll: <?= $h['roll_no'] ?></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-gray-500"><?= htmlspecialchars($h['session_name']) ?></span>
                        <?php
                        $hsc = ['active' => 'bg-green-100 text-green-700', 'promoted' => 'bg-blue-100 text-blue-700',
                                'left' => 'bg-red-100 text-red-700', 'repeated' => 'bg-yellow-100 text-yellow-700'];
                        ?>
                        <span class="px-2 py-0.5 rounded-full text-xs <?= $hsc[$h['status']] ?? 'bg-gray-100' ?>">
                            <?= ucfirst($h['status']) ?>
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
