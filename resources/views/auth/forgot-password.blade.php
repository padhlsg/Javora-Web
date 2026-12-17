@extends('layouts.guest')

@section('title', 'Lupa Password — Javora')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-10 bg-slate-50">
    <div class="w-full max-w-md rounded-3xl bg-white p-7 sm:p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-200/80">
        <div class="flex flex-col items-center text-center">
            <a href="{{ route('login') }}" class="flex items-center gap-2">
                <x-javora-logo class="h-9 w-9 text-javora-600" />
                <span class="text-xl font-extrabold tracking-tight text-javora-600">Javora</span>
            </a>

            <div class="mt-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-javora-accent-50 text-javora-accent-500 ring-1 ring-javora-accent-100">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="16" x="2" y="4" rx="2" />
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                </svg>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-javora-600">
                Lupa Password?
            </h1>
            <p class="mt-1.5 text-sm text-slate-500">
                Masukkan email akun Javora kamu, kami akan mengirimkan link untuk membuat password baru.
            </p>
        </div>

        @if (session('status'))
            <div class="mt-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <p class="font-semibold">{{ session('status') }}</p>

                @if (session('local_reset_url'))
                    <div class="mt-3 pt-3 border-t border-emerald-200/80">
                        <p class="text-xs text-emerald-700 mb-2">
                            Mode Lokal (<code class="font-mono">MAIL_MAILER=log</code>): klik tombol di bawah untuk langsung membuka link reset.
                        </p>
                        <a href="{{ session('local_reset_url') }}"
                            class="inline-flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700">
                            <span>Buka Link Reset Password</span>
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-4" novalidate>
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Email Terdaftar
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

            <button
                type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-javora-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-javora-600/20 transition hover:bg-javora-500 active:scale-[0.99] cursor-pointer"
            >
                Kirim Link Reset Password
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            Ingat password kamu?
            <a href="{{ route('login') }}" class="font-bold text-javora-accent-500 hover:text-javora-accent-600 hover:underline">
                Kembali ke Masuk
            </a>
        </p>
    </div>
</div>
@endsection
