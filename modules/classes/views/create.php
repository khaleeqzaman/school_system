<!-- Create Class -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/classes/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Add New Class</h2>
</div>

<div class="max-w-md">
    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-4">
        <?= csrfField() ?>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Class Name <span class="text-red-500">*</span></label>
            <input type="text" name="name"
                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                   placeholder="e.g. Class 9, Matric Part-I, Grade 10"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                   required autofocus>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Order / Position</label>
            <input type="number" name="order_sequence"
                   value="<?= htmlspecialchars($_POST['order_sequence'] ?? $maxOrder) ?>"
                   min="1" max="99"
                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            <p class="text-xs text-gray-400 mt-1">Controls sort order in lists. Higher number = appears later. Current max is <?= $maxOrder - 1 ?>.</p>
        </div>

        <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
            <input type="checkbox" name="is_pre_gr" id="is_pre_gr" value="1"
                   <?= isset($_POST['is_pre_gr']) ? 'checked' : '' ?>
                   class="w-4 h-4 rounded text-blue-600">
            <div>
                <label for="is_pre_gr" class="text-sm font-medium text-gray-700 cursor-pointer">Pre-School Class (Nursery/KG)</label>
                <p class="text-xs text-gray-400">Students in pre-school classes do not get GR numbers</p>
            </div>
        </div>

        <div class="pt-2 border-t border-gray-100 flex gap-3">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                Create Class
            </button>
            <a href="<?= BASE_URL ?>/classes/index"
               class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>
