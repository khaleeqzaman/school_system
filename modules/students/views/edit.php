<!-- Edit GR Student -->
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="<?= BASE_URL ?>/students/profile/<?= $student['id'] ?>" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Edit Student</h2>
            <p class="text-sm text-gray-500">GR No: <span class="font-mono font-semibold text-blue-600"><?= htmlspecialchars($student['gr_no']) ?></span></p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-5">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?= csrfField() ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Student Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? $student['name']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Father Name <span class="text-red-500">*</span></label>
                <input type="text" name="father_name" value="<?= htmlspecialchars($_POST['father_name'] ?? $student['father_name']) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mother's Name</label>
                <input type="text" name="mother_name" value="<?= htmlspecialchars($_POST['mother_name'] ?? $student['mother_name'] ?? '') ?>"
                       placeholder="Mother's full name"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Date of Birth</label>
                <input type="date" name="date_of_birth" value="<?= htmlspecialchars($_POST['date_of_birth'] ?? $student['date_of_birth'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Place of Birth</label>
                <input type="text" name="place_of_birth" value="<?= htmlspecialchars($_POST['place_of_birth'] ?? $student['place_of_birth'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Caste</label>
                <input type="text" name="caste" value="<?= htmlspecialchars($_POST['caste'] ?? $student['caste'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Religion</label>
                <input type="text" name="religion" value="<?= htmlspecialchars($_POST['religion'] ?? $student['religion'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Student B-Form No.</label>
                <input type="text" name="b_form_no" value="<?= htmlspecialchars($_POST['b_form_no'] ?? $student['b_form_no'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Father CNIC</label>
                <input type="text" name="father_cnic" value="<?= htmlspecialchars($_POST['father_cnic'] ?? $student['father_cnic'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Previous School</label>
                <input type="text" name="previous_school" value="<?= htmlspecialchars($_POST['previous_school'] ?? $student['previous_school'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Previous GR No.</label>
                <input type="text" name="previous_gr_no" value="<?= htmlspecialchars($_POST['previous_gr_no'] ?? $student['previous_gr_no'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Admission Date</label>
                <input type="date" name="admission_date" value="<?= htmlspecialchars($_POST['admission_date'] ?? $student['admission_date'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <?php foreach (['active' => 'Active', 'left' => 'Left', 'tc_issued' => 'TC Issued', 'promoted' => 'Promoted', 'passed_out' => 'Passed Out'] as $v => $l): ?>
                    <option value="<?= $v ?>" <?= ($_POST['status'] ?? $student['status']) === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Reason of Leaving Previous School</label>
                <input type="text" name="reason_of_leaving" value="<?= htmlspecialchars($_POST['reason_of_leaving'] ?? $student['reason_of_leaving'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
        </div>

        <div class="flex gap-3 pt-2 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">Update Student</button>
            <a href="<?= BASE_URL ?>/students/profile/<?= $student['id'] ?>" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>
