<!-- Promotion Index -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Session Promotion</h2>
    <p class="text-sm text-gray-500 mt-0.5">Move students from one academic session to the next</p>
</div>

<div class="max-w-2xl space-y-5">

    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 flex gap-3">
        <svg class="w-5 h-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <div class="text-sm text-amber-800 space-y-1">
            <p class="font-semibold">Before you begin:</p>
            <ul class="text-xs space-y-0.5 list-disc list-inside text-amber-700">
                <li>Create the new session first under Sessions module</li>
                <li>Promotion marks old history as "promoted" — this cannot be undone easily</li>
                <li>Students in Class 8 (final) will be marked as left unless you select "Leave"</li>
                <li>Pre-school students graduating to Class 1 will get a new GR number automatically</li>
            </ul>
        </div>
    </div>

    <!-- GR Students -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 bg-blue-50 border-b border-blue-100">
            <h3 class="font-semibold text-blue-800 text-sm">GR Students (Class 1–8)</h3>
        </div>
        <form method="GET" action="<?= BASE_URL ?>/promotion/preview" class="p-5 space-y-4">
            <input type="hidden" name="type" value="gr">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">From Session <span class="text-red-500">*</span></label>
                    <select name="from_session" required
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select —</option>
                        <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $s['is_current'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">To Session <span class="text-red-500">*</span></label>
                    <select name="to_session" required
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select —</option>
                        <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                Preview GR Students →
            </button>
        </form>
    </div>

    <!-- Pre-School Students -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-3 bg-green-50 border-b border-green-100">
            <h3 class="font-semibold text-green-800 text-sm">Pre-School Students (Nursery / KG)</h3>
        </div>
        <form method="GET" action="<?= BASE_URL ?>/promotion/preview" class="p-5 space-y-4">
            <input type="hidden" name="type" value="pre">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">From Session <span class="text-red-500">*</span></label>
                    <select name="from_session" required
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select —</option>
                        <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= $s['is_current'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">To Session <span class="text-red-500">*</span></label>
                    <select name="to_session" required
                            class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select —</option>
                        <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2.5 rounded-lg text-sm">
                Preview Pre-School Students →
            </button>
        </form>
    </div>
</div>
