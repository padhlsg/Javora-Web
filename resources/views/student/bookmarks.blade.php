@extends('layouts.app')

@section('title', 'Soal Tersimpan — Javora')

@section('content')
<div class="space-y-6">
    <section class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-javora-600">Bookmark Soal</h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Kumpulan soal OOP Java yang kamu simpan untuk dipelajari ulang.
            </p>
        </div>
        <span class="inline-flex items-center self-start rounded-full bg-javora-50 px-3.5 py-1.5 text-xs font-bold text-javora-600 ring-1 ring-javora-100">
            {{ $bookmarks->count() }} Soal Tersimpan
        </span>
    </section>

    @if ($bookmarks->isEmpty())
        <section class="rounded-3xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200/80">
            <p class="text-sm font-bold text-slate-600">Belum ada soal yang disimpan ke Bookmark.</p>
            <p class="mt-1 text-xs text-slate-400">
                Tekan tombol Bookmark saat mengerjakan kuis atau di halaman pembahasan untuk menyimpan soal penting.
            </p>
            <a href="{{ route('dashboard') }}"
                class="mt-4 inline-flex items-center rounded-xl bg-javora-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-javora-700">
                Jelajahi Kuis
            </a>
        </section>
    @else
        <section class="space-y-4">
            @foreach ($bookmarks as $question)
                @php
                    $correctOption = $question->options->firstWhere('is_correct', true);
                @endphp
                <article class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-slate-200/80">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-full bg-javora-50 px-2.5 py-1 text-[11px] font-bold text-javora-600 ring-1 ring-javora-100">
                            {{ $question->quiz?->title ?? 'Kuis Java' }}
                        </span>

                        <form method="POST" action="{{ route('questions.bookmark', $question) }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-100 cursor-pointer">
                                Hapus Bookmark
                            </button>
                        </form>
                    </div>

                    <h2 class="mt-3 text-sm sm:text-base font-extrabold text-javora-600">
                        {{ $question->question_text }}
                    </h2>

                    @if ($question->code_snippet)
                        <pre class="mt-3 rounded-2xl bg-javora-900 p-4 font-mono text-xs text-slate-100 overflow-x-auto"><code>{{ $question->code_snippet }}</code></pre>
                    @endif

                    @if ($correctOption)
                        <div class="mt-4 rounded-xl bg-emerald-50 p-3 text-xs sm:text-sm text-emerald-900 ring-1 ring-emerald-200">
                            <span class="block text-[11px] font-bold uppercase opacity-75">Jawaban Benar</span>
                            <span class="font-semibold">{{ $correctOption->option_text }}</span>
                        </div>
                    @endif

                    @if ($question->explanation)
                        <div class="mt-3 rounded-xl bg-javora-50 p-3.5 text-xs sm:text-sm text-javora-700 ring-1 ring-javora-100">
                            <span class="font-bold">Pembahasan:</span> {{ $question->explanation }}
                        </div>
                    @endif
                </article>
            @endforeach
        </section>
    @endif
</div>
@endsection
