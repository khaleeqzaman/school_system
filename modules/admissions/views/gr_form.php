<!-- GR Admission Form (Class 1 - Class 8) -->
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="<?= BASE_URL ?>/admissions/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">GR Admission</h2>
            <p class="text-sm text-gray-500">Class 1 — Class 8 · Auto GR number assigned</p>
        </div>
        <div class="ml-auto text-right">
            <p class="text-xs text-gray-400">Active Session</p>
            <p class="text-sm font-semibold text-blue-600"><?= htmlspecialchars($activeSession['name']) ?></p>
        </div>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-5">
        <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <form method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
        <?= csrfField() ?>

        <!-- GR Number Notice -->
        <div class="bg-blue-50 border border-blue-100 rounded-lg px-4 py-3 flex items-center gap-3">
            <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-blue-700">GR Number will be automatically generated and assigned upon submission.</p>
        </div>

        <?php $isGR = true; include MODULE_PATH . '/admissions/views/_form_fields.php'; ?>

        <!-- SLC / Transfer fields -->
        <div class="border-t border-gray-100 pt-5">
            <p class="text-sm font-semibold text-gray-700 mb-4">School Leaving Certificate (if applicable)</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Previous GR No.</label>
                    <input type="text" name="previous_gr_no" value="<?= htmlspecialchars($_POST['previous_gr_no'] ?? '') ?>"
                           placeholder="GR number from previous school"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Reason of School Leaving</label>
                    <input type="text" name="reason_of_leaving" value="<?= htmlspecialchars($_POST['reason_of_leaving'] ?? '') ?>"
                           placeholder="e.g. Transfer, Passed"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>
        </div>

        <div class="flex gap-3 pt-2 border-t border-gray-100">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
                Submit Admission & Generate GR
            </button>
            <a href="<?= BASE_URL ?>/admissions/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>

<script>
const sessionId = <?= $activeSession['id'] ?>;

document.getElementById('class_select').addEventListener('change', function() {
    loadSections(this.value);
    loadRollNo(this.value, '');
});

document.getElementById('section_select').addEventListener('change', function() {
    loadRollNo(document.getElementById('class_select').value, this.value);
});

function loadSections(classId) {
    const sel = document.getElementById('section_select');
    sel.innerHTML = '<option value="">— No Section —</option>';
    if (!classId) return;
    fetch(`<?= BASE_URL ?>/admissions/sectionsByClass?class_id=${classId}`)
        .then(r => r.json())
        .then(data => {
            data.forEach(s => sel.innerHTML += `<option value="${s.id}">${s.name}</option>`);
        });
}

function loadRollNo(classId, sectionId) {
    const display = document.getElementById('roll_no_display');
    if (!classId) { display.value = ''; return; }
    fetch(`<?= BASE_URL ?>/admissions/nextRoll?class_id=${classId}&session_id=${sessionId}&section_id=${sectionId}`)
        .then(r => r.json())
        .then(data => { display.value = data.roll_no; });
}
</script>
