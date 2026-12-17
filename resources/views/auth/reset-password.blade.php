@extends('layouts.guest')

@section('title', 'Reset Password — Javora')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-10 bg-slate-50">
    <div class="w-full max-w-md rounded-3xl bg-white p-7 sm:p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-200/80">
        <div class="flex flex-col items-center text-center">
            <a href="{{ route('login') }}" class="flex items-center gap-2">
                <x-javora-logo class="h-9 w-9 text-javora-600" />
                <span class="text-xl font-extrabold tracking-tight text-javora-600">Javora</span>
            </a>

            <div class="mt-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-javora-50 text-javora-600 ring-1 ring-javora-100">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
            </div>

            <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-javora-600">
                Buat Password Baru
            </h1>
            <p class="mt-1.5 text-sm text-slate-500">
                Masukkan password baru minimal 8 karakter untuk akun Javora kamu.
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            {{-- Email --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Email
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $email) }}"
                    required
                    autocomplete="email"
                    class="block w-full rounded-xl border bg-slate-50/70 py-3 px-4 text-sm text-slate-900 transition focus:bg-white focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-javora-600 focus:ring-javora-600/20' }}"
                >
                @error('email')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Baru --}}
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Password Baru
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autofocus
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="block w-full rounded-xl border bg-slate-50/70 py-3 px-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-javora-600 focus:ring-javora-600/20' }}"
                >
                @error('password')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Konfirmasi Password Baru --}}
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Konfirmasi Password Baru
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                    class="block w-full rounded-xl border border-slate-200 bg-slate-50/70 py-3 px-4 text-sm text-slate-900 placeholder:text-slate-400 transition focus:bg-white focus:border-javora-600 focus:outline-none focus:ring-2 focus:ring-javora-600/20"
                >
            </div>

            <button
                type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-javora-accent-500 px-4 py-3 text-sm font-bold text-white shadow-md shadow-javora-accent-500/25 transition hover:bg-javora-accent-600 active:scale-[0.99] cursor-pointer"
            >
                Simpan Password Baru
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            <a href="{{ route('login') }}" class="font-bold text-javora-600 hover:underline">
                Kembali ke halaman Masuk
            </a>
        </p>
    </div>
</div>
@endsection
