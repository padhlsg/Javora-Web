@extends('layouts.app')

@section('title', 'Riwayat — Javora')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-javora-600">Riwayat Pengerjaan Kuis</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Daftar seluruh kuis yang pernah kamu kerjakan beserta status dan pembahasannya.
            </p>
        </div>
        <span class="inline-flex items-center self-start rounded-full bg-javora-50 px-3.5 py-1.5 text-xs font-bold text-javora-600 ring-1 ring-javora-100">
            {{ $attempts->count() }} Riwayat
        </span>
    </section>

    <section class="rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80 overflow-hidden">
        @if ($attempts->isEmpty())
            <div class="p-10 text-center">
                <p class="text-sm font-semibold text-slate-600">Kamu belum pernah mengerjakan kuis.</p>
                <a href="{{ route('dashboard') }}"
                    class="mt-3 inline-flex items-center rounded-xl bg-javora-600 px-4 py-2 text-xs font-bold text-white hover:bg-javora-700">
                    Mulai Latihan Sekarang
                </a>
            </div>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($attempts as $attempt)
                    <li class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-extrabold text-javora-600">
                                    {{ $attempt->quiz?->title ?? 'Kuis' }}
                                </h2>
                                <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold ring-1 {{ $attempt->isRanked() ? 'bg-javora-accent-50 text-javora-accent-600 ring-javora-accent-200' : 'bg-sky-50 text-sky-700 ring-sky-200' }}">
                                    {{ $attempt->isRanked() ? '🏆 Rank' : '📘 Latihan' }}
                                </span>
                                @if ($attempt->status === \App\Models\QuizAttempt::STATUS_DRAFT)
                                    <span class="rounded-full bg-javora-accent-50 px-2.5 py-0.5 text-[10px] font-bold text-javora-accent-600 ring-1 ring-javora-accent-200">
                                        Draft
                                    </span>
                                @elseif ($attempt->is_passed)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 ring-1 ring-emerald-200">
                                        Lulus
                                    </span>
                                @else
                                    <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[10px] font-bold text-rose-700 ring-1 ring-rose-200">
                                        Belum Lulus
                                    </span>
                                @endif
                            </div>

                            <p class="mt-1 text-xs text-slate-400">
                                {{ $attempt->updated_at->diffForHumans() }}
                                @if ($attempt->status !== \App\Models\QuizAttempt::STATUS_DRAFT)
                                    • Skor {{ (int) round($attempt->percentage) }}% • +{{ $attempt->xp_earned }} XP
                                @endif
                            </p>
                        </div>

                        <div>
                            @if ($attempt->status === \App\Models\QuizAttempt::STATUS_DRAFT)
                                <a href="{{ route('attempts.play', $attempt) }}"
                                    class="inline-flex items-center rounded-xl bg-javora-accent-500 px-3.5 py-2 text-xs font-bold text-white hover:bg-javora-accent-600">
                                    Lanjutkan Draft
                                </a>
                            @else
                                <a href="{{ route('attempts.result', $attempt) }}"
                                    class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-javora-600 hover:bg-javora-50">
                                    {{ $attempt->isRanked() ? 'Lihat Hasil' : 'Lihat Pembahasan' }}
                                </a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
