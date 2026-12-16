@extends('layouts.guest')

@section('title', 'Admin Dashboard — Javora')

@section('content')
<div class="min-h-screen flex items-center justify-center px-5 py-10">
    <div class="w-full max-w-2xl rounded-3xl bg-white p-8 shadow-xl shadow-slate-200/70 ring-1 ring-slate-200/80">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-800">
                    Admin Panel
                </span>
                <h1 class="mt-2 text-2xl font-extrabold text-slate-900">
                    Halo, {{ auth()->user()->name }}!
                </h1>
                <p class="text-sm text-slate-500">
                    Ringkasan data Javora Quiz saat ini
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="rounded-xl bg-slate-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-slate-800 cursor-pointer"
                >
                    Keluar (Logout)
                </button>
            </form>
        </div>

        <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200/70">
                <p class="text-xs font-medium text-slate-500">Total Kuis</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-700">{{ $quizzesCount }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200/70">
                <p class="text-xs font-medium text-slate-500">Total Soal</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-700">{{ $questionsCount }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200/70">
                <p class="text-xs font-medium text-slate-500">Mahasiswa</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-700">{{ $studentsCount }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200/70">
                <p class="text-xs font-medium text-slate-500">Pengerjaan</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-700">{{ $attemptsCount }}</p>
            </div>
        </div>

        <p class="mt-6 text-xs text-slate-500">
            Route <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-slate-700">/admin</code> sudah terlindungi middleware <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-slate-700">role:admin</code>. CRUD Kuis, Soal, Opsi &amp; Rekap Nilai siap dikembangkan di tahap berikutnya.
        </p>
    </div>
</div>
@endsection
