@extends('layouts.guest')

@section('title', 'Daftar — Javora')

@section('content')
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
    {{-- Panel kiri khusus desktop --}}
    <section class="hidden lg:flex lg:col-span-6 xl:col-span-7 flex-col justify-between bg-gradient-to-br from-javora-900 via-javora-800 to-slate-900 p-10 xl:p-14 text-white relative overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-javora-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-emerald-400/10 blur-3xl"></div>

        <div class="relative z-10 flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20 backdrop-blur">
                <svg class="h-6 w-6 text-emerald-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                    <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                    <line x1="6" x2="6" y1="2" y2="4" />
                    <line x1="10" x2="10" y1="2" y2="4" />
                    <line x1="14" x2="14" y1="2" y2="4" />
                </svg>
            </span>
            <div>
                <p class="text-xl font-extrabold tracking-tight">Javora</p>
                <p class="text-xs text-javora-200/80">Kuis Latihan OOP Java Interaktif</p>
            </div>
        </div>

        <div class="relative z-10 my-auto py-8 max-w-xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-emerald-300 ring-1 ring-white/15">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Mulai Perjalanan Java-mu
            </span>

            <h1 class="mt-5 text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight">
                Buat Akun Gratis &amp; Simpan Progres Belajarmu.
            </h1>

            <p class="mt-4 text-sm xl:text-base text-slate-300 leading-relaxed">
                Dengan akun Javora, semua skor terbaik, draft kuis yang belum selesai, total XP, dan posisimu di papan peringkat tersimpan otomatis.
            </p>

            <div class="mt-8 rounded-2xl bg-slate-950/85 ring-1 ring-white/10 shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2.5">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                    </div>
                    <span class="font-mono text-[11px] text-slate-400">Student.java</span>
                </div>
                <pre class="p-5 font-mono text-xs xl:text-[13px] leading-relaxed text-slate-200 overflow-x-auto"><code><span class="text-sky-400">class</span> <span class="text-amber-300">Student</span> {
    <span class="text-sky-400">int</span> level = <span class="text-emerald-300">1</span>;
    <span class="text-sky-400">int</span> xp = <span class="text-emerald-300">0</span>;
    <span class="text-sky-400">void</span> <span class="text-emerald-300">jawabBenar</span>() {
        xp += <span class="text-emerald-300">10</span>;
    }
}</code></pre>
            </div>
        </div>

        <p class="relative z-10 text-xs text-slate-400">
            Program Studi Teknik Informatika • Universitas YARSI
        </p>
    </section>

    {{-- Panel kanan / tampilan utama mobile --}}
    <section class="flex-1 lg:col-span-6 xl:col-span-5 flex flex-col justify-center px-5 py-8 sm:px-8 lg:px-12 bg-white lg:bg-slate-50">
        <div class="mx-auto w-full max-w-md lg:rounded-3xl lg:bg-white lg:p-8 lg:shadow-xl lg:shadow-slate-200/70 lg:ring-1 lg:ring-slate-200/80">
            <div class="flex flex-col items-center text-center">
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-javora-600 text-white shadow-sm shadow-javora-600/25">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                            <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                            <line x1="6" x2="6" y1="2" y2="4" />
                            <line x1="10" x2="10" y1="2" y2="4" />
                            <line x1="14" x2="14" y1="2" y2="4" />
                        </svg>
                    </span>
                    <span class="text-xl font-extrabold tracking-tight text-javora-600">Javora</span>
                </div>

                <h2 class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">
                    Buat Akun Baru
                </h2>
                <p class="mt-1.5 text-sm text-slate-500">
                    Daftar sebagai mahasiswa untuk mulai berlatih Java
                </p>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4" id="register-form" novalidate>
                @csrf

                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </span>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Contoh: Budi Santoso"
                            class="block w-full rounded-xl border bg-slate-50/70 py-3 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-2 {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-javora-600 focus:ring-javora-600/20' }}"
                        >
                    </div>
                    @error('name')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Email
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="block w-full rounded-xl border bg-slate-50/70 py-3 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-javora-600 focus:ring-javora-600/20' }}"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Minimal 8 karakter"
                            class="block w-full rounded-xl border bg-slate-50/70 py-3 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-javora-600 focus:ring-javora-600/20' }}"
                        >
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                                <path d="m9 12 2 2 4-4" />
                            </svg>
                        </span>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                            class="block w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:border-javora-600 focus:outline-none focus:ring-2 focus:ring-javora-600/20"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    id="register-submit-btn"
                    class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-javora-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-javora-600/25 transition hover:bg-javora-700 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-javora-600/40 disabled:opacity-70 cursor-pointer"
                >
                    <span id="register-submit-label">Daftar Sekarang</span>
                    <svg id="register-submit-spinner" class="hidden h-4 w-4 animate-spin text-white" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                    </svg>
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-bold text-javora-600 hover:text-javora-700 hover:underline">
                    Masuk
                </a>
            </p>

            <div class="mt-7 border-t border-slate-100 pt-5 text-center">
                <p class="text-[11px] text-slate-400">
                    &copy; {{ date('Y') }} Javora Academy • SixLegends
                </p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const form = document.getElementById('register-form');
        const submitBtn = document.getElementById('register-submit-btn');
        const submitLabel = document.getElementById('register-submit-label');
        const submitSpinner = document.getElementById('register-submit-spinner');

        if (form && submitBtn) {
            form.addEventListener('submit', () => {
                submitBtn.disabled = true;
                submitLabel.textContent = 'Mendaftarkan...';
                submitSpinner.classList.remove('hidden');
            });
        }
    })();
</script>
@endpush
