@extends('layouts.app')

@section('title', 'Hasil Kuis — ' . $quiz->title)

@section('content')
<x-achievement-toast :badges="$newlyUnlockedBadges ?? []" />

<div class="space-y-6">
    {{-- Ringkasan Hasil --}}
    <section class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm ring-1 ring-slate-200/80 text-center">
        <div class="flex flex-wrap items-center justify-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-extrabold uppercase tracking-wider {{ $isRanked ? 'bg-javora-accent-50 text-javora-accent-600 ring-1 ring-javora-accent-200' : 'bg-sky-50 text-sky-700 ring-1 ring-sky-200' }}">
                {{ $isRanked ? '🏆 Mode Rank' : '📘 Mode Latihan' }}
            </span>
            <div class="inline-flex items-center gap-2 rounded-full px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider {{ $attempt->is_passed ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-200' }}">
                {{ $attempt->is_passed ? 'Lulus Kuis' : ($isRanked && $attempt->lives_remaining <= 0 ? 'Nyawa Kopi Habis' : 'Belum Lulus') }}
            </div>
        </div>

        <h1 class="mt-4 text-2xl sm:text-3xl font-extrabold text-javora-600">
            {{ $quiz->title }}
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Nilai minimum kelulusan: {{ $quiz->passing_score }}%
        </p>

        <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-2xl mx-auto">
            <div class="rounded-2xl bg-javora-50 p-4 ring-1 ring-javora-100">
                <p class="text-xs font-semibold text-slate-500">Skor Akhir</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-600">{{ (int) round($attempt->percentage) }}%</p>
                <p class="text-[11px] text-slate-400">{{ $attempt->score }} / {{ $attempt->total_points }} poin</p>
            </div>

            <div class="rounded-2xl bg-javora-accent-50 p-4 ring-1 ring-javora-accent-100">
                <p class="text-xs font-semibold text-slate-500">XP Didapat</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-accent-600">+{{ $attempt->xp_earned }}</p>
                @if (! $isRanked)
                    <p class="text-[11px] text-slate-400">Mode Latihan (0 XP)</p>
                @elseif ($attempt->xp_earned === 0)
                    <p class="text-[11px] text-slate-400">Belum melewati rekor</p>
                @elseif ($attempt->bonus_xp > 0)
                    <p class="text-[11px] font-semibold text-emerald-600">Termasuk bonus rank</p>
                @else
                    <p class="text-[11px] text-slate-400">Total {{ $attempt->user->xp }} XP</p>
                @endif
            </div>

            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200/70">
                <p class="text-xs font-semibold text-slate-500">Level Saat Ini</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-600">Lvl {{ $attempt->user->level }}</p>
                <p class="text-[11px] text-slate-400">Naik tiap 500 XP</p>
            </div>

            <div class="rounded-2xl bg-slate-50 p-4 ring-1 ring-slate-200/70">
                <p class="text-xs font-semibold text-slate-500">Sisa Nyawa</p>
                <p class="mt-1 text-2xl font-extrabold text-javora-600">
                    {{ $isRanked ? ($attempt->lives_remaining . ' / 3') : '∞' }}
                </p>
                <p class="text-[11px] text-slate-400">{{ $isRanked ? 'Nyawa kopi' : 'Tanpa batas' }}</p>
            </div>
        </div>

        @if (! empty($newlyUnlockedBadges))
            <div class="mt-6 max-w-2xl mx-auto rounded-2xl border border-javora-accent-100 bg-javora-accent-50/70 p-4 text-left">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-javora-accent-600">
                    🏆 Lencana Baru Terbuka ({{ count($newlyUnlockedBadges) }})
                </p>
                <div class="mt-2.5 flex flex-wrap gap-2">
                    @foreach ($newlyUnlockedBadges as $badge)
                        <span class="inline-flex items-center gap-2 rounded-xl bg-white px-3 py-1.5 text-xs font-bold text-javora-600 ring-1 ring-javora-accent-200/80 shadow-xs">
                            <span>
                                @switch($badge['icon'])
                                    @case('flag') 🚩 @break
                                    @case('check') ✓ @break
                                    @case('star') ★ @break
                                    @case('flame') 🔥 @break
                                    @case('trophy') 🏆 @break
                                    @case('bolt') ⚡ @break
                                    @default 🔖
                                @endswitch
                            </span>
                            <span>{{ $badge['title'] }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
            <form method="POST" action="{{ route('quizzes.start', $quiz) }}">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-javora-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-javora-700 cursor-pointer">
                    Coba Lagi
                </button>
            </form>

            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-javora-600 transition hover:bg-javora-50">
                Kembali ke Beranda
            </a>

            <a href="{{ route('leaderboard') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-javora-accent-500 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-javora-accent-600">
                Lihat Peringkat
            </a>
        </div>
    </section>

    {{-- Review & Pembahasan Soal (Hanya Mode Latihan) --}}
    @if ($isRanked)
        <section class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm ring-1 ring-slate-200/80 text-center">
            <span class="inline-flex items-center rounded-full bg-javora-50 px-3 py-1 text-xs font-bold text-javora-600 ring-1 ring-javora-100">
                Mode Rank • Anti-Curang
            </span>
            <h2 class="mt-3 text-lg sm:text-xl font-extrabold text-javora-600">
                Kunci Jawaban &amp; Pembahasan Disembunyikan
            </h2>
            <p class="mt-2 max-w-xl mx-auto text-xs sm:text-sm text-slate-500">
                Untuk menjaga keadilan Leaderboard, kunci jawaban dan pembahasan tidak ditampilkan pada Mode Rank.
                Mau belajar konsep dan lihat pembahasan lengkap? Coba <strong>Mode Latihan</strong> pada topik yang sama!
            </p>
            @if ($practiceQuiz)
                <form method="POST" action="{{ route('quizzes.start', $practiceQuiz) }}" class="mt-5">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-sky-700 cursor-pointer">
                        📘 Buka Mode Latihan ({{ $practiceQuiz->topic }})
                    </button>
                </form>
            @endif
        </section>
    @else
    <section class="space-y-4">
        <h2 class="text-lg sm:text-xl font-extrabold text-javora-600">
            Pembahasan Soal ({{ $questions->count() }})
        </h2>

        @php
            $formatInlineCode = fn (?string $text) => preg_replace(
                '/`([^`]+)`/',
                '<code class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[0.88em] font-semibold text-javora-700 ring-1 ring-slate-200/70">$1</code>',
                e((string) $text)
            );
        @endphp
        @foreach ($questions as $index => $question)
            @php
                $answer = $answersByQuestion->get($question->id);
                $correctOption = $question->options->firstWhere('is_correct', true);
                $isCorrect = $answer?->is_correct ?? false;
            @endphp

            <article class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-slate-200/80">
                <div class="flex items-start justify-between gap-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">
                        Soal {{ $index + 1 }} • {{ $question->points }} Poin
                    </span>
                    @if (! $answer)
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600">
                            Tidak Terjawab
                        </span>
                    @elseif ($isCorrect)
                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 ring-1 ring-emerald-200">
                            Benar
                        </span>
                    @else
                        <span class="rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 ring-1 ring-rose-200">
                            Salah
                        </span>
                    @endif
                </div>

                <h3 class="mt-2.5 text-sm sm:text-base font-bold text-javora-600">
                    {!! $formatInlineCode($question->question_text) !!}
                </h3>

                @if ($question->code_snippet)
                    <pre class="mt-3 rounded-2xl bg-javora-900 p-4 font-mono text-xs text-slate-100 overflow-x-auto"><code>{{ $question->code_snippet }}</code></pre>
                @endif

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs sm:text-sm">
                    <div class="rounded-xl p-3 {{ $answer ? ($isCorrect ? 'bg-emerald-50 text-emerald-900 ring-1 ring-emerald-200' : 'bg-rose-50 text-rose-900 ring-1 ring-rose-200') : 'bg-slate-50 text-slate-600 ring-1 ring-slate-200' }}">
                        <span class="block text-[11px] font-bold uppercase opacity-75">Jawaban Kamu</span>
                        <span class="font-semibold">{!! $formatInlineCode($answer?->option?->option_text ?? 'Belum dijawab') !!}</span>
                    </div>

                    <div class="rounded-xl bg-emerald-50/70 p-3 text-emerald-900 ring-1 ring-emerald-200/80">
                        <span class="block text-[11px] font-bold uppercase opacity-75">Kunci Jawaban</span>
                        <span class="font-semibold">{!! $formatInlineCode($correctOption?->option_text ?? '-') !!}</span>
                    </div>
                </div>

                @if ($question->explanation)
                    <div class="mt-3 rounded-xl bg-javora-50 p-3.5 text-xs sm:text-sm text-javora-700 ring-1 ring-javora-100">
                        <span class="font-bold">Pembahasan:</span> {!! $formatInlineCode($question->explanation) !!}
                    </div>
                @endif
            </article>
        @endforeach
    </section>
    @endif
</div>
@endsection
