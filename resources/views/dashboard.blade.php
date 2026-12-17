@extends('layouts.guest')

@section('title', 'Dashboard — Javora')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-10">
    <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-200/80 text-center">
        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-md shadow-slate-200/70">
            <x-javora-logo class="h-9 w-9 text-[#131c2e]" />
        </span>

        <div class="mt-4">
            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wider {{ auth()->user()->isAdmin() ? 'bg-javora-accent-50 text-javora-accent-600 ring-1 ring-javora-accent-100' : 'bg-javora-50 text-javora-600 ring-1 ring-javora-200/70' }}">
                {{ auth()->user()->isAdmin() ? 'Admin' : 'Mahasiswa' }}
            </span>
        </div>

        <h1 class="mt-3 text-2xl font-extrabold text-javora-600">
            Halo, {{ auth()->user()->name }}!a 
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
                class="w-full rounded-xl bg-javora-600 px-4 py-3 text-sm font-bold text-white shadow-md shadow-javora-600/20 transition hover:bg-javora-500 focus:outline-none focus:ring-2 focus:ring-javora-accent-500/40 cursor-pointer"
            >
                Keluar (Logout)
            </button>
        </form>
    </div>
</div>
@endsection
