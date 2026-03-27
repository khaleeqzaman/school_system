<!-- Staff Form -->
<?php $isEdit = isset($staff); ?>
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="<?= BASE_URL ?>/staff/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800"><?= $isEdit ? 'Edit Staff Member' : 'Add Staff Member' ?></h2>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-5">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <?= csrfField() ?>

        <!-- Personal Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Personal Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? $staff['name'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Father Name</label>
                    <input type="text" name="father_name" value="<?= htmlspecialchars($_POST['father_name'] ?? $staff['father_name'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">CNIC No.</label>
                    <input type="text" name="cnic" value="<?= htmlspecialchars($_POST['cnic'] ?? $staff['cnic'] ?? '') ?>"
                           placeholder="XXXXX-XXXXXXX-X"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="<?= htmlspecialchars($_POST['date_of_birth'] ?? $staff['date_of_birth'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Gender</label>
                    <select name="gender" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select —</option>
                        <?php foreach (['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $v => $l): ?>
                        <option value="<?= $v ?>" <?= ($_POST['gender'] ?? $staff['gender'] ?? '') === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Religion</label>
                    <input type="text" name="religion" value="<?= htmlspecialchars($_POST['religion'] ?? $staff['religion'] ?? '') ?>"
                           placeholder="e.g. Islam"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Mobile</label>
                    <input type="text" name="mobile" value="<?= htmlspecialchars($_POST['mobile'] ?? $staff['mobile'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $staff['email'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
                    <textarea name="address" rows="2"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"><?= htmlspecialchars($_POST['address'] ?? $staff['address'] ?? '') ?></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Photo</label>
                    <?php if ($isEdit && !empty($staff['photo'])): ?>
                    <div class="mb-2">
                        <img src="<?= BASE_URL ?>/storage/uploads/<?= htmlspecialchars($staff['photo']) ?>"
                             class="w-16 h-16 object-cover rounded-lg border border-gray-200">
                    </div>
                    <?php endif; ?>
                    <input type="file" name="photo" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG max 2MB</p>
                </div>
            </div>
        </div>

        <!-- Employment Info -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-100">Employment Details</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Designation <span class="text-red-500">*</span></label>
                    <input type="text" name="designation" value="<?= htmlspecialchars($_POST['designation'] ?? $staff['designation'] ?? '') ?>"
                           placeholder="e.g. Teacher, Principal, Clerk"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Department</label>
                    <input type="text" name="department" value="<?= htmlspecialchars($_POST['department'] ?? $staff['department'] ?? '') ?>"
                           placeholder="e.g. Teaching, Administration"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Qualification</label>
                    <input type="text" name="qualification" value="<?= htmlspecialchars($_POST['qualification'] ?? $staff['qualification'] ?? '') ?>"
                           placeholder="e.g. B.Ed, M.A, BA"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Joining Date <span class="text-red-500">*</span></label>
                    <input type="date" name="joining_date" value="<?= htmlspecialchars($_POST['joining_date'] ?? $staff['joining_date'] ?? '') ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Employment Type</label>
                    <select name="employment_type" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <?php foreach (['permanent' => 'Permanent', 'contract' => 'Contract', 'part_time' => 'Part Time'] as $v => $l): ?>
                        <option value="<?= $v ?>" <?= ($_POST['employment_type'] ?? $staff['employment_type'] ?? 'permanent') === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Basic Salary (<?= setting('currency_symbol', 'Rs.') ?>)</label>
                    <input type="number" name="basic_salary" min="0" step="0.01"
                           value="<?= htmlspecialchars($_POST['basic_salary'] ?? $staff['basic_salary'] ?? 0) ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                    <select name="status" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <?php foreach (['active' => 'Active', 'inactive' => 'Inactive', 'terminated' => 'Terminated', 'resigned' => 'Resigned'] as $v => $l): ?>
                        <option value="<?= $v ?>" <?= ($_POST['status'] ?? $staff['status'] ?? 'active') === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Notes</label>
                    <textarea name="notes" rows="2"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"><?= htmlspecialchars($_POST['notes'] ?? $staff['notes'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
                <?= $isEdit ? 'Update Staff' : 'Add Staff Member' ?>
            </button>
            <a href="<?= BASE_URL ?>/staff/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>
