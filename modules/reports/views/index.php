<!-- Reports Index -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Reports</h2>
    <p class="text-sm text-gray-500 mt-0.5">Generate and print system reports</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
    <?php
    $cards = [
        [
            'title' => 'Student List',
            'desc'  => 'Printable list of students by class and session',
            'url'   => BASE_URL . '/reports/students',
            'color' => 'blue',
            'icon'  => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
        ],
        [
            'title' => 'Fee Collection',
            'desc'  => 'Receipts issued within a date range',
            'url'   => BASE_URL . '/reports/feeCollection',
            'color' => 'green',
            'icon'  => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z',
        ],
        [
            'title' => 'Outstanding Fees',
            'desc'  => 'Students with pending fee balances',
            'url'   => BASE_URL . '/fees/outstanding',
            'color' => 'red',
            'icon'  => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'title' => 'Salary Report',
            'desc'  => 'Monthly payroll summary for all staff',
            'url'   => BASE_URL . '/reports/salary',
            'color' => 'purple',
            'icon'  => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'title' => 'Attendance Report',
            'desc'  => 'Monthly class-wise student attendance',
            'url'   => BASE_URL . '/attendance/report',
            'color' => 'yellow',
            'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        ],
        [
            'title' => 'GR Register',
            'desc'  => 'General Register of enrolled students',
            'url'   => BASE_URL . '/students/grRegister',
            'color' => 'gray',
            'icon'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        ],
    ];

    $colors = [
        'blue'   => ['bg' => 'bg-blue-100',   'icon' => 'text-blue-600',   'hover' => 'hover:border-blue-300',   'link' => 'text-blue-600'],
        'green'  => ['bg' => 'bg-green-100',  'icon' => 'text-green-600',  'hover' => 'hover:border-green-300',  'link' => 'text-green-600'],
        'red'    => ['bg' => 'bg-red-100',    'icon' => 'text-red-600',    'hover' => 'hover:border-red-300',    'link' => 'text-red-600'],
        'purple' => ['bg' => 'bg-purple-100', 'icon' => 'text-purple-600', 'hover' => 'hover:border-purple-300', 'link' => 'text-purple-600'],
        'yellow' => ['bg' => 'bg-yellow-100', 'icon' => 'text-yellow-600', 'hover' => 'hover:border-yellow-300', 'link' => 'text-yellow-600'],
        'gray'   => ['bg' => 'bg-gray-100',   'icon' => 'text-gray-600',   'hover' => 'hover:border-gray-300',   'link' => 'text-gray-600'],
    ];
    ?>

    <?php foreach ($cards as $card):
        $c = $colors[$card['color']];
    ?>
    <a href="<?= $card['url'] ?>"
       class="group bg-white rounded-xl shadow-sm border border-gray-100 p-5 <?= $c['hover'] ?> hover:shadow-md transition-all">
        <div class="w-12 h-12 <?= $c['bg'] ?> rounded-xl flex items-center justify-center mb-3">
            <svg class="w-6 h-6 <?= $c['icon'] ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="<?= $card['icon'] ?>"/>
            </svg>
        </div>
        <h3 class="font-bold text-gray-800 mb-1"><?= $card['title'] ?></h3>
        <p class="text-sm text-gray-500 mb-3"><?= $card['desc'] ?></p>
        <span class="text-sm font-medium <?= $c['link'] ?>">View Report →</span>
    </a>
    <?php endforeach; ?>
</div>
