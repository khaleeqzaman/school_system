<!-- Pre-School Admission Form -->
<div class="max-w-3xl">
    <div class="flex items-center gap-3 mb-6">
        <a href="<?= BASE_URL ?>/admissions/index" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <div>
            <h2 class="text-xl font-bold text-gray-800">Pre-School Admission</h2>
            <p class="text-sm text-gray-500">Nursery · KG-1 · KG-2 — No GR number</p>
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
        <?php $isGR = false; include MODULE_PATH . '/admissions/views/_form_fields.php'; ?>

        <div class="flex gap-3 pt-2 border-t border-gray-100">
            <button type="submit"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
                Submit Admission
            </button>
            <a href="<?= BASE_URL ?>/admissions/index" class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
        </div>
    </form>
</div>

<script>
const sessionId = <?= $activeSession['id'] ?>;

document.getElementById('class_select').addEventListener('change', function() {
    loadSections(this.value);
    loadRollNo(this.value, document.getElementById('section_select').value);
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
