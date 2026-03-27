<!-- Roles Index -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Roles & Permissions</h2>
        <p class="text-sm text-gray-500 mt-0.5">Manage access roles and their permissions</p>
    </div>
    <a href="<?= BASE_URL ?>/roles/create"
       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        New Role
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    <?php foreach ($roles as $role):
        $isAdmin = $role['slug'] === 'admin';
        $colors = [
            'admin'      => ['bg-red-50',    'text-red-700',    'bg-red-100'],
            'accountant' => ['bg-green-50',  'text-green-700',  'bg-green-100'],
            'teacher'    => ['bg-blue-50',   'text-blue-700',   'bg-blue-100'],
            'principal'  => ['bg-purple-50', 'text-purple-700', 'bg-purple-100'],
        ];
        $c = $colors[$role['slug']] ?? ['bg-gray-50', 'text-gray-700', 'bg-gray-100'];
    ?>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-5">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 <?= $c[2] ?> rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 <?= $c[1] ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800"><?= htmlspecialchars($role['name']) ?></h3>
                        <code class="text-xs text-gray-400"><?= htmlspecialchars($role['slug']) ?></code>
                    </div>
                </div>
                <?php if ($isAdmin): ?>
                <span class="px-2 py-0.5 bg-red-100 text-red-600 text-xs font-medium rounded-full">System</span>
                <?php endif; ?>
            </div>

            <?php if ($role['description']): ?>
            <p class="text-sm text-gray-500 mb-3"><?= htmlspecialchars($role['description']) ?></p>
            <?php endif; ?>

            <div class="flex items-center gap-2 text-sm text-gray-500">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span><?= $role['user_count'] ?> user<?= $role['user_count'] != 1 ? 's' : '' ?> assigned</span>
            </div>
        </div>

        <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
            <a href="<?= BASE_URL ?>/roles/edit/<?= $role['id'] ?>"
               class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                Edit Permissions →
            </a>
            <?php if (!$isAdmin && $role['user_count'] == 0): ?>
            <form method="POST" action="<?= BASE_URL ?>/roles/delete/<?= $role['id'] ?>"
                  onsubmit="return confirm('Delete role \'<?= htmlspecialchars($role['name']) ?>\'?')">
                <?= csrfField() ?>
                <button type="submit" class="text-sm text-red-500 hover:text-red-700">Delete</button>
            </form>
            <?php elseif (!$isAdmin): ?>
            <span class="text-xs text-gray-400">Has users — cannot delete</span>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
