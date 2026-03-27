<!-- Promotion Preview -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/promotion/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Promotion Preview</h2>
        <p class="text-sm text-gray-500">
            <?= htmlspecialchars($fromSession['name']) ?> → <?= htmlspecialchars($toSession['name']) ?>
            · <?= $type === 'pre' ? 'Pre-School' : 'GR' ?> Students
        </p>
    </div>
    <div class="ml-auto flex items-center gap-2">
        <button onclick="setAll('promote')" class="text-xs px-3 py-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 font-medium">All Promote</button>
        <button onclick="setAll('repeat')"  class="text-xs px-3 py-1.5 bg-yellow-50 text-yellow-700 rounded-lg hover:bg-yellow-100 font-medium">All Repeat</button>
    </div>
</div>

<?php if (empty($students)): ?>
<div class="bg-yellow-50 border border-yellow-100 rounded-xl p-6 text-center">
    <p class="text-yellow-700">No active students found in this session<?= $type === 'pre' ? ' (pre-school)' : '' ?>.</p>
    <a href="<?= BASE_URL ?>/promotion/index" class="text-blue-600 text-sm hover:underline mt-2 inline-block">← Go back</a>
</div>
<?php else: ?>

<!-- Info bar -->
<div class="bg-blue-50 border border-blue-100 rounded-xl p-3 mb-4 flex items-center gap-2 text-sm text-blue-700">
    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"/>
    </svg>
    <span><strong><?= count($students) ?></strong> students found. Review each decision then click <strong>Execute Promotion</strong>.</span>
</div>

<form method="POST" action="<?= BASE_URL ?>/promotion/process" id="promotionForm">
    <?= csrfField() ?>
    <input type="hidden" name="from_session_id" value="<?= $fromSessionId ?>">
    <input type="hidden" name="to_session_id"   value="<?= $toSessionId ?>">
    <input type="hidden" name="type"             value="<?= htmlspecialchars($type) ?>">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-5">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">
                        <input type="checkbox" onchange="toggleAll(this)" class="w-4 h-4 rounded" checked>
                    </th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Student</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Current Class</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Action</th>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Promote To Class</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50" id="studentsTable">
                <?php foreach ($students as $s):
                    $sid = $s['student_id'] ?? $s['id'];
                    $suggestedClass = $s['suggested_class_id'] ?? $s['class_id'];
                    $isFinal = !empty($s['is_final_class']);
                ?>
                <tr class="hover:bg-gray-50 student-row" data-sid="<?= $sid ?>">
                    <td class="px-4 py-2.5">
                        <input type="checkbox" name="student_ids[]" value="<?= $sid ?>"
                               class="student-check w-4 h-4 rounded" checked>
                    </td>
                    <td class="px-4 py-2.5">
                        <p class="font-medium text-gray-800"><?= htmlspecialchars($s['name']) ?></p>
                        <?php if (!empty($s['gr_no'])): ?>
                        <p class="text-xs text-gray-400 font-mono"><?= htmlspecialchars($s['gr_no']) ?></p>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2.5">
                        <span class="text-gray-700"><?= htmlspecialchars($s['class_name']) ?></span>
                        <?php if (!empty($s['section_name'])): ?>
                        <span class="text-xs text-gray-400 ml-1">(<?= htmlspecialchars($s['section_name']) ?>)</span>
                        <?php endif; ?>
                        <?php if ($isFinal): ?>
                        <span class="ml-1 text-xs bg-orange-100 text-orange-700 px-1.5 py-0.5 rounded-full">Final</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-2.5">
                        <select name="action[<?= $sid ?>]"
                                onchange="handleAction(this, <?= $sid ?>)"
                                class="action-select px-2 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                            <option value="promote" <?= !$isFinal ? 'selected' : '' ?>>Promote</option>
                            <option value="repeat">Repeat Year</option>
                            <option value="leave" <?= $isFinal ? 'selected' : '' ?>>Leave / Graduate</option>
                        </select>
                    </td>
                    <td class="px-4 py-2.5 class-cell-<?= $sid ?>">
                        <select name="class_id[<?= $sid ?>]"
                                class="px-2 py-1.5 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500 <?= $isFinal ? 'opacity-40' : '' ?>"
                                <?= $isFinal ? 'disabled' : '' ?>>
                            <?php foreach ($allClasses as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                    <?= $suggestedClass == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit"
                onclick="return confirm('Execute promotion for all checked students? This cannot be easily undone.')"
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg text-sm">
            ✓ Execute Promotion
        </button>
        <a href="<?= BASE_URL ?>/promotion/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-3">Cancel</a>
        <span class="text-xs text-gray-400 ml-2" id="selectedCount"><?= count($students) ?> students selected</span>
    </div>
</form>
<?php endif; ?>

<script>
function toggleAll(master) {
    document.querySelectorAll('.student-check').forEach(cb => cb.checked = master.checked);
    updateCount();
}

function updateCount() {
    const n = document.querySelectorAll('.student-check:checked').length;
    document.getElementById('selectedCount').textContent = n + ' students selected';
}

function handleAction(select, sid) {
    const cell = document.querySelector('.class-cell-' + sid);
    const classSelect = cell ? cell.querySelector('select') : null;
    if (!classSelect) return;
    if (select.value === 'leave') {
        classSelect.disabled = true;
        classSelect.classList.add('opacity-40');
    } else {
        classSelect.disabled = false;
        classSelect.classList.remove('opacity-40');
    }
}

function setAll(action) {
    document.querySelectorAll('.action-select').forEach(sel => {
        sel.value = action;
        const sid = sel.closest('tr').dataset.sid;
        handleAction(sel, sid);
    });
}

document.querySelectorAll('.student-check').forEach(cb => {
    cb.addEventListener('change', updateCount);
});
</script>
