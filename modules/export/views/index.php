<!-- Export Data -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Export Data</h2>
    <p class="text-sm text-gray-500 mt-0.5">Export records to PDF (printable) or Excel (CSV)</p>
</div>

<div class="grid grid-cols-1 gap-5 max-w-4xl">

    <!-- Students Export -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
            <span class="text-blue-600">👨‍🎓</span> Students List
        </h3>
        <p class="text-sm text-gray-400 mb-4">Export GR or Pre-school students filtered by session and class</p>
        <form method="GET" action="<?= BASE_URL ?>/export/students" target="_blank" class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Student Type</label>
                <select name="student_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="gr">GR Students (Class 1–8)</option>
                    <option value="pre">Pre-School (Nursery/KG)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Session</label>
                <select name="session_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">All Sessions</option>
                    <?php foreach ($sessions as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['is_current'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' ✓' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Class (optional)</label>
                <select name="class_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Format</label>
                <select name="format" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="pdf">PDF (Print / Save)</option>
                    <option value="excel">Excel / CSV</option>
                </select>
            </div>
            <div class="col-span-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg text-sm">
                    Export Students
                </button>
            </div>
        </form>
    </div>

    <!-- GR Register Export -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
            <span class="text-green-600">📋</span> General Register (GR Book)
        </h3>
        <p class="text-sm text-gray-400 mb-4">Official GR register — all fields: GR No, Roll, Name, Father, Mother, DOB, Caste, Religion, Previous School, B-Form, CNIC, TC status</p>
        <form method="GET" action="<?= BASE_URL ?>/export/grRegister" target="_blank" class="flex gap-3 flex-wrap items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Session</label>
                <select name="session_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">All Sessions</option>
                    <?php foreach ($sessions as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['is_current'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' ✓' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Class (optional)</label>
                <select name="class_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">All Classes</option>
                    <?php foreach ($classes as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Format</label>
                <select name="format" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="pdf">PDF (Landscape)</option>
                    <option value="excel">Excel / CSV</option>
                </select>
            </div>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2 rounded-lg text-sm">
                Export GR Register
            </button>
        </form>
    </div>

    <!-- Staff Export -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
            <span class="text-purple-600">👩‍🏫</span> Staff List
        </h3>
        <p class="text-sm text-gray-400 mb-4">All staff with designations, contact info and status</p>
        <form method="GET" action="<?= BASE_URL ?>/export/staff" target="_blank" class="flex gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Format</label>
                <select name="format" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="pdf">PDF</option>
                    <option value="excel">Excel / CSV</option>
                </select>
            </div>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-5 py-2 rounded-lg text-sm">
                Export Staff
            </button>
        </form>
    </div>

    <!-- Fee Collection Export -->
    <?php if (Auth::can('fees.view')): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-800 mb-1 flex items-center gap-2">
            <span class="text-amber-600">💰</span> Fee Collection Report
        </h3>
        <p class="text-sm text-gray-400 mb-4">All fee receipts filtered by session and month</p>
        <form method="GET" action="<?= BASE_URL ?>/export/fees" target="_blank" class="flex gap-3 flex-wrap items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Session</label>
                <select name="session_id" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">All Sessions</option>
                    <?php foreach ($sessions as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['is_current'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' ✓' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Month (optional)</label>
                <select name="month" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="">All Months</option>
                    <?php for ($m=1; $m<=12; $m++): ?>
                    <option value="<?= $m ?>" <?= $m == date('n') ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Format</label>
                <select name="format" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <option value="pdf">PDF</option>
                    <option value="excel">Excel / CSV</option>
                </select>
            </div>
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-medium px-5 py-2 rounded-lg text-sm">
                Export Fees
            </button>
        </form>
    </div>
    <?php endif; ?>

</div>
