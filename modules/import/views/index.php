<!-- Import Students -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Import Students</h2>
    <p class="text-sm text-gray-500 mt-0.5">Bulk import student records from a CSV file</p>
</div>

<div class="max-w-2xl space-y-5">
    <!-- Step 1 -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-700 text-sm mb-3">Step 1 — Download Template</h3>
        <p class="text-sm text-gray-500 mb-4">Fill in the template. Do not change column headers. Dates must be YYYY-MM-DD. The second row in the file is a notes row — delete it before importing.</p>
        <div class="flex gap-3">
            <a href="<?= BASE_URL ?>/import/template/gr"
               class="flex items-center gap-2 px-4 py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-sm font-medium">
                ⬇ GR Students Template (Class 1–8)
            </a>
            <a href="<?= BASE_URL ?>/import/template/pre"
               class="flex items-center gap-2 px-4 py-2.5 bg-green-50 hover:bg-green-100 text-green-700 rounded-lg text-sm font-medium">
                ⬇ Pre-School Template (Nursery/KG)
            </a>
        </div>
    </div>

    <!-- Column reference -->
    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-xs text-gray-500">
        <p class="font-semibold text-gray-600 mb-1">GR columns:</p>
        <code class="block mb-2">name, father_name, mother_name, date_of_birth, gender, mobile, address, admission_date, gr_no</code>
        <p class="font-semibold text-gray-600 mb-1">Pre-School columns:</p>
        <code class="block mb-2">name, father_name, mother_name, date_of_birth, gender, mobile, address</code>
        <p>gender: male / female / other &nbsp;|&nbsp; dates: YYYY-MM-DD &nbsp;|&nbsp; gr_no: leave blank for auto-assign</p>
    </div>

    <!-- Step 2 -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-700 text-sm mb-4">Step 2 — Upload &amp; Import</h3>
        <form method="POST" action="<?= BASE_URL ?>/import/process" enctype="multipart/form-data" class="space-y-4">
            <?= csrfField() ?>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Student Type</label>
                    <select name="type" id="typeSelect" onchange="filterClasses()"
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="gr">GR Students (Class 1–8)</option>
                        <option value="pre">Pre-School (Nursery/KG)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Session *</label>
                    <select name="session_id" required
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select Session —</option>
                        <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $s['is_current'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Assign to Class *</label>
                <select name="class_id" id="classSelect" required
                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">— Select Class —</option>
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>" data-pre="<?= $c['is_pre_gr'] ?>">
                        <?= htmlspecialchars($c['name']) ?><?= $c['is_pre_gr'] ? ' (Pre-School)' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <p class="text-xs text-gray-400 mt-1">All imported students go into this class and session.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">CSV File *</label>
                <input type="file" name="csv_file" accept=".csv,text/csv" required
                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 file:text-xs file:font-medium">
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-xs text-amber-800">
                <strong>Duplicate handling:</strong> GR students with an existing GR number are skipped. Pre-school students with the same name + father name + class + session are skipped. Safe to re-import.
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                Import Students
            </button>
        </form>
    </div>
</div>

<script>
function filterClasses() {
    const type = document.getElementById('typeSelect').value;
    const opts  = document.querySelectorAll('#classSelect option[data-pre]');
    document.getElementById('classSelect').value = '';
    opts.forEach(o => {
        const isPre = o.dataset.pre === '1';
        o.hidden = (type === 'gr' && isPre) || (type === 'pre' && !isPre);
    });
}
filterClasses();
</script>
