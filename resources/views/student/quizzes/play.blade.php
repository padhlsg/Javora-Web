@extends('layouts.app')

@section('title', $quiz->title . ' — Javora')
@section('hide_nav', 'true')

@section('content')
@php
    $progressPercent = (int) round((($currentNumber - 1) / max(1, $totalQuestions)) * 100);
    $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
@endphp

<div class="min-h-screen bg-slate-50 flex flex-col">
    {{-- Header Kuis Fokus --}}
    <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <form method="POST" action="{{ route('attempts.save-draft', $attempt) }}">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-javora-50 hover:text-javora-600 cursor-pointer">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    <span class="hidden sm:inline">Simpan Draft &amp; Keluar</span>
                    <span class="sm:hidden">Draft</span>
                </button>
            </form>

            <div class="flex items-center gap-2 sm:gap-3">
                {{-- Indikator 3 Nyawa Kopi --}}
                <div id="lives-indicator" class="inline-flex items-center gap-1 rounded-full bg-javora-50 px-3 py-1.5 ring-1 ring-javora-100" title="Sisa nyawa kopi">
                    @for ($i = 1; $i <= 3; $i++)
                        <svg data-life="{{ $i }}"
                            class="h-4 w-4 transition {{ $i <= $attempt->lives_remaining ? 'text-javora-accent-500' : 'text-slate-300' }}"
                            viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18 8h1a4 4 0 0 1 0 8h-1v1a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8a1 1 0 0 1 1-1h15a1 1 0 0 1 0 1Zm0 6h1a2 2 0 1 0 0-4h-1v4ZM6 2a1 1 0 0 1 1 1v2a1 1 0 1 1-2 0V3a1 1 0 0 1 1-1Zm4 0a1 1 0 0 1 1 1v2a1 1 0 1 1-2 0V3a1 1 0 0 1 1-1Zm4 0a1 1 0 0 1 1 1v2a1 1 0 1 1-2 0V3a1 1 0 0 1 1-1Z" />
                        </svg>
                    @endfor
                </div>

                {{-- XP Badge --}}
                <span id="xp-badge" class="inline-flex items-center gap-1 rounded-full bg-javora-accent-50 px-3 py-1.5 text-xs font-bold text-javora-accent-600 ring-1 ring-javora-accent-100">
                    ⚡ <span id="user-xp-value">{{ auth()->user()->xp }}</span> XP
                </span>
            </div>
        </div>
    </header>

    {{-- Isi Soal --}}
    <main class="flex-1 mx-auto max-w-3xl w-full px-4 sm:px-6 py-6 sm:py-8">
        {{-- Bar Progres & Timer --}}
        <div class="flex items-center justify-between gap-3 mb-2">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    {{ $quiz->title }}
                </p>
                <p class="text-sm sm:text-base font-extrabold text-javora-600">
                    Pertanyaan {{ $currentNumber }} / {{ $totalQuestions }}
                </p>
            </div>

            @if ($remainingSeconds !== null)
                <div id="quiz-timer"
                    class="inline-flex items-center gap-1.5 rounded-xl bg-rose-50 px-3 py-1.5 text-xs sm:text-sm font-mono font-bold text-rose-600 ring-1 ring-rose-200">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    <span id="timer-display">--:--</span>
                </div>
                <form id="timeout-form" method="POST" action="{{ route('attempts.finish', $attempt) }}" class="hidden">
                    @csrf
                </form>
            @endif
        </div>

        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200 mb-6">
            <div class="h-full rounded-full bg-javora-600 transition-all duration-300" style="width: {{ max(8, $progressPercent) }}%"></div>
        </div>

        {{-- Kartu Pertanyaan --}}
        <div class="rounded-3xl bg-white p-5 sm:p-7 shadow-sm ring-1 ring-slate-200/80">
            <div class="flex items-start justify-between gap-3">
                <h1 class="text-base sm:text-lg font-extrabold text-javora-600 leading-relaxed flex-1">
                    {{ $question->question_text }}
                </h1>

                <button
                    type="button"
                    id="bookmark-toggle-btn"
                    data-url="{{ route('questions.bookmark', $question) }}"
                    data-bookmarked="{{ $isBookmarked ? '1' : '0' }}"
                    class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border px-3 py-1.5 text-xs font-bold transition cursor-pointer {{ $isBookmarked ? 'border-amber-300 bg-amber-50 text-amber-700' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}"
                    title="Simpan soal ke Bookmark"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $isBookmarked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                    </svg>
                    <span>{{ $isBookmarked ? 'Tersimpan' : 'Bookmark' }}</span>
                </button>
            </div>

            @if ($question->code_snippet)
                <div class="mt-4 rounded-2xl bg-javora-900 ring-1 ring-javora-700 overflow-hidden shadow-inner">
                    <div class="flex items-center justify-between border-b border-white/10 px-4 py-2">
                        <div class="flex items-center gap-1.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                        </div>
                        <span class="font-mono text-[11px] text-slate-400">Java</span>
                    </div>
                    <pre class="p-4 sm:p-5 font-mono text-xs sm:text-sm leading-relaxed text-slate-100 overflow-x-auto"><code>{{ $question->code_snippet }}</code></pre>
                </div>
            @endif

            {{-- Pilihan Jawaban (4 Opsi Acak) --}}
            <div id="options-list" class="mt-6 space-y-3" role="radiogroup" aria-label="Pilihan jawaban">
                @foreach ($options as $idx => $option)
                    <button
                        type="button"
                        data-option-id="{{ $option->id }}"
                        class="option-btn group flex w-full items-center gap-3.5 rounded-2xl border border-slate-200 bg-white p-4 text-left transition hover:border-javora-500 hover:bg-javora-50/50 focus:outline-none cursor-pointer"
                    >
                        <span class="option-letter flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-extrabold text-slate-600 transition group-hover:bg-javora-600 group-hover:text-white">
                            {{ $letters[$idx] ?? ($idx + 1) }}
                        </span>
                        <span class="flex-1 text-sm font-semibold text-slate-800 leading-snug">
                            {{ $option->option_text }}
                        </span>
                    </button>
                @endforeach
            </div>

            {{-- Area Umpan Balik Langsung (Muncul setelah submit) --}}
            <div id="feedback-box" class="hidden mt-6 rounded-2xl p-4 sm:p-5 border">
                <div class="flex items-start gap-3">
                    <span id="feedback-icon" class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-sm font-bold"></span>
                    <div class="flex-1">
                        <p id="feedback-title" class="text-sm sm:text-base font-extrabold"></p>
                        <p id="feedback-explanation" class="mt-1 text-xs sm:text-sm leading-relaxed"></p>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="mt-6 flex flex-col sm:flex-row gap-3">
                <button
                    type="button"
                    id="submit-answer-btn"
                    disabled
                    class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-javora-600 px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-javora-600/20 transition hover:bg-javora-700 disabled:opacity-45 disabled:cursor-not-allowed cursor-pointer"
                >
                    <span>Kirim Jawaban</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m22 2-7 20-4-9-9-4Z" />
                        <path d="M22 2 11 13" />
                    </svg>
                </button>

                <a
                    id="next-question-btn"
                    href="#"
                    class="hidden flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-javora-accent-500 px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-javora-accent-500/25 transition hover:bg-javora-accent-600"
                >
                    <span id="next-question-label">Soal Berikutnya</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const optionButtons = document.querySelectorAll('.option-btn');
        const submitBtn = document.getElementById('submit-answer-btn');
        const nextBtn = document.getElementById('next-question-btn');
        const nextLabel = document.getElementById('next-question-label');
        const feedbackBox = document.getElementById('feedback-box');
        const feedbackIcon = document.getElementById('feedback-icon');
        const feedbackTitle = document.getElementById('feedback-title');
        const feedbackExplanation = document.getElementById('feedback-explanation');
        const userXpEl = document.getElementById('user-xp-value');
        const bookmarkBtn = document.getElementById('bookmark-toggle-btn');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        if (bookmarkBtn) {
            bookmarkBtn.addEventListener('click', async () => {
                try {
                    const res = await fetch(bookmarkBtn.dataset.url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });
                    const data = await res.json();
                    const saved = Boolean(data.bookmarked);
                    bookmarkBtn.dataset.bookmarked = saved ? '1' : '0';
                    bookmarkBtn.classList.toggle('border-amber-300', saved);
                    bookmarkBtn.classList.toggle('bg-amber-50', saved);
                    bookmarkBtn.classList.toggle('text-amber-700', saved);
                    bookmarkBtn.classList.toggle('border-slate-200', !saved);
                    bookmarkBtn.classList.toggle('bg-white', !saved);
                    bookmarkBtn.classList.toggle('text-slate-600', !saved);
                    bookmarkBtn.querySelector('svg').setAttribute('fill', saved ? 'currentColor' : 'none');
                    bookmarkBtn.querySelector('span').textContent = saved ? 'Tersimpan' : 'Bookmark';
                } catch (err) {
                    // ignore transient network errors
                }
            });
        }

        let selectedOptionId = null;
        let locked = false;

        optionButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (locked) return;

                selectedOptionId = btn.dataset.optionId;
                submitBtn.disabled = false;

                optionButtons.forEach((other) => {
                    other.classList.remove('border-javora-600', 'bg-javora-50', 'ring-2', 'ring-javora-600/20');
                    other.classList.add('border-slate-200', 'bg-white');
                    const letter = other.querySelector('.option-letter');
                    letter.classList.remove('bg-javora-600', 'text-white');
                    letter.classList.add('bg-slate-100', 'text-slate-600');
                });

                btn.classList.remove('border-slate-200', 'bg-white');
                btn.classList.add('border-javora-600', 'bg-javora-50', 'ring-2', 'ring-javora-600/20');
                const activeLetter = btn.querySelector('.option-letter');
                activeLetter.classList.remove('bg-slate-100', 'text-slate-600');
                activeLetter.classList.add('bg-javora-600', 'text-white');
            });
        });

        submitBtn.addEventListener('click', async () => {
            if (!selectedOptionId || locked) return;
            locked = true;
            submitBtn.disabled = true;
            submitBtn.querySelector('span').textContent = 'Memeriksa...';

            try {
                const response = await fetch("{{ route('attempts.answer', $attempt) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        question_id: {{ $question->id }},
                        option_id: Number(selectedOptionId),
                    }),
                });

                const data = await response.json();

                // Update warna pilihan (benar = hijau, salah dipilih = merah)
                optionButtons.forEach((btn) => {
                    btn.disabled = true;
                    const optId = Number(btn.dataset.optionId);
                    btn.classList.remove('border-javora-600', 'bg-javora-50', 'ring-2', 'ring-javora-600/20', 'hover:border-javora-500');

                    if (optId === Number(data.correct_option_id)) {
                        btn.classList.add('border-emerald-500', 'bg-emerald-50');
                    } else if (optId === Number(selectedOptionId) && !data.is_correct) {
                        btn.classList.add('border-rose-400', 'bg-rose-50');
                    }
                });

                // Update indikator nyawa kopi
                document.querySelectorAll('#lives-indicator [data-life]').forEach((icon) => {
                    const idx = Number(icon.dataset.life);
                    icon.classList.toggle('text-javora-accent-500', idx <= data.lives_remaining);
                    icon.classList.toggle('text-slate-300', idx > data.lives_remaining);
                });

                if (userXpEl && typeof data.user_xp !== 'undefined') {
                    userXpEl.textContent = data.user_xp;
                }

                // Tampilkan umpan balik langsung
                feedbackBox.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900', 'bg-rose-50', 'border-rose-200', 'text-rose-900');

                if (data.is_correct) {
                    feedbackBox.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
                    feedbackIcon.className = 'mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white text-sm font-bold';
                    feedbackIcon.textContent = '✓';
                    feedbackTitle.textContent = 'Jawaban Benar! (+10 XP)';
                } else {
                    feedbackBox.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
                    feedbackIcon.className = 'mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white text-sm font-bold';
                    feedbackIcon.textContent = '✕';
                    feedbackTitle.textContent = 'Kurang Tepat (-1 Nyawa Kopi) • Jawaban benar: ' + (data.correct_option_text || '-');
                }

                feedbackExplanation.textContent = data.explanation || '';

                submitBtn.classList.add('hidden');
                nextBtn.href = data.next_url;
                nextLabel.textContent = data.finished ? 'Lihat Hasil & Pembahasan' : 'Soal Berikutnya';
                nextBtn.classList.remove('hidden');
            } catch (err) {
                locked = false;
                submitBtn.disabled = false;
                submitBtn.querySelector('span').textContent = 'Kirim Jawaban';
                alert('Gagal mengirim jawaban. Periksa koneksi lalu coba lagi.');
            }
        });

        @if ($remainingSeconds !== null)
            let secondsLeft = {{ (int) $remainingSeconds }};
            const timerDisplay = document.getElementById('timer-display');
            const timeoutForm = document.getElementById('timeout-form');

            const renderTimer = () => {
                const mins = Math.floor(secondsLeft / 60);
                const secs = secondsLeft % 60;
                timerDisplay.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            };

            renderTimer();
            const timerInterval = setInterval(() => {
                if (locked) return;
                secondsLeft -= 1;
                if (secondsLeft <= 0) {
                    clearInterval(timerInterval);
                    timerDisplay.textContent = '00:00';
                    if (timeoutForm) timeoutForm.submit();
                    return;
                }
                renderTimer();
            }, 1000);
        @endif
    })();
</script>
@endpush
