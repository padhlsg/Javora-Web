@extends('layouts.app')

@section('title', 'Beranda — Javora')

@section('content')
<div class="space-y-6">
    {{-- Sapaan & Rank Banner (Winter Frost Theme) --}}
    <section class="rounded-3xl bg-gradient-to-br from-[#081529] via-[#10294a] to-[#1b406e] p-6 sm:p-7 text-white shadow-lg shadow-sky-950/20 ring-1 ring-sky-300/20 relative overflow-hidden">
        <div class="pointer-events-none absolute -top-16 -right-16 h-64 w-64 rounded-full bg-sky-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-12 h-52 w-52 rounded-full bg-cyan-300/15 blur-3xl"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-sky-100 ring-1 ring-sky-200/25">
                        @if ($user->isAdmin())
                            <span class="h-1.5 w-1.5 rounded-full bg-javora-accent-400"></span>
                            Admin •
                        @else
                            <x-rank-badge :tier="$rankInfo['tier']" :name="$rankInfo['name']" class="h-5 w-5 shrink-0" />
                            <span>{{ $rankInfo['name'] }} •</span>
                        @endif
                        {{ $user->xp }} XP
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/20 px-3 py-1 text-xs font-bold text-amber-200 ring-1 ring-amber-400/30">
                        🔥 {{ $user->current_streak }} Hari Streak
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-sky-400/15 px-2.5 py-1 text-[11px] font-semibold text-sky-200 ring-1 ring-sky-300/25">
                        ❄️ Winter Edition
                    </span>
                </div>
                <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Halo, {{ $user->name }}!
                </h1>
                <p class="mt-1 text-sm text-javora-200/90">
                    Siap meningkatkan penguasaan OOP Java-mu hari ini?
                </p>
            </div>

            <div class="w-full sm:w-64 rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                <div class="flex items-center justify-between gap-2.5 text-xs font-bold">
                    <div class="flex items-center gap-2 min-w-0">
                        <x-rank-badge :tier="$rankInfo['tier']" :name="$rankInfo['name']" class="h-9 w-9 shrink-0" />
                        <span class="text-sm font-extrabold text-white truncate">{{ $rankInfo['name'] }}</span>
                    </div>
                    <span class="text-sm font-extrabold text-javora-accent-400 shrink-0">{{ $rankInfo['progress_percent'] }}%</span>
                </div>
                <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-white/15">
                    <div class="h-full rounded-full bg-javora-accent-500 transition-all" style="width: {{ $rankInfo['progress_percent'] }}%"></div>
                </div>
                <p class="mt-2 text-[11px] text-javora-200/80">
                    @if ($rankInfo['next_name'])
                        {{ $rankInfo['xp_to_next'] }} XP lagi menuju {{ $rankInfo['next_name'] }}
                    @else
                        Rank tertinggi telah tercapai!
                    @endif
                </p>
            </div>
        </div>
    </section>

    {{-- Statistik Ringkas --}}
    <section class="grid grid-cols-3 gap-3 sm:gap-4">
        <div class="rounded-2xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-slate-200/80">
            <p class="text-[11px] sm:text-xs font-semibold text-slate-500">Akurasi Rata-rata</p>
            <p class="mt-1.5 text-xl sm:text-2xl font-extrabold text-javora-600">{{ $averageAccuracy }}%</p>
        </div>
        <div class="rounded-2xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-slate-200/80">
            <p class="text-[11px] sm:text-xs font-semibold text-slate-500">Peringkat</p>
            <p class="mt-1.5 text-xl sm:text-2xl font-extrabold text-javora-accent-500">#{{ $currentRank }}</p>
        </div>
        <div class="rounded-2xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-slate-200/80">
            <p class="text-[11px] sm:text-xs font-semibold text-slate-500">Kuis Selesai</p>
            <p class="mt-1.5 text-xl sm:text-2xl font-extrabold text-javora-600">{{ $totalAttemptsCount }}</p>
        </div>
    </section>

    {{-- Kartu Lanjutkan Belajar jika ada Draft --}}
    @if ($activeDraft)
        @php
            $draftTotal = max(1, (int) $activeDraft->quiz->questions_count);
            $draftAnswered = (int) $activeDraft->answers_count;
            $draftPercent = min(100, (int) round(($draftAnswered / $draftTotal) * 100));
        @endphp
        <section class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-javora-accent-200 border-l-4 border-javora-accent-500">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex-1">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-javora-accent-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-javora-accent-600">
                        Lanjutkan Belajar (Draft)
                    </span>
                    <h2 class="mt-2 text-lg font-extrabold text-javora-600">
                        {{ $activeDraft->quiz->title }}
                    </h2>
                    <div class="mt-3 max-w-md">
                        <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
                            <span>Terjawab {{ $draftAnswered }} dari {{ $draftTotal }} soal</span>
                            <span>{{ $draftPercent }}%</span>
                        </div>
                        <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-javora-accent-500" style="width: {{ $draftPercent }}%"></div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('attempts.play', $activeDraft) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-javora-accent-500 px-5 py-3 text-sm font-bold text-white shadow-md shadow-javora-accent-500/25 transition hover:bg-javora-accent-600">
                    <span>Lanjutkan Kuis</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="6 3 20 12 6 21 6 3" />
                    </svg>
                </a>
            </div>
        </section>
    @endif

    {{-- Katalog Topik Kuis Java --}}
    <section>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-javora-600">Eksplorasi Topik Java</h2>
                <p class="text-xs sm:text-sm text-slate-500">Pilih topik latihan untuk mengasah logika &amp; OOP Java</p>
            </div>
            <span class="text-xs font-bold text-slate-400">{{ $quizCards->count() }} Topik Tersedia</span>
        </div>

        @if ($quizCards->isEmpty())
            <div class="rounded-3xl bg-white p-10 text-center ring-1 ring-slate-200/80">
                <p class="text-sm font-semibold text-slate-600">Belum ada kuis yang dipublikasikan saat ini.</p>
                <p class="mt-1 text-xs text-slate-400">Tunggu admin mempublikasikan topik kuis Java baru.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($quizCards as $card)
                    @php
                        $quiz = $card['quiz'];
                        $difficultyMap = [
                            'beginner' => ['label' => 'Beginner', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-200'],
                            'intermediate' => ['label' => 'Intermediate', 'class' => 'bg-amber-50 text-amber-700 ring-amber-200'],
                            'advanced' => ['label' => 'Advanced', 'class' => 'bg-rose-50 text-rose-700 ring-rose-200'],
                        ];
                        $diff = $difficultyMap[$quiz->difficulty] ?? ['label' => ucfirst($quiz->difficulty), 'class' => 'bg-slate-100 text-slate-700 ring-slate-200'];

                        $statusClass = match ($card['status']) {
                            'Draft' => 'bg-javora-accent-50 text-javora-accent-600 ring-javora-accent-200',
                            'Selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                            default => 'bg-slate-100 text-slate-600 ring-slate-200',
                        };
                    @endphp

                    <article class="flex flex-col justify-between rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-slate-200/80 transition hover:shadow-md hover:ring-javora-200">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold ring-1 {{ $diff['class'] }}">
                                    {{ $diff['label'] }}
                                </span>
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-bold ring-1 {{ $statusClass }}">
                                    {{ $card['status'] }}
                                </span>
                            </div>

                            <h3 class="mt-3.5 text-base sm:text-lg font-extrabold text-javora-600 leading-snug">
                                {{ $quiz->title }}
                            </h3>

                            @if ($quiz->description)
                                <p class="mt-1.5 text-xs sm:text-sm text-slate-500 line-clamp-2">
                                    {{ $quiz->description }}
                                </p>
                            @endif

                            <div class="mt-4 flex flex-wrap items-center gap-3 text-xs font-semibold text-slate-500">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                    </svg>
                                    {{ $quiz->questions_count }} Soal
                                </span>
                                @if ($quiz->duration_minutes)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                        {{ $quiz->duration_minutes }} Menit
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                    Lulus &ge; {{ $quiz->passing_score }}%
                                </span>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                            <div class="text-xs">
                                @if ($card['best_attempt'])
                                    <span class="text-slate-400 block">Skor Terbaik</span>
                                    <span class="font-extrabold text-javora-600">
                                        {{ (int) round($card['best_attempt']->percentage) }}%
                                        <span class="font-semibold {{ $card['best_attempt']->is_passed ? 'text-emerald-600' : 'text-rose-600' }}">
                                            ({{ $card['best_attempt']->is_passed ? 'Lulus' : 'Belum Lulus' }})
                                        </span>
                                    </span>
                                @elseif ($card['draft'])
                                    <span class="text-slate-400 block">Progres Draft</span>
                                    <span class="font-extrabold text-javora-accent-600">
                                        {{ $card['answered_in_draft'] }}/{{ $quiz->questions_count }} soal
                                    </span>
                                @else
                                    <span class="text-slate-400 block">Hadiah</span>
                                    <span class="font-extrabold text-javora-accent-600">+10 XP / soal benar</span>
                                @endif
                            </div>

                            @if ($card['draft'])
                                <a href="{{ route('attempts.play', $card['draft']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-xl bg-javora-accent-500 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-sm transition hover:bg-javora-accent-600">
                                    Lanjutkan
                                </a>
                            @else
                                <form method="POST" action="{{ route('quizzes.start', $quiz) }}">
                                    @csrf
                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-xl bg-javora-600 px-4 py-2.5 text-xs sm:text-sm font-bold text-white shadow-sm transition hover:bg-javora-700 cursor-pointer">
                                        {{ $card['best_attempt'] ? 'Coba Lagi' : 'Mulai Kuis' }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
