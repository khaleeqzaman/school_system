<!-- Fee Structure -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Fee Structure</h2>
        <p class="text-sm text-gray-500 mt-0.5">Set fee amounts per class per session</p>
    </div>
    <div class="flex items-center gap-2">
        <!-- Copy from session -->
        <button onclick="document.getElementById('copy-modal').classList.remove('hidden')"
                class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
            Copy from Session
        </button>
        <a href="<?= BASE_URL ?>/fees/index" class="border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium px-4 py-2 rounded-lg">
            ← Back
        </a>
    </div>
</div>

<!-- Session Selector -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5 flex items-center gap-3">
    <form method="GET" class="flex items-center gap-3">
        <label class="text-sm font-medium text-gray-700">Session:</label>
        <select name="session_id" onchange="this.form.submit()"
                class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
            <option value="">— Select Session —</option>
            <?php foreach ($sessions as $s): ?>
            <option value="<?= $s['id'] ?>" <?= ($sessionId == $s['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' (Current)' : '' ?>
            </option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php if ($currentSession): ?>
    <span class="text-sm text-gray-500">
        Editing: <strong><?= htmlspecialchars($currentSession['name']) ?></strong>
    </span>
    <?php endif; ?>
</div>

<?php if (!$sessionId): ?>
<div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 text-center">
    <p class="text-yellow-700 text-sm">Please select a session to view or edit the fee structure.</p>
</div>
<?php else: ?>

<form method="POST" action="<?= BASE_URL ?>/fees/saveStructure">
    <?= csrfField() ?>
    <input type="hidden" name="session_id" value="<?= $sessionId ?>">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3 whitespace-nowrap">Class</th>
                    <?php foreach ($feeTypes as $ft): ?>
                    <th class="text-center text-xs font-semibold text-gray-500 uppercase px-3 py-3 whitespace-nowrap">
                        <?= htmlspecialchars($ft['name']) ?>
                        <?php if ($ft['is_monthly']): ?>
                        <span class="block text-blue-400 normal-case font-normal text-xs">monthly</span>
                        <?php endif; ?>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <?php foreach ($classes as $c):
                    if ($c['is_pre_gr']) continue; // Only GR classes have fee structure
                ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-medium text-gray-800 whitespace-nowrap"><?= htmlspecialchars($c['name']) ?></td>
                    <?php foreach ($feeTypes as $ft): ?>
                    <td class="px-3 py-2 text-center">
                        <input type="number" step="0.01" min="0"
                               name="amounts[<?= $c['id'] ?>][<?= $ft['id'] ?>]"
                               value="<?= $lookup[$c['id']][$ft['id']] ?? '' ?>"
                               placeholder="0"
                               class="w-24 text-center px-2 py-1.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex gap-3">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
            Save Fee Structure
        </button>
        <p class="text-xs text-gray-400 self-center">Leave blank or 0 for no charge on that class.</p>
    </div>
</form>
<?php endif; ?>

<!-- Copy from Session Modal -->
<div id="copy-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40">
    <div class="bg-white rounded-xl shadow-xl p-6 w-full max-w-sm mx-4">
        <h3 class="font-bold text-gray-800 mb-4">Copy Fee Structure</h3>
        <form method="POST" action="<?= BASE_URL ?>/fees/copyStructure">
            <?= csrfField() ?>
            <div class="space-y-3 mb-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Copy FROM Session</label>
                    <select name="from_session_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select —</option>
                        <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Copy TO Session</label>
                    <select name="to_session_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                        <option value="">— Select —</option>
                        <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= ($sessionId == $s['id']) ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <p class="text-xs text-yellow-600 bg-yellow-50 border border-yellow-200 rounded-lg p-3 mb-4">
                This will overwrite existing structure entries in the destination session.
            </p>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded-lg">Copy</button>
                <button type="button" onclick="document.getElementById('copy-modal').classList.add('hidden')"
                        class="text-gray-500 hover:text-gray-700 text-sm px-4 py-2">Cancel</button>
            </div>
        </form>
    </div>
</div>
