<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Dashboard' ?> — <?= htmlspecialchars(setting('school_name', APP_NAME)) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/tailwind.min.css">
    <style>
        * { font-family: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', sans-serif; }

        /* Sidebar */
        #sidebar { transition: width 0.25s ease; }
        #sidebar.collapsed { width: 64px; }
        #sidebar.collapsed .nav-label,
        #sidebar.collapsed .nav-section-title,
        #sidebar.collapsed .school-name { display: none; }
        #sidebar.collapsed .collapsed-logo { display: flex !important; }
        #sidebar.collapsed .nav-item { justify-content: center; padding-left: 0; padding-right: 0; }
        #sidebar.collapsed .nav-item span.icon { margin: 0; }

        /* Scrollbar */
        #sidebar-nav::-webkit-scrollbar { width: 4px; }
        #sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        #sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 2px; }

        /* Active nav item */
        .nav-item.active { background: rgba(255,255,255,0.12); }
        .nav-item:hover:not(.active) { background: rgba(255,255,255,0.07); }

        /* Content area */
        #main-content { transition: margin-left 0.25s ease; }

        @media print {
            #sidebar, #topbar { display: none !important; }
            #main-content { margin-left: 0 !important; }
        }
    </style>
    <?= $extraHead ?? '' ?>
</head>
<body class="bg-gray-100 min-h-screen flex">

<!-- ===================== SIDEBAR ===================== -->
<aside id="sidebar" class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white flex flex-col fixed top-0 left-0 h-screen z-40 shadow-xl">

    <!-- Logo / School Name -->
    <?php $logo = setting('school_logo'); $hasLogo = $logo && file_exists(UPLOAD_PATH . '/logos/' . $logo); ?>
    <div class="border-b border-white/10 flex flex-col items-center justify-center">
        <?php if ($hasLogo): ?>
        <!-- Expanded: large logo -->
        <div class="school-name w-full flex items-center justify-center px-4 py-5">
            <img src="<?= BASE_URL ?>/storage/uploads/logos/<?= htmlspecialchars($logo) ?>"
                 alt="School Logo" class="h-20 w-auto object-contain" style="max-width:180px;">
        </div>
        <!-- Collapsed: small logo -->
        <div class="collapsed-logo w-full hidden items-center justify-center py-3">
            <img src="<?= BASE_URL ?>/storage/uploads/logos/<?= htmlspecialchars($logo) ?>"
                 alt="Logo" class="h-9 w-9 object-contain rounded-lg">
        </div>
        <?php else: ?>
        <!-- Default icon + school name text -->
        <div class="flex items-center gap-3 px-4 py-4 w-full min-h-[72px]">
            <div class="w-9 h-9 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 14l6.16-3.422A12.083 12.083 0 0121 21H3a12.083 12.083 0 012.84-10.422L12 14z"/>
                </svg>
            </div>
            <div class="school-name overflow-hidden">
                <p class="text-sm font-semibold leading-tight truncate"><?= htmlspecialchars(setting('school_name', APP_NAME)) ?></p>
                <p class="text-xs text-slate-400">Management System</p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Session badge -->
    <div class="px-4 py-2 border-b border-white/10">
        <?php
        $currentSession = null;
        try {
            $db = Database::getInstance();
            $stmt = $db->query("SELECT name FROM sessions WHERE is_current = 1 LIMIT 1");
            $currentSession = $stmt->fetchColumn();
        } catch(Exception $e) {}
        ?>
        <div class="nav-label flex items-center gap-2">
            <span class="w-2 h-2 bg-green-400 rounded-full inline-block"></span>
            <span class="text-xs text-slate-300"><?= $currentSession ? htmlspecialchars($currentSession) : 'No active session' ?></span>
        </div>
        <div class="collapsed-only hidden text-center">
            <span class="w-2 h-2 bg-green-400 rounded-full inline-block"></span>
        </div>
    </div>

    <!-- Navigation -->
    <nav id="sidebar-nav" class="flex-1 overflow-y-auto py-3 px-2">

        <?php
        $urlPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $basePath = trim(str_replace(rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/'), '', '/' . $urlPath), '/');
        $urlParts = explode('/', $basePath);
        $currentModule = $urlParts[0] ?: 'dashboard';
        $currentAction = $urlParts[1] ?? 'index';
        $navItems = [
            ['label' => 'MAIN', 'type' => 'section'],
            ['module' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'perm' => null],
            ['label' => 'ACADEMICS', 'type' => 'section'],
            ['module' => 'promotion', 'label' => 'Promotion', 'icon' => 'M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4', 'perm' => 'students.create'],
            ['module' => 'sessions', 'label' => 'Sessions', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'perm' => 'sessions.view'],
            ['module' => 'classes', 'label' => 'Classes', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'perm' => 'classes.view'],
            ['module' => 'subjects', 'label' => 'Subjects', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'perm' => 'subjects.view'],
            ['label' => 'STUDENTS', 'type' => 'section'],
            ['module' => 'admissions', 'label' => 'Admissions', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z', 'perm' => 'students.create'],
            ['module' => 'students', 'label' => 'Students', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'perm' => 'students.view'],
            ['module' => 'students', 'action' => 'grRegister', 'label' => 'GR Register', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'perm' => 'students.view'],
            ['module' => 'attendance', 'label' => 'Attendance', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4', 'perm' => 'attendance.view'],
            ['module' => 'import', 'label' => 'Import Students', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12', 'perm' => 'students.create'],
            ['module' => 'export', 'label' => 'Export / Reports', 'icon' => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4', 'perm' => 'students.view'],
            ['label' => 'FINANCE', 'type' => 'section'],
            ['module' => 'fees', 'label' => 'Fee Management', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z', 'perm' => 'fees.view'],
            ['module' => 'fees', 'action' => 'collect', 'label' => 'Collect Fee', 'icon' => 'M12 4v16m8-8H4', 'perm' => 'fees.collect'],
            ['module' => 'fees', 'action' => 'structure', 'label' => 'Fee Structure', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'perm' => 'fees.manage'],
            ['module' => 'fees', 'action' => 'outstanding', 'label' => 'Outstanding', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', 'perm' => 'fees.view'],
            ['module' => 'payroll', 'label' => 'Payroll', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'perm' => 'payroll.view'],
            ['module' => 'payroll', 'action' => 'generate', 'label' => 'Generate Payroll', 'icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'perm' => 'payroll.manage'],
            ['label' => 'HR', 'type' => 'section'],
            ['module' => 'staff', 'label' => 'Staff / HR', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'perm' => 'staff.view'],
            ['label' => 'SYSTEM', 'type' => 'section'],
            ['module' => 'reports', 'label' => 'Reports', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'perm' => 'reports.view'],
            ['module' => 'users', 'label' => 'Users', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'perm' => 'users.view'],
            ['module' => 'roles', 'label' => 'Roles & Perms', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'perm' => 'settings.manage'],
            ['module' => 'logs', 'label' => 'Activity Log', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'perm' => 'settings.manage'],
            ['module' => 'settings', 'label' => 'Settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z', 'perm' => 'settings.manage'],
        ];

        foreach ($navItems as $item):
            if (isset($item['type']) && $item['type'] === 'section'): ?>
                <p class="nav-section-title text-xs font-semibold text-slate-500 uppercase tracking-wider px-2 pt-4 pb-1"><?= $item['label'] ?></p>
            <?php continue; endif;

            // Permission check
            if ($item['perm'] && !Auth::can($item['perm'])) continue;

            $isActive = $currentModule === $item['module'] &&
                ((!isset($item['action'])) || $currentAction === $item['action']);
            $activeClass = $isActive ? 'active text-white' : 'text-slate-300';
        ?>
            <a href="<?= BASE_URL ?>/<?= $item['module'] ?>/<?= $item['action'] ?? 'index' ?>"
               title="<?= $item['label'] ?>"
               class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg mb-0.5 transition-all duration-150 <?= $activeClass ?>">
                <span class="icon flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="<?= $item['icon'] ?>"/>
                    </svg>
                </span>
                <span class="nav-label text-sm font-medium"><?= $item['label'] ?></span>
                <?php if ($isActive): ?>
                    <span class="nav-label ml-auto w-1.5 h-1.5 bg-blue-400 rounded-full"></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Sidebar Footer -->
    <div class="border-t border-white/10 p-3">
        <div class="flex items-center gap-3 px-2 py-2">
            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0 text-sm font-bold">
                <?= strtoupper(substr(Auth::user()['name'] ?? 'U', 0, 1)) ?>
            </div>
            <div class="nav-label flex-1 overflow-hidden">
                <p class="text-sm font-medium text-white truncate"><?= htmlspecialchars(Auth::user()['name'] ?? '') ?></p>
                <p class="text-xs text-slate-400 truncate"><?= htmlspecialchars(Auth::user()['role_name'] ?? '') ?></p>
            </div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-label text-slate-400 hover:text-red-400 transition-colors" title="Logout">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </a>
        </div>
    </div>
</aside>

<!-- ===================== MAIN WRAPPER ===================== -->
<div id="main-content" class="ml-64 flex-1 flex flex-col min-h-screen transition-all duration-300">

    <!-- ===== TOP NAVBAR ===== -->
    <header id="topbar" class="bg-white border-b border-gray-200 px-6 py-3 flex items-center gap-4 sticky top-0 z-30 shadow-sm">
        <!-- Toggle Sidebar -->
        <button onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-700 p-1 rounded flex-shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <!-- Page Title -->
        <nav class="text-sm text-gray-500 flex-shrink-0">
            <span class="font-medium text-gray-800"><?= $pageTitle ?? 'Dashboard' ?></span>
        </nav>
        <!-- School Name — centered, truncated -->
        <div class="flex-1 text-center px-4 min-w-0">
            <span class="text-sm font-bold text-gray-700 truncate block"><?= htmlspecialchars(setting('school_name', APP_NAME)) ?></span>
        </div>
        <div class="flex items-center gap-3 flex-shrink-0">
            <!-- Current date -->
            <span class="text-xs text-gray-400 hidden lg:block whitespace-nowrap"><?= date('d M Y') ?></span>
            <!-- Profile -->
            <a href="<?= BASE_URL ?>/profile/index"
               class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-blue-600 transition-colors" title="My Profile">
                <div class="w-7 h-7 bg-blue-600 rounded-full flex items-center justify-center">
                    <span class="text-xs font-bold text-white"><?= strtoupper(substr(Auth::user()["name"] ?? "U", 0, 1)) ?></span>
                </div>
                <span class="hidden sm:inline text-xs font-medium text-gray-700"><?= htmlspecialchars(Auth::user()["name"] ?? "") ?></span>
            </a>
            <!-- Logout -->
            <a href="<?= BASE_URL ?>/auth/logout"
               class="flex items-center gap-1.5 text-sm text-gray-500 hover:text-red-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="hidden sm:inline">Logout</span>
            </a>
        </div>
    </header>

    <!-- ===== PAGE CONTENT ===== -->
    <main class="flex-1 p-6">
        <!-- Flash Messages -->
        <?= flashAlert() ?>

        <?= $content ?? '' ?>
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-white border-t border-gray-200 px-6 py-3 text-center text-xs text-gray-400">
        &copy; <?= date('Y') ?> <?= htmlspecialchars(setting('school_name', APP_NAME)) ?> — Developed by <span class="text-gray-500">Khaleeq Zaman Soomro</span>
    </footer>
</div>

<script>
    // Sidebar toggle
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    let collapsed = localStorage.getItem('sidebar_collapsed') === 'true';

    function applySidebarState() {
        if (collapsed) {
            sidebar.classList.add('collapsed');
            sidebar.style.width = '64px';
            mainContent.style.marginLeft = '64px';
        } else {
            sidebar.classList.remove('collapsed');
            sidebar.style.width = '256px';
            mainContent.style.marginLeft = '256px';
        }
    }

    function toggleSidebar() {
        collapsed = !collapsed;
        localStorage.setItem('sidebar_collapsed', collapsed);
        applySidebarState();
    }

    // Apply on load
    applySidebarState();
</script>
<?= $extraScript ?? '' ?>
</body>
</html>
