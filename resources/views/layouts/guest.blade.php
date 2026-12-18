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
    <x-winter-snow />

    {{-- Animasi singkat pengecekan sesi sesuai alur Javora (Edisi Musim Dingin) --}}
    <div id="session-loader"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-gradient-to-b from-sky-50 via-white to-blue-50 transition-opacity duration-300"
        aria-hidden="true">
        <div class="flex items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white ring-1 ring-sky-200/80 shadow-md shadow-sky-200/60">
                <x-javora-logo class="h-9 w-9 text-[#131c2e]" />
            </span>
            <div class="text-left">
                <span class="block text-2xl font-extrabold leading-none tracking-tight text-javora-600">Javora</span>
                <span class="mt-1 block text-[10px] font-semibold tracking-[0.18em] uppercase text-sky-600/80">❄️ Winter Edition</span>
            </div>
        </div>
        <div class="mt-5 h-1 w-36 overflow-hidden rounded-full bg-sky-100">
            <div class="h-full w-1/2 animate-pulse rounded-full bg-gradient-to-r from-sky-400 via-javora-600 to-javora-accent-500"></div>
        </div>
    </div>

    <main class="relative z-10 min-h-screen">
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
