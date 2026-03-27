<!-- Users Index -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">System Users</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage user accounts and roles</p>
    </div>
    <?php if (Auth::can('users.manage')): ?>
    <a href="<?= BASE_URL ?>/users/create"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add User
    </a>
    <?php endif; ?>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">User</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Username</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Role</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Mobile</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Last Login</th>
                <th class="text-left text-xs font-semibold text-gray-500 uppercase px-5 py-3">Status</th>
                <th class="text-right text-xs font-semibold text-gray-500 uppercase px-5 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php if (empty($users)): ?>
            <tr><td colspan="7" class="text-center py-10 text-gray-400 text-sm">No users found.</td></tr>
            <?php else: ?>
            <?php foreach ($users as $u): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-bold">
                            <?= strtoupper(substr($u['name'], 0, 1)) ?>
                        </div>
                        <span class="font-medium text-gray-800"><?= htmlspecialchars($u['name']) ?></span>
                        <?php if ($u['id'] === Auth::id()): ?>
                        <span class="text-xs bg-blue-100 text-blue-600 px-1.5 py-0.5 rounded">You</span>
                        <?php endif; ?>
                    </div>
                </td>
                <td class="px-5 py-3.5 font-mono text-gray-600"><?= htmlspecialchars($u['username']) ?></td>
                <td class="px-5 py-3.5">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $u['role_slug'] === 'admin' ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' ?>">
                        <?= htmlspecialchars($u['role_name']) ?>
                    </span>
                </td>
                <td class="px-5 py-3.5 text-gray-500"><?= htmlspecialchars($u['mobile'] ?? '-') ?></td>
                <td class="px-5 py-3.5 text-gray-400 text-xs"><?= $u['last_login'] ? formatDate($u['last_login'], 'd/m/Y H:i') : 'Never' ?></td>
                <td class="px-5 py-3.5">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $u['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                        <?= ucfirst($u['status']) ?>
                    </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <?php if (Auth::can('users.manage')): ?>
                        <a href="<?= BASE_URL ?>/users/edit/<?= $u['id'] ?>"
                           class="text-xs px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">Edit</a>
                        <?php if ($u['id'] !== Auth::id()): ?>
                        <!-- Reset Password -->
                        <form method="POST" action="<?= BASE_URL ?>/users/generateReset/<?= $u['id'] ?>"
                              onsubmit="return confirm('Generate a password reset link for <?= htmlspecialchars(addslashes($u['name'])) ?>?')">
                            <?= csrfField() ?>
                            <button type="submit" title="Generate Reset Link"
                                    class="text-xs px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100 font-medium">
                                Reset Pwd
                            </button>
                        </form>
                        <!-- Delete -->
                        <form method="POST" action="<?= BASE_URL ?>/users/delete/<?= $u['id'] ?>"
                              onsubmit="return confirm('Delete user: <?= htmlspecialchars(addslashes($u['name'])) ?>?')">
                            <?= csrfField() ?>
                            <button class="text-xs px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 font-medium">Delete</button>
                        </form>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
