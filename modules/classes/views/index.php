<!-- Classes Index -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Classes</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage classes, sections and subjects</p>
    </div>
    <?php if (Auth::can('classes.create')): ?>
    <a href="<?= BASE_URL ?>/classes/create"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Class
    </a>
    <?php endif; ?>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">#</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Class Name</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Type</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Sections</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Subjects</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Status</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase tracking-wide px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php foreach ($classes as $i => $c): ?>
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-3.5 text-gray-400"><?= $i + 1 ?></td>
                <td class="px-5 py-3.5 font-semibold text-gray-800"><?= htmlspecialchars($c['name']) ?></td>
                <td class="px-5 py-3.5">
                    <?php if ($c['is_pre_gr']): ?>
                    <span class="px-2 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded-full">Pre-GR</span>
                    <?php else: ?>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-xs rounded-full">GR Class</span>
                    <?php endif; ?>
                </td>
                <td class="px-5 py-3.5">
                    <a href="<?= BASE_URL ?>/classes/sections/<?= $c['id'] ?>"
                       class="text-blue-600 hover:underline font-medium">
                        <?= $c['section_count'] ?> section<?= $c['section_count'] != 1 ? 's' : '' ?>
                    </a>
                </td>
                <td class="px-5 py-3.5">
                    <a href="<?= BASE_URL ?>/subjects/index?class_id=<?= $c['id'] ?>"
                       class="text-purple-600 hover:underline font-medium">
                        <?= $c['subject_count'] ?> subject<?= $c['subject_count'] != 1 ? 's' : '' ?>
                    </a>
                </td>
                <td class="px-5 py-3.5">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $c['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                        <?= ucfirst($c['status']) ?>
                    </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="<?= BASE_URL ?>/classes/sections/<?= $c['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">
                            Sections
                        </a>
                        <a href="<?= BASE_URL ?>/subjects/index?class_id=<?= $c['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 font-medium">
                            Subjects
                        </a>
                        <?php if (Auth::can('classes.edit')): ?>
                        <a href="<?= BASE_URL ?>/classes/edit/<?= $c['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-gray-50 text-gray-700 hover:bg-gray-100 font-medium">
                            Edit
                        </a>
                        <form method="POST" action="<?= BASE_URL ?>/classes/toggleStatus/<?= $c['id'] ?>"
                              style="display:inline;">
                            <?= csrfField() ?>
                            <button type="submit"
                                class="text-xs px-3 py-1.5 rounded-lg <?= $c['status'] === 'active' ? 'bg-orange-50 text-orange-700 hover:bg-orange-100' : 'bg-green-50 text-green-700 hover:bg-green-100' ?> font-medium">
                                <?= $c['status'] === 'active' ? 'Disable' : 'Enable' ?>
                            </button>
                        </form>
                        <?php endif; ?>
                        <?php if (Auth::can('classes.delete')): ?>
                        <form method="POST" action="<?= BASE_URL ?>/classes/deleteClass/<?= $c['id'] ?>"
                              style="display:inline;"
                              onsubmit="return confirm('Delete <?= addslashes($c['name']) ?>? Cannot delete if students are enrolled.')">
                            <?= csrfField() ?>
                            <button type="submit" class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 font-medium">Delete</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
