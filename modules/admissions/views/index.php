<!-- Admissions Index - Choose Type -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">New Admission</h2>
    <p class="text-sm text-gray-500 mt-0.5">Select the type of admission to proceed</p>
</div>

<?php if (!$activeSession): ?>
<div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-6">
    <div class="flex items-start gap-3">
        <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <div>
            <p class="font-medium text-yellow-800">No Active Session</p>
            <p class="text-sm text-yellow-700 mt-0.5">You must activate an academic session before admitting students.</p>
            <a href="<?= BASE_URL ?>/sessions/index" class="text-sm font-medium text-yellow-800 underline mt-2 inline-block">Go to Sessions →</a>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl">

    <!-- Pre-School Admission -->
    <a href="<?= BASE_URL ?>/admissions/preAdmission"
       class="group bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-yellow-300 hover:shadow-md transition-all">
        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-yellow-200 transition-colors">
            <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-1">Pre-School Admission</h3>
        <p class="text-sm text-gray-500 mb-3">For Nursery, KG-1, and KG-2 students</p>
        <ul class="text-xs text-gray-400 space-y-1">
            <li class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span>
                No GR number assigned
            </li>
            <li class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span>
                Auto roll number per class
            </li>
            <li class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-yellow-400 rounded-full"></span>
                Classes: Nursery, KG-1, KG-2
            </li>
        </ul>
        <div class="mt-4 flex items-center text-sm font-medium text-yellow-600 group-hover:gap-2 transition-all">
            Start Admission <span class="ml-1">→</span>
        </div>
    </a>

    <!-- GR Admission -->
    <a href="<?= BASE_URL ?>/admissions/grAdmission"
       class="group bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-blue-300 hover:shadow-md transition-all">
        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-200 transition-colors">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-1">GR Admission</h3>
        <p class="text-sm text-gray-500 mb-3">For Class 1 through Class 8 students</p>
        <ul class="text-xs text-gray-400 space-y-1">
            <li class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full"></span>
                Auto GR number generated
            </li>
            <li class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full"></span>
                Added to General Register
            </li>
            <li class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 bg-blue-400 rounded-full"></span>
                Classes: Class 1 to Class 8
            </li>
        </ul>
        <div class="mt-4 flex items-center text-sm font-medium text-blue-600">
            Start Admission <span class="ml-1">→</span>
        </div>
    </a>
</div>

<?php if ($activeSession): ?>
<p class="text-xs text-gray-400 mt-4">
    Active session: <span class="font-medium text-gray-600"><?= htmlspecialchars($activeSession['name']) ?></span>
</p>
<?php endif; ?>
