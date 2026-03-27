<!-- Role Form -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/roles/index" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800"><?= $role ? 'Edit Role' : 'Create Role' ?></h2>
        <p class="text-sm text-gray-500"><?= $role ? htmlspecialchars($role['name']) : 'Define a new access role' ?></p>
    </div>
</div>

<?php if (!empty($errors)): ?>
<div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-5 max-w-4xl">
    <?php foreach ($errors as $e): ?><p class="text-sm text-red-700">• <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
</div>
<?php endif; ?>

<?php $isAdmin = ($role['slug'] ?? '') === 'admin'; ?>

<form method="POST" class="max-w-4xl space-y-5">
    <?= csrfField() ?>

    <!-- Role Info -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-700 text-sm mb-4">Role Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Role Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name"
                       value="<?= htmlspecialchars($_POST['name'] ?? $role['name'] ?? '') ?>"
                       <?= $isAdmin ? 'readonly' : '' ?>
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 <?= $isAdmin ? 'bg-gray-50' : '' ?>"
                       required>
                <?php if ($isAdmin): ?>
                <p class="text-xs text-gray-400 mt-1">Administrator name cannot be changed.</p>
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                <input type="text" name="description"
                       value="<?= htmlspecialchars($_POST['description'] ?? $role['description'] ?? '') ?>"
                       placeholder="Brief description of this role"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>
        </div>
    </div>

    <!-- Permissions Matrix -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-semibold text-gray-700 text-sm">Permissions</h3>
            <?php if (!$isAdmin): ?>
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleAll(true)"
                        class="text-xs text-blue-600 hover:underline font-medium">Check All</button>
                <span class="text-gray-300">|</span>
                <button type="button" onclick="toggleAll(false)"
                        class="text-xs text-red-500 hover:underline font-medium">Uncheck All</button>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($isAdmin): ?>
        <div class="p-5 bg-amber-50 border-b border-amber-100">
            <p class="text-sm text-amber-700">
                <strong>Administrator</strong> role automatically has all permissions and cannot be restricted.
            </p>
        </div>
        <?php endif; ?>

        <div class="divide-y divide-gray-50">
            <?php
            $moduleLabels = [
                'sessions'   => 'Sessions',
                'classes'    => 'Classes & Subjects',
                'subjects'   => 'Subjects',
                'students'   => 'Students',
                'staff'      => 'Staff',
                'fees'       => 'Fee Management',
                'payroll'    => 'Payroll',
                'attendance' => 'Attendance',
                'reports'    => 'Reports',
                'users'      => 'User Management',
                'settings'   => 'Settings',
            ];
            foreach ($permsByModule as $module => $perms):
                $label = $moduleLabels[$module] ?? ucfirst($module);
                $modulePermIds = array_column($perms, 'id');
                $allChecked = !$isAdmin && count(array_intersect($modulePermIds, array_map('intval', $rolePerms))) === count($modulePermIds);
            ?>
            <div class="px-5 py-4">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-xs font-bold text-gray-500 uppercase tracking-wide"><?= $label ?></h4>
                    <?php if (!$isAdmin): ?>
                    <button type="button"
                            onclick="toggleModule('module_<?= $module ?>')"
                            class="text-xs text-gray-400 hover:text-blue-600">
                        Toggle all
                    </button>
                    <?php endif; ?>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3" id="module_<?= $module ?>">
                    <?php foreach ($perms as $perm):
                        $checked = $isAdmin || in_array($perm['id'], array_map('intval', $rolePerms));
                    ?>
                    <label class="flex items-start gap-2.5 cursor-pointer group <?= $isAdmin ? 'opacity-60' : '' ?>">
                        <input type="checkbox"
                               name="permissions[]"
                               value="<?= $perm['id'] ?>"
                               class="perm-check mt-0.5 w-4 h-4 rounded text-blue-600 border-gray-300 focus:ring-blue-500"
                               <?= $checked ? 'checked' : '' ?>
                               <?= $isAdmin ? 'disabled' : '' ?>>
                        <div>
                            <p class="text-sm text-gray-700 group-hover:text-blue-700 leading-tight">
                                <?= htmlspecialchars($perm['name']) ?>
                            </p>
                            <?php if ($perm['description']): ?>
                            <p class="text-xs text-gray-400 mt-0.5"><?= htmlspecialchars($perm['description']) ?></p>
                            <?php endif; ?>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Submit -->
    <div class="flex items-center gap-3">
        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-2.5 rounded-lg text-sm">
            <?= $role ? 'Save Changes' : 'Create Role' ?>
        </button>
        <a href="<?= BASE_URL ?>/roles/index"
           class="text-sm text-gray-500 hover:text-gray-700 px-4 py-2.5">Cancel</a>
    </div>
</form>

<script>
function toggleAll(state) {
    document.querySelectorAll('.perm-check:not([disabled])').forEach(cb => cb.checked = state);
}

function toggleModule(groupId) {
    const checks = document.querySelectorAll('#' + groupId + ' .perm-check:not([disabled])');
    const anyUnchecked = [...checks].some(cb => !cb.checked);
    checks.forEach(cb => cb.checked = anyUnchecked);
}
</script>
