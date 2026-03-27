<!-- Teacher Assignment -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/staff/profile/<?= $staff['id'] ?>" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Teacher Assignment</h2>
        <p class="text-sm text-gray-500"><?= htmlspecialchars($staff['name']) ?> — <?= htmlspecialchars($staff['designation'] ?? '') ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Assignment Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-4">Add Assignment</h3>
        <?php if (!empty($errors)): ?>
        <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4">
            <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
        </div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <?= csrfField() ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Session <span class="text-red-500">*</span></label>
                <select name="session_id" class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                    <option value="">— Select Session —</option>
                    <?php foreach ($sessions as $ses): ?>
                    <option value="<?= $ses['id'] ?>" <?= $ses['is_current'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($ses['name']) ?> <?= $ses['is_current'] ? '(Current)' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Class <span class="text-red-500">*</span></label>
                <select name="class_id" id="class_select"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                    <option value="">— Select Class —</option>
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Section</label>
                <select name="section_id" id="section_select"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">— All Sections —</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Subject <span class="text-red-500">*</span></label>
                <select name="subject_id" id="subject_select"
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500" required>
                    <option value="">— Select Class First —</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_class_teacher" id="is_class_teacher" value="1"
                       class="w-4 h-4 rounded border-gray-300 text-blue-600">
                <label for="is_class_teacher" class="text-sm text-gray-700">Class Teacher</label>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm">
                Save Assignment
            </button>
        </form>
    </div>

    <!-- Existing Assignments -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Current Assignments <span class="text-gray-400 font-normal text-sm">(<?= count($assignments) ?>)</span></h3>
        </div>
        <?php if (empty($assignments)): ?>
        <div class="text-center py-10 text-gray-400 text-sm">No assignments yet.</div>
        <?php else: ?>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Session</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Class</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Subject</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Section</th>
                    <th class="text-right text-xs font-semibold text-gray-500 uppercase px-5 py-3">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($assignments as $a): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-gray-600"><?= htmlspecialchars($a['session_name']) ?></td>
                    <td class="px-5 py-3 font-medium text-gray-800"><?= htmlspecialchars($a['class_name']) ?></td>
                    <td class="px-5 py-3 text-blue-600"><?= htmlspecialchars($a['subject_name']) ?>
                        <?php if ($a['is_class_teacher']): ?>
                        <span class="ml-1 px-1.5 py-0.5 bg-yellow-100 text-yellow-700 text-xs rounded">CT</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3 text-gray-500"><?= htmlspecialchars($a['section_name'] ?? '—') ?></td>
                    <td class="px-5 py-3 text-right">
                        <form method="POST" action="<?= BASE_URL ?>/staff/removeAssignment/<?= $a['id'] ?>"
                              onsubmit="return confirm('Remove this assignment?')">
                            <?= csrfField() ?>
                            <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-medium">Remove</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
document.getElementById('class_select').addEventListener('change', function() {
    const classId = this.value;
    const subjectSel = document.getElementById('subject_select');
    const sectionSel = document.getElementById('section_select');

    subjectSel.innerHTML = '<option value="">Loading...</option>';
    sectionSel.innerHTML = '<option value="">— All Sections —</option>';

    if (!classId) {
        subjectSel.innerHTML = '<option value="">— Select Class First —</option>';
        return;
    }

    // Load subjects
    fetch(`<?= BASE_URL ?>/staff/subjectsByClass?class_id=${classId}`)
        .then(r => r.json())
        .then(data => {
            subjectSel.innerHTML = '<option value="">— Select Subject —</option>';
            data.forEach(s => {
                subjectSel.innerHTML += `<option value="${s.id}">${s.name}</option>`;
            });
        });

    // Load sections
    fetch(`<?= BASE_URL ?>/staff/sectionsByClass?class_id=${classId}`)
        .then(r => r.json())
        .then(data => {
            sectionSel.innerHTML = '<option value="">— All Sections —</option>';
            data.forEach(s => {
                sectionSel.innerHTML += `<option value="${s.id}">${s.name}</option>`;
            });
        });
});
</script>
