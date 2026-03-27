<!-- Sections Management -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/classes/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Sections — <?= htmlspecialchars($class['name']) ?></h2>
        <p class="text-sm text-gray-500">Manage sections for this class</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add Section Form -->
    <?php if (Auth::can('classes.edit')): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Add Section</h3>
        <?php if (!empty($errors)): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
            <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <?= csrfField() ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Section Name</label>
                <input type="text" name="section_name"
                       value="<?= htmlspecialchars($_POST['section_name'] ?? '') ?>"
                       placeholder="e.g. A, B, C"
                       maxlength="10"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                       required>
                <p class="text-xs text-gray-400 mt-1">Usually A, B, C or Blue, Red etc.</p>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm">
                Add Section
            </button>
        </form>
    </div>
    <?php endif; ?>

    <!-- Sections List -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Current Sections <span class="text-gray-400 font-normal text-sm">(<?= count($sections) ?>)</span></h3>
        </div>
        <?php if (empty($sections)): ?>
        <div class="text-center py-10 text-gray-400 text-sm">No sections added yet.</div>
        <?php else: ?>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">#</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Section</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Status</th>
                    <th class="text-right text-xs font-semibold text-gray-500 uppercase px-5 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($sections as $i => $s): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-400"><?= $i + 1 ?></td>
                    <td class="px-5 py-3 font-semibold text-gray-800"><?= htmlspecialchars($s['name']) ?></td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $s['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                            <?= ucfirst($s['status']) ?>
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <?php if (Auth::can('classes.edit')): ?>
                        <form method="POST" action="<?= BASE_URL ?>/classes/deleteSection/<?= $s['id'] ?>"
                              onsubmit="return confirm('Delete section <?= htmlspecialchars(addslashes($s['name'])) ?>?')">
                            <?= csrfField() ?>
                            <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-medium">Delete</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
