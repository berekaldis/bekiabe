<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Portal — Bekiabe Trading PLC')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/brand/bekiabe-favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/bekiabe-favicon.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            if (localStorage.getItem('bekiabe_admin_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ict-admin bg-[var(--ict-bg)] text-[var(--ict-text)] antialiased">
    @php
        $pendingInqCount = 0;
        try {
            $pendingInqCount = \App\Models\ContactInquiry::where('status', 'pending')->count();
        } catch (\Throwable) {
        }

        $sections = [
            [
                'id' => 'dashboard',
                'label' => 'Dashboard',
                'items' => [
                    ['route' => 'admin.overview', 'match' => 'admin.overview', 'label' => 'Overview', 'perm' => 'dashboard.overview', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Operations Analytics', 'perm' => 'dashboard.analytics', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['route' => 'admin.analytics.index', 'match' => 'admin.analytics.*', 'label' => 'Google Analytics', 'perm' => 'analytics.google|dashboard.analytics|seo.manage', 'icon' => 'M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ],
            ],
            [
                'id' => 'catalog',
                'label' => 'Catalog & Orders',
                'items' => [
                    ['route' => 'admin.products.index', 'match' => 'admin.products.*', 'label' => 'Products', 'perm' => 'products.view', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                    ['route' => 'admin.orders.index', 'match' => 'admin.orders.*', 'label' => 'Wholesale Orders', 'perm' => 'orders.view', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['route' => 'admin.services.index', 'match' => 'admin.services.*', 'label' => 'Services', 'perm' => 'services.manage', 'icon' => 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ],
            ],
            [
                'id' => 'community',
                'label' => 'Partners & Inquiries',
                'items' => [
                    ['route' => 'admin.inquiries.index', 'match' => 'admin.inquiries.*', 'label' => 'Inquiries', 'perm' => 'inquiries.view', 'badge' => $pendingInqCount > 0 ? (string) $pendingInqCount : null, 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['route' => 'admin.partners.index', 'match' => 'admin.partners.*', 'label' => 'Partners', 'perm' => 'partners.view', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ],
            ],
            [
                'id' => 'system',
                'label' => 'System Administration',
                'items' => [
                    ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Users', 'perm' => 'users.view', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                    ['route' => 'admin.roles.index', 'match' => 'admin.roles.*', 'label' => 'Roles', 'perm' => 'roles.view', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ['route' => 'admin.permissions.index', 'match' => 'admin.permissions.*', 'label' => 'Permissions', 'perm' => 'permissions.view', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ['route' => 'admin.content.index', 'match' => 'admin.content.*', 'label' => 'Site Content & SEO', 'perm' => 'content.manage|seo.manage', 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                    ['route' => 'admin.settings.index', 'match' => 'admin.settings.*', 'label' => 'Company Settings', 'perm' => 'settings.company', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                ],
            ],
        ];

        $authUser = auth()->user();
        $sections = collect($sections)->map(function ($sec) use ($authUser) {
            $sec['items'] = collect($sec['items'])->filter(function ($item) use ($authUser) {
                return empty($item['perm']) || $authUser->hasPermission($item['perm']);
            })->values()->all();

            return $sec;
        })->filter(fn ($sec) => count($sec['items']) > 0)->values()->all();
    @endphp

    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="admin-sidebar-backdrop" class="hidden fixed inset-0 z-40 bg-black/50 backdrop-blur-[1px] lg:hidden" onclick="closeMobileSidebar()"></div>

        <!-- ICT-Portal Style Fixed Viewport Collapsible Sidebar -->
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 h-dvh -translate-x-full lg:translate-x-0 bg-[var(--ict-sidebar)] border-r border-[var(--ict-border)] transition-all duration-200 flex flex-col shrink-0">
            <!-- Brand Header -->
            <div class="h-14 px-3.5 flex items-center justify-between border-b border-[var(--ict-border)] shrink-0">
                <a href="{{ route('admin.overview') }}" class="sidebar-brand-link flex items-center gap-2.5 min-w-0 flex-1" title="Bekiabe Trading Admin Portal">
                    <span class="h-8 w-8 rounded-full bg-[#10241D] ring-1 ring-amber-500/40 p-0.5 flex items-center justify-center shrink-0 overflow-hidden">
                        <img src="{{ asset('images/brand/bekiabe-logo.png') }}" alt="Bekiabe Logo" class="h-full w-full object-contain rounded-full">
                    </span>
                    <div class="sidebar-label min-w-0">
                        <p class="text-sm font-bold text-[var(--ict-text)] truncate leading-tight">Bekiabe Portal</p>
                        <p class="text-[11px] text-amber-700 dark:text-amber-400 font-medium truncate">Management System</p>
                    </div>
                </a>
                <button type="button" onclick="closeMobileSidebar()" class="lg:hidden rounded-md p-1.5 text-[var(--ict-muted)] hover:bg-[var(--ict-accent)]" aria-label="Close Sidebar">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Scrollable Collapsible Sections -->
            <div class="flex-1 min-h-0 overflow-y-auto px-2.5 py-3 space-y-4">
                @foreach($sections as $section)
                    @php
                        $sectionHasActive = collect($section['items'])->contains(fn ($it) => request()->routeIs($it['match']));
                    @endphp
                    <div class="space-y-1" data-sidebar-group="{{ $section['id'] }}">
                        <button type="button"
                                onclick="toggleSidebarGroup('{{ $section['id'] }}')"
                                class="sidebar-section-header w-full flex items-center justify-between px-2.5 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-[var(--ict-muted)] hover:text-[var(--ict-text)] rounded-md transition-colors">
                            <span>{{ $section['label'] }}</span>
                            <svg class="sidebar-chevron h-3.5 w-3.5 transition-transform duration-200 {{ $sectionHasActive ? 'rotate-90' : '' }}" data-group-chevron="{{ $section['id'] }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>

                        <nav id="sidebar-group-{{ $section['id'] }}" class="sidebar-sublist space-y-0.5">
                            @foreach($section['items'] as $item)
                                @php $active = request()->routeIs($item['match']); @endphp
                                <a href="{{ route($item['route']) }}"
                                   title="{{ $item['label'] }}"
                                   class="sidebar-nav-link flex items-center justify-between gap-2.5 rounded-lg px-2.5 py-2 text-sm transition-colors {{ $active ? 'bg-amber-700/12 text-amber-900 dark:text-amber-200 font-semibold border border-amber-700/20' : 'text-[var(--ict-muted)] hover:bg-[var(--ict-accent)] hover:text-[var(--ict-text)] font-medium border border-transparent' }}">
                                    <span class="flex items-center gap-2.5 min-w-0">
                                        <svg class="h-4 w-4 shrink-0 {{ $active ? 'text-amber-700 dark:text-amber-400' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                                        </svg>
                                        <span class="sidebar-label truncate">{{ $item['label'] }}</span>
                                    </span>
                                    @if(! empty($item['badge']))
                                        <span class="sidebar-label rounded-full bg-amber-600 text-white px-1.5 py-0.5 text-[10px] font-bold leading-none">{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </nav>
                    </div>
                @endforeach
            </div>

            <!-- User Footer (Pinned cleanly to bottom of sidebar) -->
            <div class="sticky bottom-0 z-10 p-2.5 border-t border-[var(--ict-border)] bg-[var(--ict-sidebar)] shrink-0 mt-auto">
                <div class="sidebar-user-box flex items-center justify-between gap-2 rounded-lg bg-[var(--ict-card)] border border-[var(--ict-border)] px-2.5 py-2 shadow-2xs">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="h-8 w-8 rounded-full bg-amber-700 text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(auth()->user()->full_name ?: auth()->user()->username, 0, 1)) }}
                        </span>
                        <div class="sidebar-user-meta min-w-0">
                            <p class="text-xs font-semibold text-[var(--ict-text)] truncate leading-tight">{{ auth()->user()->full_name ?: auth()->user()->username }}</p>
                            <p class="text-[11px] text-[var(--ict-muted)] truncate capitalize">{{ auth()->user()->role ?? 'admin' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}" class="sidebar-logout-form shrink-0">
                        @csrf
                        <button type="submit" title="Sign out" aria-label="Sign out" class="rounded-md p-1.5 text-[var(--ict-muted)] hover:bg-red-500/10 hover:text-red-600 dark:hover:text-red-400 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Content -->
        <div id="admin-main" class="flex-1 min-w-0 flex flex-col min-h-screen lg:pl-64 transition-[padding] duration-200">
            <!-- ICT-Portal Sticky Header with Sidebar Trigger & Breadcrumbs -->
            <header class="min-h-14 border-b border-[var(--ict-border)] px-3 sm:px-6 py-2 flex flex-wrap items-center justify-between gap-2 sm:gap-4 bg-[var(--ict-bg)]/85 backdrop-blur-sm sticky top-0 z-30">
                <div class="flex items-center gap-2.5 min-w-0">
                    <!-- Unified Sidebar Trigger (Mobile Drawer + Desktop Collapse) -->
                    <button type="button" onclick="handleSidebarTrigger()" title="Toggle Sidebar" class="rounded-md p-1.5 text-[var(--ict-muted)] hover:bg-[var(--ict-accent)] hover:text-[var(--ict-text)] transition-colors -ml-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <line x1="9" y1="3" x2="9" y2="21"/>
                        </svg>
                    </button>
                    <div class="h-4 w-px bg-[var(--ict-border)] shrink-0"></div>
                    <nav class="flex items-center gap-1.5 text-sm text-[var(--ict-muted)] truncate">
                        <a href="{{ route('admin.overview') }}" class="hover:text-[var(--ict-text)]">Dashboard</a>
                        <span>&rsaquo;</span>
                        <span class="font-semibold text-[var(--ict-text)] truncate">@yield('breadcrumb', 'Overview')</span>
                    </nav>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @yield('header_actions')
                    <button type="button" onclick="toggleAdminTheme()" title="Toggle Dark/Light Theme" class="rounded-md border border-[var(--ict-border)] bg-[var(--ict-card)] px-2.5 py-1.5 text-xs font-medium text-[var(--ict-text)] hover:bg-[var(--ict-accent)] transition-colors">
                        Theme
                    </button>
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 rounded-md border border-[var(--ict-border)] bg-[var(--ict-card)] px-3 py-1.5 text-xs font-medium text-[var(--ict-text)] hover:bg-[var(--ict-accent)] transition-colors">
                        Public Site
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @if(session('success'))
                    <div id="flash-toast" class="mb-5 rounded-lg border border-emerald-300 bg-emerald-50 dark:bg-emerald-950/50 dark:border-emerald-800 px-4 py-3 text-sm font-medium text-emerald-900 dark:text-emerald-200 transition-all duration-300">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 dark:bg-red-950/50 dark:border-red-800 px-4 py-3 text-sm font-medium text-red-900 dark:text-red-200">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 dark:bg-red-950/50 dark:border-red-800 px-4 py-3 text-sm text-red-900 dark:text-red-200 space-y-1">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- ICT-Portal Footer -->
            <footer class="mt-auto border-t border-[var(--ict-border)] py-3 px-4 md:px-6 bg-[var(--ict-bg)] text-[11px] text-[var(--ict-muted)]">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-[var(--ict-text)]">Bekiabe Trading PLC Admin Portal</span>
                        <span>&bull;</span>
                        <span>&copy; {{ date('Y') }} All rights reserved.</span>
                    </div>
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-700/10 text-amber-800 dark:text-amber-300 border border-amber-700/20">
                            Developed By F12 ICT Solution
                        </span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script>
        (function () {
            if (window.innerWidth >= 1024 && localStorage.getItem('bekiabe_admin_sidebar_collapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
        })();

        function handleSidebarTrigger() {
            if (window.innerWidth < 1024) {
                const sidebar = document.getElementById('admin-sidebar');
                const backdrop = document.getElementById('admin-sidebar-backdrop');
                if (!sidebar || !backdrop) return;
                const isOpen = !sidebar.classList.contains('-translate-x-full');
                if (isOpen) {
                    closeMobileSidebar();
                } else {
                    sidebar.classList.remove('-translate-x-full');
                    backdrop.classList.remove('hidden');
                    document.body.classList.add('overflow-hidden');
                }
            } else {
                const collapsed = document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('bekiabe_admin_sidebar_collapsed', collapsed ? '1' : '0');
            }
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        function toggleSidebarGroup(id) {
            const list = document.getElementById('sidebar-group-' + id);
            const chevron = document.querySelector('[data-group-chevron="' + id + '"]');
            if (!list) return;
            list.classList.toggle('hidden');
            if (chevron) chevron.classList.toggle('rotate-90');
        }

        function toggleAdminTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('bekiabe_admin_theme', isDark ? 'dark' : 'light');
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                closeMobileSidebar();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeMobileSidebar();
            }
        });
    </script>
</body>
</html>
