<!-- Transfer Certificate -->
<?php $extraHead = '<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; }
    #main-content { margin-left: 0 !important; padding: 0 !important; }
    .tc-box { box-shadow: none !important; border: 2px solid #333 !important; max-width: 100% !important; }
}
</style>'; ?>

<div class="no-print flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="<?= BASE_URL ?>/students/profile/<?= $student['id'] ?>" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>
        <h2 class="text-xl font-bold text-gray-800">Transfer Certificate</h2>
    </div>
    <div class="flex items-center gap-2">
        <?php if (!$tc['tc_issued']): ?>
        <form method="POST" action="<?= BASE_URL ?>/students/issueTc/<?= $student['id'] ?>">
            <?= csrfField() ?>
            <button type="submit" onclick="return confirm('Mark TC as officially issued?')"
                    class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded-lg">
                Mark as Issued
            </button>
        </form>
        <?php else: ?>
        <span class="px-3 py-1.5 bg-green-100 text-green-700 text-sm font-medium rounded-lg">
            ✓ Issued on <?= formatDate($tc['tc_date']) ?>
        </span>
        <?php endif; ?>
        <button onclick="window.print()"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Print TC
        </button>
    </div>
</div>

<!-- TC Document -->
<div class="tc-box bg-white rounded-xl shadow-sm border border-gray-200 max-w-2xl mx-auto p-10">

    <!-- Header -->
    <div class="text-center border-b-2 border-gray-800 pb-5 mb-6">
        <?php $logo = setting('school_logo'); ?>
        <?php if ($logo && file_exists(UPLOAD_PATH . '/logos/' . $logo)): ?>
        <img src="<?= BASE_URL ?>/storage/uploads/logos/<?= htmlspecialchars($logo) ?>"
             alt="Logo" class="h-16 w-auto object-contain mx-auto mb-2">
        <?php endif; ?>
        <h1 class="text-2xl font-bold text-gray-900 uppercase tracking-wide">
            <?= htmlspecialchars(setting('school_name')) ?>
        </h1>
        <?php if (setting('school_address')): ?>
        <p class="text-sm text-gray-600 mt-1"><?= htmlspecialchars(setting('school_address')) ?></p>
        <?php endif; ?>
        <?php if (setting('school_phone')): ?>
        <p class="text-sm text-gray-600">Phone: <?= htmlspecialchars(setting('school_phone')) ?></p>
        <?php endif; ?>
        <div class="mt-3">
            <span class="text-xl font-bold tracking-widest uppercase text-gray-800 border-b-2 border-gray-800 pb-0.5">
                Transfer Certificate
            </span>
        </div>
    </div>

    <!-- TC Number & Date -->
    <div class="flex justify-between text-sm mb-6">
        <p><span class="font-semibold">TC No:</span> TC-<?= str_pad($student['id'], 4, '0', STR_PAD_LEFT) ?></p>
        <p><span class="font-semibold">Date:</span> <?= formatDate($tc['tc_date'] ?? date('Y-m-d')) ?></p>
    </div>

    <!-- Body -->
    <div class="text-sm leading-8 text-gray-800 space-y-3">
        <p>
            This is to certify that <strong><?= htmlspecialchars($student['name']) ?></strong>,
            son/daughter of <strong><?= htmlspecialchars($student['father_name'] ?? '—') ?></strong>,
            <?php if (!empty($student['date_of_birth'])): ?>
            born on <strong><?= formatDate($student['date_of_birth']) ?></strong>,
            <?php endif; ?>
            was a student of this institution.
        </p>

        <table class="w-full text-sm border-collapse mt-4">
            <?php
            $rows = [
                ['GR Number',         $student['gr_no'] ?? '—'],
                ['Class Last Attended', $lastClass['name'] ?? '—'],
                ['Session',            $lastSession['name'] ?? '—'],
                ['Admission Date',     $tc['admission_date'] ? formatDate($tc['admission_date']) : '—'],
                ['Date of Leaving',    $tc['leaving_date'] ? formatDate($tc['leaving_date']) : formatDate(date('Y-m-d'))],
                ['Reason for Leaving', $tc['leaving_reason'] ?: 'Transfer'],
                ['Conduct',            'Good'],
                ['Character',         'Good'],
            ];
            foreach ($rows as $row):
            ?>
            <tr class="border-b border-gray-100">
                <td class="py-1.5 font-semibold text-gray-700 w-48"><?= $row[0] ?></td>
                <td class="py-1.5 text-gray-400 w-4">:</td>
                <td class="py-1.5 font-medium"><?= htmlspecialchars($row[1]) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <?php if (!empty($tc['remarks'])): ?>
        <p class="mt-3"><span class="font-semibold">Remarks:</span> <?= htmlspecialchars($tc['remarks']) ?></p>
        <?php endif; ?>

        <p class="mt-4 text-gray-600">
            He/She has paid all dues and no dues are outstanding against him/her.
        </p>
    </div>

    <!-- Signatures -->
    <div class="grid grid-cols-3 gap-6 mt-12 pt-6 border-t border-gray-200 text-center text-sm">
        <div>
            <p class="border-t border-gray-800 pt-2 mt-8 text-gray-600">Class Teacher</p>
        </div>
        <div>
            <p class="border-t border-gray-800 pt-2 mt-8 text-gray-600">Stamp</p>
        </div>
        <div>
            <p class="border-t border-gray-800 pt-2 mt-8 text-gray-600">Principal</p>
        </div>
    </div>
</div>
