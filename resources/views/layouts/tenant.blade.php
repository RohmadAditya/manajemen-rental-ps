<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'PlayRent SaaS — Manajemen Rental PlayStation')</title>

    <!-- Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <!-- DataTables.js v2 & Responsive CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.tailwindcss.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.min.css" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons & jQuery / DataTables v2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.tailwindcss.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('styles')
</head>
<body class="min-h-screen antialiased overflow-x-hidden">
    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

        <!-- Persistent Left Sidebar -->
        <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-72 bg-elevated border-r border-subtle flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shrink-0">
            <!-- Brand Header -->
            <div class="h-16 px-4 flex items-center justify-between border-b border-subtle shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-accent flex items-center justify-center text-white font-extrabold shadow-sm">
                        <i data-lucide="gamepad-2" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="font-extrabold text-sm tracking-tight leading-none">PlayRent SaaS</div>
                        <div class="text-[11px] text-secondary mt-0.5 flex items-center gap-1.5">
                            <span class="truncate max-w-[115px]">{{ $tenant->business_name ?? 'Arena PlayStation' }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-indigo-500/15 text-indigo-500">
                                {{ strtoupper($tenant->plan->slug ?? 'PRO') }}
                            </span>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="toggleMobileSidebar(false)" class="lg:hidden p-1.5 rounded-lg hover:bg-surface text-secondary">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Collapsible 5-Group Navigation (17 Menus) -->
            <nav id="sidebar-nav" class="flex-1 overflow-y-auto p-3 space-y-2.5">
                @foreach (config('navigation.groups') as $group)
                    @php
                        $visibleItems = collect($group['items'])->filter(function ($item) {
                            $user = auth()->user();
                            if (!$user) return true;
                            if ($user->role === 'owner') return true;
                            return in_array($item['id'], $user->menu_permissions ?? []);
                        });
                    @endphp

                    @if ($visibleItems->isNotEmpty())
                        <div class="rounded-xl" data-nav-group="{{ $group['id'] }}">
                            <button type="button" onclick="toggleSidebarGroup('{{ $group['id'] }}')" class="w-full flex items-center justify-between px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-secondary hover:text-primary transition">
                                <span>{{ $group['title'] }}</span>
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 group-chevron {{ $group['default_open'] ? '' : 'collapsed' }}" id="chev-{{ $group['id'] }}"></i>
                            </button>
                            <div id="grp-list-{{ $group['id'] }}" class="space-y-0.5 mt-1 {{ $group['default_open'] ? '' : 'hidden' }}">
                                @foreach ($visibleItems as $item)
                                    @php
                                        $isLockedAddon = isset($item['addon']) && !($tenant->{$item['addon']} ?? false);
                                        $isLockedBiz = ($item['business_only'] ?? false) && (($tenant->plan->slug ?? '') !== 'business');
                                        $isLocked = $isLockedAddon || $isLockedBiz;
                                        $isActive = request()->routeIs($item['route'] ?? '');
                                    @endphp
                                    <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}" class="nav-item {{ $isActive ? 'active' : '' }}">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                                            <span class="truncate">{{ $item['label'] }}</span>
                                        </div>
                                        @if ($isLocked)
                                            <span class="flex items-center gap-0.5 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-500/15 text-amber-500">
                                                <i data-lucide="lock" class="w-2.5 h-2.5"></i>{{ $item['badge'] }}
                                            </span>
                                        @elseif (isset($item['badge']))
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold {{ $isActive ? 'bg-white/20 text-white' : 'bg-indigo-500/15 text-indigo-500' }}">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>

            <!-- Sidebar Footer -->
            <div class="p-3 border-t border-subtle text-[11px] text-secondary flex items-center justify-between">
                <span>v1.9 • Multi-Tenant</span>
                <span class="font-mono-tabular">{{ request()->getHost() }}</span>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Operational Topbar -->
            <header class="sticky top-0 z-20 h-16 bg-elevated/95 backdrop-blur border-b border-subtle px-3 sm:px-5 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <button type="button" onclick="toggleMobileSidebar(true)" class="lg:hidden p-2 rounded-xl bg-surface border border-subtle text-primary">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>

                    <!-- Connection Status Indicator (Offline-First) -->
                    <div id="connection-status-pill" class="flex items-center gap-2 px-2.5 py-1.5 rounded-xl border border-subtle bg-surface text-xs font-semibold shrink-0">
                        <span id="conn-dot" class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span id="conn-label" class="hidden sm:inline">Online</span>
                        <span id="offline-queue-badge" class="hidden px-1.5 py-0.5 rounded-md bg-amber-500/20 text-amber-600 font-mono-tabular text-[10px]">0 antrean</span>
                    </div>

                    <!-- Branch Switcher -->
                    @if (isset($branches) && count($branches) > 0)
                        <form method="POST" action="{{ Route::has('tenant.branch.switch') ? route('tenant.branch.switch') : '#' }}" class="relative">
                            @csrf
                            <select name="branch_id" onchange="this.form.submit()" class="app-input !py-1.5 !px-2.5 !text-xs font-semibold !w-auto max-w-[170px] sm:max-w-[230px] cursor-pointer">
                                @foreach ($branches as $br)
                                    <option value="{{ $br->id }}" {{ ($activeBranchId ?? null) == $br->id ? 'selected' : '' }}>{{ $br->name }}</option>
                                @endforeach
                                @if ((auth()->user()->role ?? '') === 'owner' && ($tenant->plan->slug ?? '') !== 'starter')
                                    <option value="all" {{ ($activeBranchId ?? null) === 'all' ? 'selected' : '' }}>Semua Cabang (Konsolidasi)</option>
                                @endif
                            </select>
                        </form>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <!-- Shift Status -->
                    <a href="{{ Route::has('tenant.shifts.index') ? route('tenant.shifts.index') : '#' }}" class="hidden xl:flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-surface border border-subtle text-xs font-medium text-secondary hover:text-primary">
                        <span class="w-2 h-2 rounded-full {{ isset($activeShift) ? 'bg-blue-500' : 'bg-slate-400' }}"></span>
                        <span>{{ isset($activeShift) ? 'Shift Aktif' : 'Shift Tutup' }}</span>
                    </a>

                    <!-- Theme Toggle (ONLY Sun/Moon Icon, NO text label) -->
                    <button type="button" id="btn-theme-toggle" onclick="toggleTheme()" aria-label="Ganti Tema" title="Ganti Tema" class="p-2 rounded-xl bg-surface border border-subtle text-primary hover:opacity-85 transition">
                        <i id="theme-icon" data-lucide="moon" class="w-4 h-4"></i>
                    </button>

                    <!-- Open Public Frontpage -->
                    <a href="/" target="_blank" class="flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl bg-surface border border-subtle text-xs font-semibold text-primary hover:border-blue-500 transition">
                        <i data-lucide="globe" class="w-4 h-4 text-accent"></i>
                        <span class="hidden md:inline">Website Frontpage</span>
                    </a>

                    <!-- User Profile -->
                    <div class="flex items-center gap-2 pl-2 pr-2.5 py-1 rounded-xl bg-surface border border-subtle">
                        <div class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'OW', 0, 2)) }}
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <div class="text-xs font-bold">{{ auth()->user()->name ?? 'Owner' }}</div>
                            <div class="text-[10px] text-secondary uppercase">{{ auth()->user()->role ?? 'owner' }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dynamic Page Content -->
            <main class="flex-1 p-4 sm:p-6 max-w-[1600px] w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Dynamic Modal Container -->
    <x-modal id="global-modal" />

    <!-- Toast Notification Container -->
    <div id="toast-container" class="fixed bottom-4 right-4 z-[60] flex flex-col gap-2 max-w-sm w-full pointer-events-none"></div>

    <script>
        (function () {
            const savedTheme = localStorage.getItem('playrent_theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();

        window.toggleTheme = function () {
            const current = document.documentElement.getAttribute('data-theme') || 'light';
            const next = current === 'light' ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('playrent_theme', next);
            const icon = document.getElementById('theme-icon');
            if (icon) {
                icon.setAttribute('data-lucide', next === 'dark' ? 'sun' : 'moon');
                lucide.createIcons();
            }
        };

        window.toggleMobileSidebar = function (show) {
            document.getElementById('sidebar')?.classList.toggle('-translate-x-full', !show);
            document.getElementById('sidebar-backdrop')?.classList.toggle('hidden', !show);
        };

        window.toggleSidebarGroup = function (groupId) {
            const list = document.getElementById(`grp-list-${groupId}`);
            const chev = document.getElementById(`chev-${groupId}`);
            if (!list || !chev) return;
            list.classList.toggle('hidden');
            chev.classList.toggle('collapsed');
            const stateMap = JSON.parse(localStorage.getItem('playrent_sidebar_groups') || '{}');
            stateMap[groupId] = !list.classList.contains('hidden');
            localStorage.setItem('playrent_sidebar_groups', JSON.stringify(stateMap));
        };

        window.PlayRentModal = {
            open(id = 'global-modal', title = '', bodyHtml = '') {
                const el = document.getElementById(id);
                if (!el) return;
                if (title) el.querySelector('[data-modal-title]').textContent = title;
                if (bodyHtml) el.querySelector('[data-modal-body]').innerHTML = bodyHtml;
                el.classList.remove('hidden');
                el.classList.add('flex');
                lucide.createIcons();
            },
            close(id = 'global-modal') {
                const el = document.getElementById(id);
                if (!el) return;
                el.classList.add('hidden');
                el.classList.remove('flex');
            }
        };

        window.showToast = function (message, type = 'success') {
            const container = document.getElementById('toast-container');
            const colors = {
                success: 'bg-emerald-600 text-white',
                info: 'bg-blue-600 text-white',
                warning: 'bg-amber-500 text-white',
                error: 'bg-rose-600 text-white'
            };
            const el = document.createElement('div');
            el.className = `pointer-events-auto px-4 py-3 rounded-xl shadow-lg text-xs font-semibold flex items-center justify-between gap-3 ${colors[type] || colors.info}`;
            el.innerHTML = `<span>${message}</span><button type="button" onclick="this.parentElement.remove()" class="opacity-80 hover:opacity-100">✕</button>`;
            container.appendChild(el);
            setTimeout(() => el.remove(), 3500);
        };

        document.addEventListener('DOMContentLoaded', () => {
            const theme = document.documentElement.getAttribute('data-theme') || 'light';
            const icon = document.getElementById('theme-icon');
            if (icon) icon.setAttribute('data-lucide', theme === 'dark' ? 'sun' : 'moon');
            lucide.createIcons();
        });
    </script>

    @stack('scripts')
</body>
</html>
