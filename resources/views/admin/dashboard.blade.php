@extends('layouts.guest')

@section('title', 'Admin Dashboard — Javora')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-10">
    <div class="w-full max-w-2xl rounded-3xl bg-white p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-200/80">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div class="flex items-start gap-3.5">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white ring-1 ring-slate-200/80 shadow-sm">
                    <x-javora-logo class="h-9 w-9 text-[#131c2e]" />
                </span>
                <div>
                    <span class="inline-flex items-center rounded-full bg-javora-accent-50 px-3 py-1 text-xs font-bold uppercase tracking-wider text-javora-accent-600 ring-1 ring-javora-accent-100">
                        Admin Panel
                    </span>
                    <h1 class="mt-2 text-2xl font-extrabold text-javora-600">
                        Halo, {{ auth()->user()->name }}!
                    </h1>
                    <p class="text-sm text-slate-500">
                        Ringkasan data Javora Quiz saat ini
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-xl bg-javora-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-javora-600/20 transition hover:bg-javora-500 focus:outline-none focus:ring-2 focus:ring-javora-accent-500/40 cursor-pointer"
                >
                    Keluar (Logout)
                </button>
            </form>
        </div>

        <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="rounded-2xl bg-javora-50/70 p-4 ring-1 ring-javora-100">
                <p class="text-xs font-medium text-slate-500">Total Kuis</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-600">{{ $quizzesCount }}</p>
            </div>
            <div class="rounded-2xl bg-javora-50/70 p-4 ring-1 ring-javora-100">
                <p class="text-xs font-medium text-slate-500">Total Soal</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-600">{{ $questionsCount }}</p>
            </div>
            <div class="rounded-2xl bg-javora-50/70 p-4 ring-1 ring-javora-100">
                <p class="text-xs font-medium text-slate-500">Mahasiswa</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-600">{{ $studentsCount }}</p>
            </div>
            <div class="rounded-2xl bg-javora-accent-50/70 p-4 ring-1 ring-javora-accent-100">
                <p class="text-xs font-medium text-slate-500">Pengerjaan</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-accent-600">{{ $attemptsCount }}</p>
            </div>
        </div>

        <p class="mt-6 text-xs text-slate-500">
            Route <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-slate-700">/admin</code> sudah terlindungi middleware <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-slate-700">role:admin</code>. CRUD Kuis, Soal, Opsi &amp; Rekap Nilai siap dikembangkan di tahap berikutnya.
        </p>
    </div>
</div>
@endsection
