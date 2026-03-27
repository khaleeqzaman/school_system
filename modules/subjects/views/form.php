<!-- Subject Form -->
<?php $isEdit = isset($subject); ?>
<div class="max-w-lg">
    <div class="flex items-center gap-3 mb-6">
        <a href="<?= BASE_URL ?>/subjects/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800"><?= $isEdit ? 'Edit Subject' : 'Add Subject' ?></h2>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-5">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?= csrfField() ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Subject Name <span class="text-red-500">*</span></label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($_POST['name'] ?? $subject['name'] ?? '') ?>"
                   placeholder="e.g. Mathematics, English, Urdu"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                   required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Subject Code</label>
                <input type="text" name="code"
                       value="<?= htmlspecialchars($_POST['code'] ?? $subject['code'] ?? '') ?>"
                       placeholder="e.g. MATH, ENG"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Display Order</label>
                <input type="number" name="order_sequence" min="0"
                       value="<?= htmlspecialchars($_POST['order_sequence'] ?? $subject['order_sequence'] ?? 0) ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Class <span class="text-red-500">*</span></label>
            <select name="class_id"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    required>
                <option value="">— Select Class —</option>
                <?php
                $selectedClassId = $_POST['class_id'] ?? $subject['class_id'] ?? $preselectedClassId ?? 0;
                foreach ($classes as $c):
                ?>
                <option value="<?= $c['id'] ?>" <?= $selectedClassId == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_optional" id="is_optional" value="1"
                   <?= (isset($_POST['is_optional']) || ($subject['is_optional'] ?? 0)) ? 'checked' : '' ?>
                   class="w-4 h-4 rounded border-gray-300 text-blue-600">
            <label for="is_optional" class="text-sm text-gray-700">Optional subject</label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
                <?= $isEdit ? 'Update Subject' : 'Add Subject' ?>
            </button>
            <a href="<?= BASE_URL ?>/subjects/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>
