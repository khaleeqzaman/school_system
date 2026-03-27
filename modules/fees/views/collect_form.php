<!-- Collect Fee Form for a specific student -->
<div class="flex items-center gap-3 mb-6">
    <a href="<?= BASE_URL ?>/fees/collect?session_id=<?= $sessionId ?>" class="text-gray-400 hover:text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <h2 class="text-xl font-bold text-gray-800">Collect Fee</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: Student Info + Collection Form -->
    <div class="lg:col-span-2 space-y-5">

        <!-- Student Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-xl font-bold text-blue-600 flex-shrink-0">
                <?= strtoupper(substr($student['name'], 0, 1)) ?>
            </div>
            <div class="flex-1">
                <p class="font-bold text-gray-800"><?= htmlspecialchars($student['name']) ?></p>
                <p class="text-sm text-gray-500"><?= htmlspecialchars($student['father_name']) ?></p>
                <div class="flex items-center gap-3 mt-1 text-xs">
                    <span class="font-mono text-blue-600">GR# <?= htmlspecialchars($student['gr_no']) ?></span>
                    <span class="text-gray-400"><?= htmlspecialchars($student['class_name'] ?? '') ?><?= $student['section_name'] ? ' - ' . $student['section_name'] : '' ?></span>
                    <?php if ($feeCat): ?>
                    <span class="px-2 py-0.5 bg-purple-100 text-purple-700 rounded-full font-medium">
                        <?= htmlspecialchars($feeCat['category_name']) ?>
                    </span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="<?= BASE_URL ?>/fees/ledger/<?= $student['id'] ?>?session_id=<?= $sessionId ?>"
                   class="text-xs px-3 py-1.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50">Ledger</a>
                <a href="<?= BASE_URL ?>/students/profile/<?= $student['id'] ?>"
                   class="text-xs px-3 py-1.5 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50">Profile</a>
            </div>
        </div>

        <!-- Unpaid Entries -->
        <?php if (empty($unpaid)): ?>
        <div class="bg-green-50 border border-green-100 rounded-xl p-8 text-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <p class="font-semibold text-green-800">All fees paid!</p>
            <p class="text-sm text-green-600 mt-1">No outstanding dues for this student in this session.</p>
        </div>
        <?php else: ?>
        <form method="POST" action="<?= BASE_URL ?>/fees/processPayment" id="payment-form">
            <?= csrfField() ?>
            <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
            <input type="hidden" name="session_id" value="<?= $sessionId ?>">

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Outstanding Dues</h3>
                    <button type="button" onclick="selectAll()" class="text-xs text-blue-600 hover:underline">Select All</button>
                </div>
                <div class="divide-y divide-gray-50">
                    <?php
                    $months = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    foreach ($unpaid as $u):
                        $balance = (float)$u['balance'];
                    ?>
                    <div class="flex items-center gap-3 px-5 py-3.5 hover:bg-gray-50" id="row-<?= $u['id'] ?>">
                        <input type="checkbox" id="cb-<?= $u['id'] ?>" class="entry-cb w-4 h-4 rounded text-blue-600"
                               onchange="toggleRow(<?= $u['id'] ?>, <?= $balance ?>)"
                               data-amount="<?= $balance ?>">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-800">
                                <?= htmlspecialchars($u['fee_type_name']) ?>
                                <?php if ($u['month']): ?>
                                <span class="text-gray-400">— <?= $months[$u['month']] ?> <?= $u['year'] ?></span>
                                <?php endif; ?>
                            </p>
                            <div class="flex items-center gap-3 mt-0.5 text-xs text-gray-400">
                                <span>Due: <?= formatCurrency($u['net_amount']) ?></span>
                                <?php if ($u['paid_amount'] > 0): ?>
                                <span class="text-green-500">Paid: <?= formatCurrency($u['paid_amount']) ?></span>
                                <?php endif; ?>
                                <span class="text-red-500 font-medium">Balance: <?= formatCurrency($balance) ?></span>
                                <?php if ($u['due_date']): ?>
                                <span>Due: <?= formatDate($u['due_date']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <input type="number" step="0.01" min="0" max="<?= $balance ?>"
                               name="pay[<?= $u['id'] ?>]"
                               id="amt-<?= $u['id'] ?>"
                               placeholder="<?= number_format($balance, 2) ?>"
                               disabled
                               class="w-28 text-right px-3 py-1.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-blue-500 disabled:bg-gray-50 disabled:text-gray-400">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Payment Details -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mt-4">
                <h3 class="font-semibold text-gray-800 mb-4">Payment Details</h3>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Payment Date</label>
                        <input type="date" name="payment_date" value="<?= date('Y-m-d') ?>"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Payment Method</label>
                        <select name="payment_method"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500">
                            <option value="cash">Cash</option>
                            <option value="bank">Bank Transfer</option>
                            <option value="cheque">Cheque</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Bank Reference <span class="text-gray-400 text-xs">(optional)</span></label>
                        <input type="text" name="bank_reference" placeholder="Cheque / Transaction No."
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Notes <span class="text-gray-400 text-xs">(optional)</span></label>
                        <input type="text" name="notes"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                <!-- Total -->
                <div class="flex items-center justify-between py-3 border-t border-gray-100">
                    <span class="font-semibold text-gray-700">Total to Collect</span>
                    <span id="total-display" class="text-xl font-bold text-green-600">0.00</span>
                </div>

                <button type="submit" id="submit-btn" disabled
                        class="w-full bg-green-600 hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold py-3 rounded-lg text-sm mt-2 transition-colors">
                    Confirm &amp; Generate Receipt
                </button>
            </div>
        </form>
        <?php endif; ?>
    </div>

    <!-- Right: Recent receipts for this student -->
    <div class="space-y-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h3 class="font-semibold text-gray-800 text-sm mb-3">Full Year Summary</h3>
            <?php
            $totalDue = 0; $totalPaid = 0;
            foreach ($ledger as $l) { $totalDue += $l['net_amount']; $totalPaid += $l['paid_amount']; }
            $totalBalance = $totalDue - $totalPaid;
            ?>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Due</span>
                    <span class="font-medium"><?= formatCurrency($totalDue) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Total Paid</span>
                    <span class="font-medium text-green-600"><?= formatCurrency($totalPaid) ?></span>
                </div>
                <div class="flex justify-between border-t pt-2">
                    <span class="font-semibold text-gray-700">Balance</span>
                    <span class="font-bold <?= $totalBalance > 0 ? 'text-red-600' : 'text-green-600' ?>"><?= formatCurrency($totalBalance) ?></span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <h3 class="font-semibold text-gray-800 text-sm mb-3">Fee Breakdown</h3>
            <?php if (empty($ledger)): ?>
            <p class="text-xs text-gray-400">No ledger entries. Generate fees first.</p>
            <?php else: ?>
            <div class="space-y-1.5 max-h-64 overflow-y-auto">
                <?php foreach ($ledger as $l):
                    $m = ['','Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                    $sc = ['paid' => 'text-green-500', 'partial' => 'text-yellow-500', 'unpaid' => 'text-red-400'];
                ?>
                <div class="flex items-center justify-between text-xs py-1 border-b border-gray-50">
                    <div>
                        <span class="text-gray-700"><?= htmlspecialchars($l['fee_type_name']) ?></span>
                        <?php if ($l['month']): ?>
                        <span class="text-gray-400"> <?= $m[$l['month']] ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="text-right">
                        <span class="<?= $sc[$l['status']] ?> font-medium"><?= ucfirst($l['status']) ?></span>
                        <span class="text-gray-500 ml-2"><?= formatCurrency($l['net_amount']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
let runningTotal = 0;

function toggleRow(id, maxAmount) {
    const cb  = document.getElementById('cb-' + id);
    const inp = document.getElementById('amt-' + id);
    if (cb.checked) {
        inp.disabled = false;
        inp.value    = maxAmount.toFixed(2);
        inp.focus();
    } else {
        inp.disabled = true;
        inp.value    = '';
    }
    recalcTotal();
}

function selectAll() {
    document.querySelectorAll('.entry-cb').forEach(cb => {
        if (!cb.checked) {
            cb.checked = true;
            const id = cb.id.replace('cb-', '');
            toggleRow(id, parseFloat(cb.dataset.amount));
        }
    });
}

function recalcTotal() {
    let total = 0;
    document.querySelectorAll('input[name^="pay["]').forEach(inp => {
        if (!inp.disabled && inp.value) total += parseFloat(inp.value) || 0;
    });
    document.getElementById('total-display').textContent = total.toFixed(2);
    document.getElementById('submit-btn').disabled = total <= 0;
}

document.querySelectorAll('input[name^="pay["]').forEach(inp => {
    inp.addEventListener('input', recalcTotal);
});
</script>
