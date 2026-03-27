<!-- Pre-School Student Profile -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/students/preList" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Pre-School Student Profile</h2>
    <?php if (Auth::can('students.edit')): ?>
    <a href="<?= BASE_URL ?>/students/editPre/<?= $student['id'] ?>"
       class="ml-auto bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">Edit</a>
    <?php endif; ?>
</div>

<div class="max-w-2xl bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <div class="flex items-start gap-5 mb-6 pb-6 border-b border-gray-100">
        <div class="w-16 h-16 rounded-full bg-yellow-100 flex items-center justify-center text-2xl font-bold text-yellow-600 flex-shrink-0">
            <?= strtoupper(substr($student['name'], 0, 1)) ?>
        </div>
        <div>
            <h3 class="font-bold text-gray-800 text-xl"><?= htmlspecialchars($student['name']) ?></h3>
            <p class="text-gray-500"><?= htmlspecialchars($student['father_name']) ?></p>
            <div class="flex items-center gap-3 mt-2 text-sm">
                <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium">
                    <?= htmlspecialchars($student['class_name']) ?>
                </span>
                <?php if ($student['section_name']): ?>
                <span class="text-gray-400">Section <?= htmlspecialchars($student['section_name']) ?></span>
                <?php endif; ?>
                <span class="text-gray-400">Roll No: <strong><?= $student['roll_no'] ?></strong></span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 text-sm">
        <?php $fields = [
            'Father Name'      => $student['father_name'],
            'Mother Name'      => $student['mother_name'] ?? '',
            'Date of Birth'    => formatDate($student['date_of_birth']),
            'Place of Birth'   => $student['place_of_birth'],
            'Caste'            => $student['caste'],
            'Religion'         => $student['religion'],
            'Student B-Form'   => $student['b_form_no'],
            'Father CNIC'      => $student['father_cnic'],
            'Previous School'  => $student['previous_school'],
            'Date of Admission'=> formatDate($student['admission_date']),
            'Session'          => $student['session_name'],
        ]; ?>
        <?php foreach ($fields as $label => $value): ?>
        <div>
            <p class="text-gray-400 text-xs"><?= $label ?></p>
            <p class="font-medium text-gray-700"><?= htmlspecialchars($value ?: '—') ?></p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between">
        <div>
            <p class="text-xs text-gray-400">Status</p>
            <?php $sc = ['active' => 'bg-green-100 text-green-700', 'promoted' => 'bg-blue-100 text-blue-700', 'left' => 'bg-red-100 text-red-700']; ?>
            <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$student['status']] ?? 'bg-gray-100' ?>">
                <?= ucfirst($student['status']) ?>
            </span>
        </div>
        <p class="text-xs text-gray-400">No GR number — Pre-school student</p>
    </div>
</div>
