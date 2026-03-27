<!-- Session Form (Add / Edit) -->
<?php $isEdit = isset($session); ?>

<div class="max-w-xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="<?= BASE_URL ?>/sessions/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800"><?= $isEdit ? 'Edit Session' : 'Add New Session' ?></h2>
            <p class="text-sm text-gray-500">Academic year / session details</p>
        </div>
    </div>

    <!-- Errors -->
    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-5">
        <ul class="text-sm text-red-700 space-y-1">
            <?php foreach ($errors as $e): ?>
            <li class="flex items-start gap-2">
                <span class="mt-0.5">•</span> <?= htmlspecialchars($e) ?>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?= csrfField() ?>

        <!-- Session Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Session Name <span class="text-red-500">*</span>
            </label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($_POST['name'] ?? $session['name'] ?? '') ?>"
                   placeholder="e.g. 2025-2026"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                   required>
        </div>

        <!-- Dates -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Start Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="start_date"
                       value="<?= htmlspecialchars($_POST['start_date'] ?? $session['start_date'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                       required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    End Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="end_date"
                       value="<?= htmlspecialchars($_POST['end_date'] ?? $session['end_date'] ?? '') ?>"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                       required>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex items-center gap-3 pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm transition-colors">
                <?= $isEdit ? 'Update Session' : 'Create Session' ?>
            </button>
            <a href="<?= BASE_URL ?>/sessions/index"
               class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">
                Cancel
            </a>
        </div>
    </form>
</div>
