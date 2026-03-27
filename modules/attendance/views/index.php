<!-- Attendance Index -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Attendance</h2>
    <p class="text-sm text-gray-500 mt-0.5">Mark and review daily attendance</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5 max-w-3xl mb-8">

    <!-- Student Attendance -->
    <a href="<?= BASE_URL ?>/attendance/students"
       class="group bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-blue-300 hover:shadow-md transition-all">
        <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-blue-200 transition-colors">
            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-1">Student Attendance</h3>
        <p class="text-sm text-gray-500 mb-3">Mark daily attendance class by class</p>
        <div class="flex items-center text-sm font-medium text-blue-600">
            Mark Today <span class="ml-1">→</span>
        </div>
    </a>

    <!-- Staff Attendance -->
    <a href="<?= BASE_URL ?>/attendance/staff"
       class="group bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-green-300 hover:shadow-md transition-all">
        <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-green-200 transition-colors">
            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-1">Staff Attendance</h3>
        <p class="text-sm text-gray-500 mb-3">Mark daily attendance for all staff</p>
        <div class="flex items-center text-sm font-medium text-green-600">
            Mark Today <span class="ml-1">→</span>
        </div>
    </a>

    <!-- Student Report -->
    <a href="<?= BASE_URL ?>/attendance/report"
       class="group bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-purple-300 hover:shadow-md transition-all">
        <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-purple-200 transition-colors">
            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-1">Student Report</h3>
        <p class="text-sm text-gray-500 mb-3">Monthly class-wise attendance summary</p>
        <div class="flex items-center text-sm font-medium text-purple-600">
            View Report <span class="ml-1">→</span>
        </div>
    </a>

    <!-- Staff Report -->
    <a href="<?= BASE_URL ?>/attendance/staffReport"
       class="group bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:border-yellow-300 hover:shadow-md transition-all">
        <div class="w-14 h-14 bg-yellow-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-yellow-200 transition-colors">
            <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-800 text-lg mb-1">Staff Report</h3>
        <p class="text-sm text-gray-500 mb-3">Monthly staff attendance summary</p>
        <div class="flex items-center text-sm font-medium text-yellow-600">
            View Report <span class="ml-1">→</span>
        </div>
    </a>
</div>

<p class="text-sm text-gray-400">Today: <span class="font-medium text-gray-600"><?= date('l, d F Y') ?></span></p>
