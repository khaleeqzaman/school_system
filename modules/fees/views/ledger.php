<!-- Student Fee Ledger -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/fees/collect" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h2 class="text-xl font-bold text-gray-800">Fee Ledger</h2>
        <p class="text-sm text-gray-500"><?= htmlspecialchars($student['name']) ?> · GR# <?= htmlspecialchars($student['gr_no']) ?></p>
    </div>
    <div class="ml-auto flex items-center gap-2">
        <form method="GET" class="flex items-center gap-2">
            <select name="session_id" onchange="this.form.submit()"
                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                <?php foreach ($sessions as $s): ?>
                <option value="<?= $s['id'] ?>" <?= ($sessionId == $s['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['name']) ?><?= $s['is_current'] ? ' ★' : '' ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
        <a href="<?= BASE_URL ?>/fees/collectForm/<?= $student['id'] ?>?session_id=<?= $sessionId ?>"
           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
            Collect Fee
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Ledger Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Fee</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Period</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Due</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Discount</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Net</th>
                        <th class="text-right text-xs font-semibold text-gray-500 uppercase px-4 py-3">Paid</th>
                        <th class="text-left text-xs font-semibold text-gray-500 uppercase px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <?php if (empty($ledger)): ?>
                    <tr><td colspan="7" class="text-center py-10 text-gray-400 text-sm">
                        No ledger entries found. <a href="<?= BASE_URL ?>/fees/generate" class="text-blue-600 hover:underline">Generate fees</a> first.
                    </td></tr>
                    <?php else:
                        $months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                        $sc = ['paid' => 'bg-green-100 text-green-700', 'partial' => 'bg-yellow-100 text-yellow-700', 'unpaid' => 'bg-red-100 text-red-600'];
                        $totals = ['due'=>0,'discount'=>0,'net'=>0,'paid'=>0];
                    ?>
                    <?php foreach ($ledger as $l):
                        $totals['due'] += $l['amount_due'];
                        $totals['discount'] += $l['discount_amount'];
                        $totals['net'] += $l['net_amount'];
                        $totals['paid'] += $l['paid_amount'];
                    ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2.5 font-medium text-gray-800"><?= htmlspecialchars($l['fee_type_name']) ?></td>
                        <td class="px-4 py-2.5 text-gray-500 text-xs">
                            <?= $l['month'] ? $months[$l['month']] . ' ' . $l['year'] : $l['year'] ?>
                        </td>
                        <td class="px-4 py-2.5 text-right text-gray-600"><?= formatCurrency($l['amount_due']) ?></td>
                        <td class="px-4 py-2.5 text-right text-orange-500">
                            <?= $l['discount_amount'] > 0 ? '-' . formatCurrency($l['discount_amount']) : '—' ?>
                        </td>
                        <td class="px-4 py-2.5 text-right font-medium text-gray-800"><?= formatCurrency($l['net_amount']) ?></td>
                        <td class="px-4 py-2.5 text-right text-green-600"><?= formatCurrency($l['paid_amount']) ?></td>
                        <td class="px-4 py-2.5">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium <?= $sc[$l['status']] ?>">
                                <?= ucfirst($l['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <!-- Totals row -->
                    <tr class="bg-gray-50 border-t-2 border-gray-200">
                        <td colspan="2" class="px-4 py-2.5 font-bold text-gray-700">Totals</td>
                        <td class="px-4 py-2.5 text-right font-bold text-gray-700"><?= formatCurrency($totals['due']) ?></td>
                        <td class="px-4 py-2.5 text-right font-bold text-orange-500">
                            <?= $totals['discount'] > 0 ? '-' . formatCurrency($totals['discount']) : '—' ?>
                        </td>
                        <td class="px-4 py-2.5 text-right font-bold text-gray-800"><?= formatCurrency($totals['net']) ?></td>
                        <td class="px-4 py-2.5 text-right font-bold text-green-600"><?= formatCurrency($totals['paid']) ?></td>
                        <td class="px-4 py-2.5">
                            <?php $balance = $totals['net'] - $totals['paid']; ?>
                            <span class="text-xs font-bold <?= $balance > 0 ? 'text-red-600' : 'text-green-600' ?>">
                                <?= $balance > 0 ? 'Bal: ' . formatCurrency($balance) : '✓ Cleared' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Sidebar -->
    <div class="space-y-4">
        <!-- Fee Category Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h3 class="font-semibold text-gray-800 text-sm mb-3">Fee Category</h3>
            <?php if ($feeCat): ?>
            <div class="mb-3">
                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">
                    <?= htmlspecialchars($feeCat['category_name']) ?>
                </span>
                <?php if ($feeCat['discount_type'] !== 'none'): ?>
                <p class="text-xs text-gray-500 mt-2">
                    Discount: <?= $feeCat['discount_type'] === 'percentage'
                        ? $feeCat['discount_value'] . '%'
                        : formatCurrency($feeCat['discount_value']) . ' fixed' ?>
                </p>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <p class="text-xs text-gray-400 mb-3">No category set (Full Fee applies)</p>
            <?php endif; ?>

            <!-- Change Category Form -->
            <form method="POST" action="<?= BASE_URL ?>/fees/setCategory" class="border-t border-gray-100 pt-3">
                <?= csrfField() ?>
                <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                <input type="hidden" name="session_id" value="<?= $sessionId ?>">
                <div class="space-y-2">
                    <select name="fee_category_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                        <?php foreach ($feeCategories as $fc): ?>
                        <option value="<?= $fc['id'] ?>" <?= ($feeCat && $feeCat['fee_category_id'] == $fc['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($fc['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="custom_amount" step="0.01" min="0"
                           placeholder="Custom amount (optional)"
                           value="<?= $feeCat['custom_amount'] ?? '' ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs focus:outline-none focus:border-blue-500">
                    <button type="submit"
                            class="w-full bg-purple-600 hover:bg-purple-700 text-white text-xs font-medium py-2 rounded-lg">
                        Update Category
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick links -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h3 class="font-semibold text-gray-800 text-sm mb-3">Quick Links</h3>
            <div class="space-y-2">
                <a href="<?= BASE_URL ?>/students/profile/<?= $student['id'] ?>"
                   class="block text-xs text-blue-600 hover:underline">→ Student Profile</a>
                <a href="<?= BASE_URL ?>/fees/collectForm/<?= $student['id'] ?>?session_id=<?= $sessionId ?>"
                   class="block text-xs text-blue-600 hover:underline">→ Collect Fee</a>
                <a href="<?= BASE_URL ?>/fees/outstanding?session_id=<?= $sessionId ?>"
                   class="block text-xs text-blue-600 hover:underline">→ Outstanding List</a>
            </div>
        </div>
    </div>
</div>
