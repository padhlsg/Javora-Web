@extends('layouts.guest')

@section('title', 'Masuk — Javora')

@section('content')
<div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
    {{-- Panel kiri khusus desktop: identitas Javora & pratinjau kode OOP Java --}}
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
                Latihan Mandiri OOP Java
            </span>

            <h1 class="mt-5 text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight">
                Kuasai Konsep OOP Java Lewat Kuis Singkat &amp; Umpan Balik Langsung.
            </h1>

            <p class="mt-4 text-sm xl:text-base text-slate-300 leading-relaxed">
                Latih pemahaman Class, Object, Constructor, Enkapsulasi, dan Inheritance dengan soal membaca kode, kumpulkan XP, dan jaga 3 nyawa kopimu.
            </p>

            {{-- Kartu pratinjau kode Java --}}
            <div class="mt-8 rounded-2xl bg-slate-950/85 ring-1 ring-white/10 shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2.5">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                    </div>
                    <span class="font-mono text-[11px] text-slate-400">Main.java</span>
                </div>
                <pre class="p-5 font-mono text-xs xl:text-[13px] leading-relaxed text-slate-200 overflow-x-auto"><code><span class="text-sky-400">class</span> <span class="text-amber-300">Mahasiswa</span> {
    <span class="text-sky-400">String</span> nama;
    <span class="text-amber-300">Mahasiswa</span>(<span class="text-sky-400">String</span> nama) {
        <span class="text-purple-400">this</span>.nama = nama;
    }
    <span class="text-sky-400">void</span> <span class="text-emerald-300">sapa</span>() {
        System.out.<span class="text-emerald-300">println</span>(<span class="text-amber-200">"Halo, "</span> + nama + <span class="text-amber-200">"!"</span>);
    }
}</code></pre>
            </div>

            {{-- Ringkasan fitur gamifikasi --}}
            <div class="mt-6 grid grid-cols-3 gap-3">
                <div class="rounded-xl bg-white/5 p-3.5 ring-1 ring-white/10">
                    <p class="text-lg font-bold text-emerald-300">+10 XP</p>
                    <p class="text-xs text-slate-300 mt-0.5">Tiap jawaban benar</p>
                </div>
                <div class="rounded-xl bg-white/5 p-3.5 ring-1 ring-white/10">
                    <p class="text-lg font-bold text-amber-300">3 Nyawa</p>
                    <p class="text-xs text-slate-300 mt-0.5">Kopi per sesi kuis</p>
                </div>
                <div class="rounded-xl bg-white/5 p-3.5 ring-1 ring-white/10">
                    <p class="text-lg font-bold text-sky-300">Instan</p>
                    <p class="text-xs text-slate-300 mt-0.5">Penjelasan langsung</p>
                </div>
            </div>
        </div>

        <p class="relative z-10 text-xs text-slate-400">
            Program Studi Teknik Informatika • Universitas YARSI
        </p>
    </section>

    {{-- Panel kanan (dan tampilan utama di mobile) sesuai mockup --}}
    <section class="flex-1 lg:col-span-6 xl:col-span-5 flex flex-col justify-center px-5 py-8 sm:px-8 lg:px-12 bg-white lg:bg-slate-50">
        <div class="mx-auto w-full max-w-md lg:rounded-3xl lg:bg-white lg:p-8 lg:shadow-xl lg:shadow-slate-200/70 lg:ring-1 lg:ring-slate-200/80">
            {{-- Header Brand (tampil di mobile & card) --}}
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

                {{-- Banner ilustrasi kode ringkas khusus mobile (seperti kartu atas di mockup) --}}
                <div class="mt-5 w-full rounded-2xl bg-gradient-to-br from-javora-900 via-slate-900 to-javora-800 p-4 text-left shadow-md lg:hidden">
                    <div class="flex items-center justify-between mb-2.5">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full bg-rose-400"></span>
                            <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        </div>
                        <span class="font-mono text-[10px] text-javora-200/80">JavoraQuiz.java</span>
                    </div>
                    <pre class="font-mono text-[11px] leading-relaxed text-slate-200 overflow-x-auto"><code><span class="text-sky-400">public class</span> <span class="text-amber-300">Javora</span> {
  <span class="text-sky-400">public static void</span> <span class="text-emerald-300">main</span>(String[] args) {
    System.out.<span class="text-emerald-300">println</span>(<span class="text-amber-200">"Siap latihan OOP!"</span>);
  }
}</code></pre>
                </div>

                <h2 class="mt-6 text-2xl font-extrabold tracking-tight text-slate-900">
                    Selamat Datang Kembali
                </h2>
                <p class="mt-1.5 text-sm text-slate-500">
                    Masuk untuk melanjutkan belajar Java
                </p>
            </div>

            {{-- Status / pesan sukses (mis. setelah logout atau daftar) --}}
            @if (session('status'))
                <div class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Form Login --}}
            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4" id="login-form" novalidate>
                @csrf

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
                            autofocus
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
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="block w-full rounded-xl border bg-slate-50/70 py-3 pl-10 pr-11 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-javora-600 focus:ring-javora-600/20' }}"
                        >
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none"
                        >
                            <svg id="eye-open" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <svg id="eye-closed" class="h-4 w-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                <path d="m2 2 20 20" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Ingat saya & Lupa Password --}}
                <div class="flex items-center justify-between pt-0.5">
                    <label for="remember" class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            {{ old('remember') ? 'checked' : '' }}
                            class="h-4 w-4 rounded border-slate-300 text-javora-600 focus:ring-javora-600/30"
                        >
                        <span>Ingat saya</span>
                    </label>

                    <button
                        type="button"
                        id="forgot-password-btn"
                        class="text-xs font-semibold text-javora-600 hover:text-javora-700 hover:underline focus:outline-none"
                    >
                        Lupa Password?
                    </button>
                </div>

                {{-- Info kecil jika klik Lupa Password --}}
                <div id="forgot-password-info" class="hidden rounded-xl bg-javora-50 border border-javora-200 px-3.5 py-2.5 text-xs text-javora-800">
                    Hubungi admin/ketua kelompok SixLegends untuk reset password akun latihanmu.
                </div>

                {{-- Tombol Masuk --}}
                <button
                    type="submit"
                    id="submit-btn"
                    class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-javora-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-javora-600/25 transition hover:bg-javora-700 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-javora-600/40 disabled:opacity-70 cursor-pointer"
                >
                    <span id="submit-label">Masuk</span>
                    <svg id="submit-spinner" class="hidden h-4 w-4 animate-spin text-white" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
                    </svg>
                </button>
            </form>

            {{-- Tautan Daftar --}}
            <p class="mt-6 text-center text-xs text-slate-500">
                Belum punya akun?
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="font-bold text-javora-600 hover:text-javora-700 hover:underline">
                        Daftar
                    </a>
                @else
                    <a href="#daftar" class="font-bold text-javora-600 hover:text-javora-700 hover:underline">
                        Daftar
                    </a>
                @endif
            </p>

            {{-- Footer keamanan seperti mockup --}}
            <div class="mt-8 border-t border-slate-100 pt-5 text-center">
                <p class="inline-flex items-center justify-center gap-1.5 text-[10px] font-semibold tracking-wider uppercase text-slate-400">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" />
                    </svg>
                    Secure Environment
                </p>
                <p class="mt-1 text-[11px] text-slate-400">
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
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('toggle-password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', () => {
                const isHidden = passwordInput.type === 'password';
                passwordInput.type = isHidden ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isHidden);
                eyeClosed.classList.toggle('hidden', !isHidden);
            });
        }

        const forgotBtn = document.getElementById('forgot-password-btn');
        const forgotInfo = document.getElementById('forgot-password-info');
        if (forgotBtn && forgotInfo) {
            forgotBtn.addEventListener('click', () => {
                forgotInfo.classList.toggle('hidden');
            });
        }

        const form = document.getElementById('login-form');
        const submitBtn = document.getElementById('submit-btn');
        const submitLabel = document.getElementById('submit-label');
        const submitSpinner = document.getElementById('submit-spinner');
        if (form && submitBtn) {
            form.addEventListener('submit', () => {
                submitBtn.disabled = true;
                submitLabel.textContent = 'Memproses...';
                submitSpinner.classList.remove('hidden');
            });
        }
    })();
</script>
@endpush
