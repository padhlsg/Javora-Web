@extends('layouts.guest')

@section('title', 'Dashboard — Javora')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-10">
    <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-200/80 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-javora-600 text-white shadow-md shadow-javora-600/20">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                <line x1="6" x2="6" y1="2" y2="4" />
                <line x1="10" x2="10" y1="2" y2="4" />
                <line x1="14" x2="14" y1="2" y2="4" />
            </svg>
        </span>

        <div class="mt-4">
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider {{ auth()->user()->isAdmin() ? 'bg-amber-100 text-amber-800' : 'bg-javora-100 text-javora-800' }}">
                {{ auth()->user()->isAdmin() ? 'Admin' : 'Mahasiswa' }}
            </span>
        </div>

        <h1 class="mt-3 text-2xl font-extrabold text-slate-900">
            Halo, {{ auth()->user()->name }}!
        </h1>
        <p class="mt-1.5 text-sm text-slate-500">
            @if (auth()->user()->isAdmin())
                Login berhasil sebagai Admin. Panel kelola soal, pengguna &amp; rekap nilai siap dikembangkan.
            @else
                Level {{ auth()->user()->level }} • {{ auth()->user()->xp }} XP — Dashboard kuis OOP Java siap dikembangkan.
            @endif
        </p>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button
                type="submit"
                class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-bold text-white transition hover:bg-slate-800 cursor-pointer"
            >
                Keluar (Logout)
            </button>
        </form>
    </div>
</div>
@endsection
