<!-- Collect Fee - Search Student -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/fees/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Collect Fee</h2>
        <p class="text-sm text-gray-500">Search for a student to collect fee</p>
    </div>
</div>

<!-- Search Form -->
<div class="max-w-2xl">
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-5">
        <div class="flex gap-3 mb-3">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Search Student</label>
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                       placeholder="Name, GR Number or Father Name"
                       autofocus
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Session</label>
                <select name="session_id"
                        class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                    <?php foreach ($sessions as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($sessionId == $s['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' ★' : '' ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-lg text-sm">
            Search
        </button>
    </form>

    <?php if ($search && empty($students)): ?>
    <div class="text-center py-8 text-gray-400 text-sm">No students found for "<?= htmlspecialchars($search) ?>"</div>
    <?php endif; ?>

    <?php if (!empty($students)): ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100">
            <p class="text-sm font-medium text-gray-700"><?= count($students) ?> student(s) found</p>
        </div>
        <div class="divide-y divide-gray-50">
            <?php foreach ($students as $s): ?>
            <div class="flex items-center justify-between px-5 py-4 hover:bg-gray-50">
                <div>
                    <p class="font-semibold text-gray-800"><?= htmlspecialchars($s['name']) ?></p>
                    <p class="text-sm text-gray-500"><?= htmlspecialchars($s['father_name']) ?></p>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-xs font-mono text-blue-600 bg-blue-50 px-2 py-0.5 rounded">GR# <?= htmlspecialchars($s['gr_no']) ?></span>
                        <span class="text-xs text-gray-400"><?= htmlspecialchars($s['class_name']) ?><?= $s['section_name'] ? ' - ' . $s['section_name'] : '' ?></span>
                        <span class="text-xs text-gray-400">Roll: <?= $s['roll_no'] ?></span>
                    </div>
                </div>
                <a href="<?= BASE_URL ?>/fees/collectForm/<?= $s['id'] ?>?session_id=<?= $sessionId ?>"
                   class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-1.5 whitespace-nowrap">
                    Collect Fee
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
