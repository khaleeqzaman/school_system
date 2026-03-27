<?php
// modules/admissions/views/_form_fields.php
// Shared fields for both pre_form.php and gr_form.php
// Variables expected: $classes, $activeSession, $errors, $isGR (bool)
?>

<!-- Class, Section, Roll No -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Class <span class="text-red-500">*</span></label>
        <select name="class_id" id="class_select" required
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            <option value="">— Select Class —</option>
            <?php foreach ($classes as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($_POST['class_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['name']) ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Section</label>
        <select name="section_id" id="section_select"
                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            <option value="">— No Section —</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Roll No.</label>
        <input type="text" id="roll_no_display" readonly placeholder="Auto-assigned"
               class="w-full px-4 py-2.5 border border-gray-200 bg-gray-50 rounded-lg text-sm text-gray-500 cursor-not-allowed">
        <p class="text-xs text-gray-400 mt-1">Automatically assigned next number</p>
    </div>
</div>

<!-- Name, Father Name -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Student Full Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
               placeholder="Enter student's full name"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Father's Name <span class="text-red-500">*</span></label>
        <input type="text" name="father_name" value="<?= htmlspecialchars($_POST['father_name'] ?? '') ?>"
               placeholder="Enter father's full name"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
    </div>
</div>

<!-- Mother Name -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Mother's Name</label>
        <input type="text" name="mother_name" value="<?= htmlspecialchars($_POST['mother_name'] ?? '') ?>"
               placeholder="Enter mother's full name"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Date of Admission <span class="text-red-500">*</span></label>
        <input type="date" name="admission_date"
               value="<?= htmlspecialchars($_POST['admission_date'] ?? date('Y-m-d')) ?>"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100" required>
    </div>
</div>

<!-- DOB, Place of Birth -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Date of Birth</label>
        <input type="date" name="date_of_birth" value="<?= htmlspecialchars($_POST['date_of_birth'] ?? '') ?>"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Place of Birth</label>
        <input type="text" name="place_of_birth" value="<?= htmlspecialchars($_POST['place_of_birth'] ?? '') ?>"
               placeholder="City / Village / District"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
    </div>
</div>

<!-- Caste, Religion -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Caste</label>
        <input type="text" name="caste" value="<?= htmlspecialchars($_POST['caste'] ?? '') ?>"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Religion</label>
        <input type="text" name="religion" value="<?= htmlspecialchars($_POST['religion'] ?? 'Islam') ?>"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
    </div>
</div>

<!-- B-Form, Father CNIC -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Student B-Form No.</label>
        <input type="text" name="b_form_no" value="<?= htmlspecialchars($_POST['b_form_no'] ?? '') ?>"
               placeholder="XXXXX-XXXXXXX-X"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Father's CNIC No.</label>
        <input type="text" name="father_cnic" value="<?= htmlspecialchars($_POST['father_cnic'] ?? '') ?>"
               placeholder="XXXXX-XXXXXXX-X"
               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
    </div>
</div>

<!-- Previous School -->
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1.5">From Which School <span class="text-gray-400 text-xs">(if applicable)</span></label>
    <input type="text" name="previous_school" value="<?= htmlspecialchars($_POST['previous_school'] ?? '') ?>"
           placeholder="Name of previous school"
           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
</div>
