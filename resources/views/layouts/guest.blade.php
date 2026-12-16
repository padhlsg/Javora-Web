<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Javora — Kuis Latihan OOP Java')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800">
    {{-- Animasi singkat pengecekan sesi sesuai alur Javora --}}
    <div id="session-loader"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-white transition-opacity duration-300"
        aria-hidden="true">
        <div class="flex items-center gap-2.5">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-javora-600 text-white shadow-md shadow-javora-600/20">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                    <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                    <line x1="6" x2="6" y1="2" y2="4" />
                    <line x1="10" x2="10" y1="2" y2="4" />
                    <line x1="14" x2="14" y1="2" y2="4" />
                </svg>
            </span>
            <span class="text-2xl font-extrabold tracking-tight text-javora-600">Javora</span>
        </div>
        <div class="mt-4 h-1 w-32 overflow-hidden rounded-full bg-slate-100">
            <div class="h-full w-1/2 animate-pulse rounded-full bg-javora-600"></div>
        </div>
    </div>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <script>
        (function () {
            const loader = document.getElementById('session-loader');
            if (!loader) return;

            const hideLoader = () => {
                loader.classList.add('opacity-0', 'pointer-events-none');
                setTimeout(() => loader.remove(), 300);
            };

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                loader.remove();
            } else {
                window.addEventListener('DOMContentLoaded', () => {
                    setTimeout(hideLoader, 280);
                });
            }
        })();
    </script>

    @stack('scripts')
</body>

</html>
