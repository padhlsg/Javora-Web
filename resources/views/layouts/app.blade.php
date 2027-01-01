<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Javora — Kuis Latihan OOP Java')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans text-javora-600 relative">
    @php
        $user = auth()->user();
        $hideNav = trim($__env->yieldContent('hide_nav')) === 'true';
        $rankInfo = $user ? $user->rankInfo() : null;
    @endphp

    <x-winter-snow :density="$hideNav ? 'subtle' : 'normal'" />

    @if ($hideNav)
        <main class="relative z-10 min-h-screen">
            @yield('content')
        </main>
    @else
        <div class="relative z-10 min-h-screen lg:flex">
            {{-- Sidebar Desktop (Frosted Winter, Collapsible Icon Rail) --}}
            <aside
                id="desktop-sidebar"
                class="hidden lg:flex lg:w-64 lg:flex-col lg:fixed lg:inset-y-0 bg-white/85 backdrop-blur-md border-r border-sky-100 z-30 overflow-hidden transition-[width] duration-300 ease-in-out"
            >
                <div id="sidebar-header" class="flex h-16 items-center justify-between px-5 border-b border-sky-100/80">
                    <div id="sidebar-brand" class="flex items-center gap-2.5 min-w-0">
                        <x-javora-logo class="h-8 w-8 text-javora-600 shrink-0" />
                        <div class="min-w-0">
                            <span class="text-xl font-extrabold tracking-tight text-javora-600">Javora</span>
                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-sky-600/80 -mt-1">❄️ Winter</span>
                        </div>
                    </div>

                    <button
                        type="button"
                        id="sidebar-toggle-btn"
                        aria-controls="desktop-sidebar"
                        aria-expanded="true"
                        aria-label="Tutup sidebar"
                        title="Tutup sidebar"
                        class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-white/80 text-slate-600 transition hover:bg-javora-50 hover:text-javora-600 focus:outline-none focus:ring-2 focus:ring-javora-600/20 cursor-pointer"
                    >
                        <svg id="sidebar-icon-close" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M9 3v18" />
                            <path d="m16 15-3-3 3-3" />
                        </svg>
                        <svg id="sidebar-icon-open" class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M9 3v18" />
                            <path d="m14 9 3 3-3 3" />
                        </svg>
                    </button>
                </div>

                <nav id="sidebar-nav" class="flex-1 px-4 py-5 space-y-1.5" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}" title="Beranda"
                        class="sidebar-nav-link flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-javora-600 text-white shadow-sm shadow-javora-600/20' : 'text-slate-600 hover:bg-javora-50 hover:text-javora-600' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="7" height="9" x="3" y="3" rx="1" />
                            <rect width="7" height="5" x="14" y="3" rx="1" />
                            <rect width="7" height="9" x="14" y="12" rx="1" />
                            <rect width="7" height="5" x="3" y="16" rx="1" />
                        </svg>
                        <span class="sidebar-label whitespace-nowrap">Beranda</span>
                    </a>

                    <a href="{{ route('zombie-battle.index') }}" title="Zombie Battle"
                        class="sidebar-nav-link flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('zombie-battle.*') ? 'bg-javora-accent-500 text-white shadow-sm shadow-javora-accent-500/25' : 'text-slate-600 hover:bg-javora-accent-50 hover:text-javora-accent-600' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.5 17.5 3 6V3h3l11.5 11.5" />
                            <path d="M13 19l6-6" />
                            <path d="M16 16l4 4" />
                            <path d="M19 21l2-2" />
                        </svg>
                        <span class="sidebar-label whitespace-nowrap">Zombie Battle</span>
                    </a>

                    <a href="{{ route('leaderboard') }}" title="Peringkat"
                        class="sidebar-nav-link flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('leaderboard') ? 'bg-javora-600 text-white shadow-sm shadow-javora-600/20' : 'text-slate-600 hover:bg-javora-50 hover:text-javora-600' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                            <path d="M4 22h16" />
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
                        </svg>
                        <span class="sidebar-label whitespace-nowrap">Peringkat</span>
                    </a>

                    <a href="{{ route('history.index') }}" title="Riwayat"
                        class="sidebar-nav-link flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('history.*') ? 'bg-javora-600 text-white shadow-sm shadow-javora-600/20' : 'text-slate-600 hover:bg-javora-50 hover:text-javora-600' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                            <path d="M12 7v5l4 2" />
                        </svg>
                        <span class="sidebar-label whitespace-nowrap">Riwayat</span>
                    </a>

                    <a href="{{ route('profile') }}" title="Profil"
                        class="sidebar-nav-link flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold transition {{ request()->routeIs('profile') ? 'bg-javora-600 text-white shadow-sm shadow-javora-600/20' : 'text-slate-600 hover:bg-javora-50 hover:text-javora-600' }}">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span class="sidebar-label whitespace-nowrap">Profil</span>
                    </a>

                    @if ($user && $user->isAdmin())
                        <div class="pt-3 mt-3 border-t border-slate-100">
                            <a href="{{ route('admin.dashboard') }}" title="Panel Admin"
                                class="sidebar-nav-link flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-amber-700 bg-amber-50 hover:bg-amber-100 transition">
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                </svg>
                                <span class="sidebar-label whitespace-nowrap">Panel Admin</span>
                            </a>
                        </div>
                    @endif
                </nav>

                {{-- Ringkasan Rank & XP di Sidebar --}}
                @if ($user)
                    <div id="sidebar-footer" class="p-4 border-t border-slate-100 space-y-3">
                        <div id="sidebar-rank-card"
                            title="{{ $user->isAdmin() ? 'Admin • ' . $user->xp . ' XP' : $rankInfo['name'] . ' • ' . $user->xp . ' XP' }}"
                            class="rounded-2xl bg-javora-50 p-3.5 ring-1 ring-javora-100">
                            <div id="sidebar-rank-row" class="flex items-center justify-between gap-2 text-xs font-bold">
                                @if ($user->isAdmin())
                                    <svg class="h-5 w-5 text-javora-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                    </svg>
                                    <span class="sidebar-label text-javora-600">Admin</span>
                                @else
                                    <div class="flex items-center gap-2 min-w-0">
                                        <x-rank-badge :tier="$rankInfo['tier']" :name="$rankInfo['name']" class="h-8 w-8 shrink-0" />
                                        <span class="sidebar-label text-javora-600 font-extrabold truncate">{{ $rankInfo['name'] }}</span>
                                    </div>
                                @endif
                                <span class="sidebar-label text-javora-accent-600 shrink-0">{{ $user->xp }} XP</span>
                            </div>
                            <div class="sidebar-rank-details">
                                <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-white">
                                    <div class="h-full rounded-full bg-javora-accent-500 transition-all" style="width: {{ $rankInfo['progress_percent'] }}%"></div>
                                </div>
                                <p class="mt-1.5 text-[11px] text-slate-500">
                                    @if ($rankInfo['next_name'])
                                        {{ $rankInfo['xp_to_next'] }} XP lagi ke {{ $rankInfo['next_name'] }}
                                    @else
                                        Rank tertinggi tercapai!
                                    @endif
                                </p>
                            </div>
                        </div>

                        <button type="button" id="sidebar-logout-btn" data-logout-trigger title="Keluar"
                            class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:bg-rose-50 hover:border-rose-200 hover:text-rose-600 cursor-pointer">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" x2="9" y1="12" y2="12" />
                            </svg>
                            <span class="sidebar-label whitespace-nowrap">Keluar</span>
                        </button>
                    </div>
                @endif
            </aside>

            {{-- Konten Utama --}}
            <div id="main-content-wrapper" class="flex-1 lg:pl-64 flex flex-col min-h-screen transition-[padding] duration-300 ease-in-out">
                {{-- Header Mobile (Frosted Winter) --}}
                <header class="sticky top-0 z-20 flex h-16 items-center justify-between bg-white/85 backdrop-blur-md border-b border-sky-100 px-4 sm:px-6 lg:hidden">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-javora-logo class="h-7 w-7 text-javora-600" />
                        <span class="text-lg font-extrabold tracking-tight text-javora-600">Javora</span>
                    </a>

                    @if ($user)
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1 rounded-full bg-javora-accent-50 px-3 py-1 text-xs font-bold text-javora-accent-600 ring-1 ring-javora-accent-100">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z" />
                                </svg>
                                {{ $user->xp }} XP
                            </span>
                            @if ($user->isAdmin())
                                <span class="inline-flex items-center rounded-full bg-javora-600 px-2.5 py-1 text-xs font-bold text-white">
                                    Admin
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-javora-50 px-2.5 py-1 text-xs font-bold text-javora-600 ring-1 ring-javora-200/80">
                                    <x-rank-badge :tier="$rankInfo['tier']" :name="$rankInfo['name']" class="h-5 w-5 shrink-0" />
                                    <span>{{ $rankInfo['name'] }}</span>
                                </span>
                            @endif
                        </div>
                    @endif
                </header>

                <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 pb-24 lg:pb-10 max-w-5xl w-full mx-auto">
                    @if (session('status'))
                        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 flex items-center gap-2.5">
                            <svg class="h-4 w-4 shrink-0 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>

            {{-- Bottom Navigation Mobile --}}
            <nav class="fixed bottom-0 inset-x-0 z-30 bg-white/90 backdrop-blur-md border-t border-sky-100 px-3 py-2 lg:hidden" aria-label="Navigasi bawah">
                <div class="mx-auto max-w-md grid grid-cols-5 gap-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 text-[11px] font-bold transition {{ request()->routeIs('dashboard') ? 'bg-javora-600 text-white' : 'text-slate-500 hover:text-javora-600' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="7" height="9" x="3" y="3" rx="1" />
                            <rect width="7" height="5" x="14" y="3" rx="1" />
                            <rect width="7" height="9" x="14" y="12" rx="1" />
                            <rect width="7" height="5" x="3" y="16" rx="1" />
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a href="{{ route('zombie-battle.index') }}"
                        class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 text-[11px] font-bold transition {{ request()->routeIs('zombie-battle.*') ? 'bg-javora-accent-500 text-white' : 'text-slate-500 hover:text-javora-accent-600' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.5 17.5 3 6V3h3l11.5 11.5" />
                            <path d="M13 19l6-6" />
                            <path d="M16 16l4 4" />
                            <path d="M19 21l2-2" />
                        </svg>
                        <span>Battle</span>
                    </a>

                    <a href="{{ route('leaderboard') }}"
                        class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 text-[11px] font-bold transition {{ request()->routeIs('leaderboard') ? 'bg-javora-600 text-white' : 'text-slate-500 hover:text-javora-600' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                            <path d="M4 22h16" />
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
                        </svg>
                        <span>Peringkat</span>
                    </a>

                    <a href="{{ route('history.index') }}"
                        class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 text-[11px] font-bold transition {{ request()->routeIs('history.*') ? 'bg-javora-600 text-white' : 'text-slate-500 hover:text-javora-600' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                            <path d="M12 7v5l4 2" />
                        </svg>
                        <span>Riwayat</span>
                    </a>

                    <a href="{{ route('profile') }}"
                        class="flex flex-col items-center justify-center gap-1 rounded-xl py-1.5 text-[11px] font-bold transition {{ request()->routeIs('profile') ? 'bg-javora-600 text-white' : 'text-slate-500 hover:text-javora-600' }}">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span>Profil</span>
                    </a>
                </div>
            </nav>
        </div>

        <script>
            (function () {
                const STORAGE_KEY = 'javora_sidebar_collapsed';
                const sidebar = document.getElementById('desktop-sidebar');
                const content = document.getElementById('main-content-wrapper');
                const header = document.getElementById('sidebar-header');
                const brand = document.getElementById('sidebar-brand');
                const nav = document.getElementById('sidebar-nav');
                const footer = document.getElementById('sidebar-footer');
                const rankCard = document.getElementById('sidebar-rank-card');
                const rankRow = document.getElementById('sidebar-rank-row');
                const logoutBtn = document.getElementById('sidebar-logout-btn');
                const toggleBtn = document.getElementById('sidebar-toggle-btn');
                const iconClose = document.getElementById('sidebar-icon-close');
                const iconOpen = document.getElementById('sidebar-icon-open');

                if (!sidebar || !content || !toggleBtn) return;

                const labels = sidebar.querySelectorAll('.sidebar-label');
                const navLinks = sidebar.querySelectorAll('.sidebar-nav-link');
                const rankDetails = sidebar.querySelectorAll('.sidebar-rank-details');

                let isCollapsed = false;

                const applyState = (collapsed, animate = true) => {
                    isCollapsed = collapsed;

                    if (!animate) {
                        sidebar.classList.remove('transition-[width]', 'duration-300');
                        content.classList.remove('transition-[padding]', 'duration-300');
                    }

                    sidebar.classList.toggle('lg:w-64', !collapsed);
                    sidebar.classList.toggle('lg:w-20', collapsed);

                    content.classList.toggle('lg:pl-64', !collapsed);
                    content.classList.toggle('lg:pl-20', collapsed);

                    if (header && brand) {
                        header.classList.toggle('justify-between', !collapsed);
                        header.classList.toggle('px-5', !collapsed);
                        header.classList.toggle('justify-center', collapsed);
                        header.classList.toggle('px-2', collapsed);
                        brand.classList.toggle('hidden', collapsed);
                    }

                    if (nav) {
                        nav.classList.toggle('px-4', !collapsed);
                        nav.classList.toggle('px-3', collapsed);
                    }

                    navLinks.forEach((link) => {
                        link.classList.toggle('px-3.5', !collapsed);
                        link.classList.toggle('px-0', collapsed);
                        link.classList.toggle('justify-center', collapsed);
                    });

                    labels.forEach((el) => el.classList.toggle('hidden', collapsed));
                    rankDetails.forEach((el) => el.classList.toggle('hidden', collapsed));

                    if (footer) {
                        footer.classList.toggle('p-4', !collapsed);
                        footer.classList.toggle('p-3', collapsed);
                    }

                    if (rankCard) {
                        rankCard.classList.toggle('p-3.5', !collapsed);
                        rankCard.classList.toggle('p-2', collapsed);
                    }

                    if (rankRow) {
                        rankRow.classList.toggle('justify-between', !collapsed);
                        rankRow.classList.toggle('justify-center', collapsed);
                    }

                    if (logoutBtn) {
                        logoutBtn.classList.toggle('px-3.5', !collapsed);
                        logoutBtn.classList.toggle('py-2', !collapsed);
                        logoutBtn.classList.toggle('px-0', collapsed);
                        logoutBtn.classList.toggle('py-2.5', collapsed);
                    }

                    if (iconClose && iconOpen) {
                        iconClose.classList.toggle('hidden', collapsed);
                        iconOpen.classList.toggle('hidden', !collapsed);
                    }

                    toggleBtn.setAttribute('aria-expanded', String(!collapsed));
                    toggleBtn.setAttribute('aria-label', collapsed ? 'Buka sidebar' : 'Tutup sidebar');
                    toggleBtn.setAttribute('title', collapsed ? 'Buka sidebar' : 'Tutup sidebar');

                    if (!animate) {
                        void sidebar.offsetWidth;
                        sidebar.classList.add('transition-[width]', 'duration-300');
                        content.classList.add('transition-[padding]', 'duration-300');
                    }
                };

                try {
                    isCollapsed = localStorage.getItem(STORAGE_KEY) === 'true';
                } catch (_) {}

                applyState(isCollapsed, false);

                toggleBtn.addEventListener('click', () => {
                    applyState(!isCollapsed, true);
                    try {
                        localStorage.setItem(STORAGE_KEY, String(isCollapsed));
                    } catch (_) {}
                });
            })();
        </script>
    @endif

    @auth
        <x-logout-modal />
    @endauth

    @stack('scripts')
</body>

</html>
