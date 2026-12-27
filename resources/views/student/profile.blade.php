@extends('layouts.app')

@php
    $isOwnProfile = $isOwnProfile ?? true;
@endphp

@section('title', ($isOwnProfile ? 'Profil' : 'Profil ' . $user->name) . ' — Javora')

@section('content')
@if ($isOwnProfile)
    <x-avatar-cropper-modal :user="$user" />
@endif

<div class="space-y-5">
    {{-- Steam-Style Hero Banner (Winter Navy + Framed Avatar + Rank Level) --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#081529] via-[#10294a] to-[#1b406e] p-5 sm:p-6 text-white shadow-lg shadow-sky-950/20 ring-1 ring-sky-300/20">
        <div class="pointer-events-none absolute -top-20 -right-16 h-64 w-64 rounded-full bg-sky-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-16 h-56 w-56 rounded-full bg-javora-accent-500/15 blur-3xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            {{-- Kiri: Framed Avatar & Identitas --}}
            <div class="flex items-center gap-4 min-w-0">
                <div class="relative shrink-0">
                    @if ($isOwnProfile)
                        <button
                            type="button"
                            data-avatar-modal-trigger
                            title="Ubah foto profil"
                            class="group relative block rounded-2xl focus:outline-none focus:ring-2 focus:ring-javora-accent-400 cursor-pointer"
                        >
                            <x-user-avatar
                                :user="$user"
                                text-class="text-3xl"
                                class="h-20 w-20 sm:h-22 sm:w-22 rounded-2xl bg-gradient-to-br from-javora-500 to-javora-900 text-white shadow-xl ring-2 ring-javora-accent-400/80 transition group-hover:brightness-90"
                            />
                            <span class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center rounded-2xl bg-slate-950/55 text-white opacity-0 transition group-hover:opacity-100">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z" />
                                    <circle cx="12" cy="13" r="3" />
                                </svg>
                                <span class="mt-0.5 text-[10px] font-bold">Ubah Foto</span>
                            </span>
                        </button>
                    @else
                        <x-user-avatar
                            :user="$user"
                            text-class="text-3xl"
                            class="h-20 w-20 sm:h-22 sm:w-22 rounded-2xl bg-gradient-to-br from-javora-500 to-javora-900 text-white shadow-xl ring-2 ring-javora-accent-400/80"
                        />
                    @endif
                    @if (! empty($leaderboardRank))
                        <span class="absolute -bottom-2 -right-2 inline-flex items-center rounded-lg bg-javora-accent-500 px-2 py-0.5 text-[11px] font-extrabold text-white shadow-md ring-2 ring-[#081529]">
                            #{{ $leaderboardRank }}
                        </span>
                    @endif
                </div>

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-sky-200 ring-1 ring-white/15">
                            {{ $user->isAdmin() ? 'Admin' : 'Mahasiswa' }}
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-500/20 px-2.5 py-0.5 text-[10px] font-bold text-amber-200 ring-1 ring-amber-400/30">
                            🔥 {{ $user->current_streak }} Hari Streak
                        </span>
                    </div>
                    <h1 class="mt-1.5 text-xl sm:text-2xl font-extrabold tracking-tight text-white truncate">
                        {{ $user->name }}
                    </h1>
                    @if ($isOwnProfile)
                        <div class="mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="text-xs sm:text-sm text-sky-200/80 truncate">{{ $user->email }}</p>
                            <button
                                type="button"
                                data-avatar-modal-trigger
                                class="inline-flex items-center gap-1 text-[11px] font-bold text-javora-accent-400 transition hover:text-javora-accent-100 cursor-pointer"
                            >
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z" />
                                    <circle cx="12" cy="13" r="3" />
                                </svg>
                                <span>Ubah Foto</span>
                            </button>
                        </div>
                    @else
                        <p class="text-xs sm:text-sm text-sky-200/80 truncate">
                            Peserta Latihan OOP Java • Bergabung {{ $user->created_at?->diffForHumans() }}
                        </p>
                    @endif
                </div>
            </div>

            {{-- Kanan: Level / Rank Box ala Steam + Tombol Aksi --}}
            <div class="flex flex-col sm:flex-row md:flex-col items-stretch sm:items-center md:items-end gap-3 shrink-0">
                <div class="flex items-center gap-3 rounded-2xl bg-white/10 px-4 py-2.5 ring-1 ring-white/15 backdrop-blur-sm min-w-[235px]">
                    <x-rank-badge :tier="$rankInfo['tier']" :name="$rankInfo['name']" class="h-10 w-10 shrink-0" />
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-white truncate">{{ $rankInfo['name'] }}</span>
                            <span class="text-xs font-extrabold text-javora-accent-400 shrink-0">{{ $user->xp }} XP</span>
                        </div>
                        <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-white/15">
                            <div class="h-full rounded-full bg-gradient-to-r from-javora-accent-500 to-amber-400 transition-all" style="width: {{ $rankInfo['progress_percent'] }}%"></div>
                        </div>
                        <p class="mt-1 text-[10px] text-sky-200/80">
                            @if ($rankInfo['next_name'])
                                {{ $rankInfo['xp_to_next'] }} XP lagi ke {{ $rankInfo['next_name'] }}
                            @else
                                Rank tertinggi Java Grandmaster!
                            @endif
                        </p>
                    </div>
                </div>

                @if ($isOwnProfile)
                    <button type="button" data-logout-trigger
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-bold text-sky-100 transition hover:bg-rose-500/20 hover:border-rose-300/40 hover:text-white cursor-pointer">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" x2="9" y1="12" y2="12" />
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                @else
                    <a href="{{ route('leaderboard') }}"
                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-bold text-sky-100 transition hover:bg-white/20 hover:text-white">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        <span>Kembali ke Peringkat</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Grid 2 Kolom ala Steam Profile (Kiri: Utama, Kanan: Showcase Lencana & Ringkasan) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        {{-- Kolom Kiri (8/12): Jalur Rank Ringkas + Recent Activity --}}
        <div class="lg:col-span-8 space-y-5">
            {{-- Jalur Kenaikan Rank Java (Kompak 1 Baris) --}}
            <section class="rounded-3xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-slate-200/80">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="text-sm font-extrabold text-javora-600">Jalur Rank Java</h2>
                    <span class="text-[11px] font-semibold text-slate-400">
                        {{ collect($ranks)->filter(fn ($r) => $user->xp >= $r['min_xp'])->count() }} / {{ count($ranks) }} Terbuka
                    </span>
                </div>

                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                    @foreach ($ranks as $tierItem)
                        @php
                            $isCurrent = $tierItem['tier'] === $rankInfo['tier'];
                            $isUnlocked = $user->xp >= $tierItem['min_xp'];
                        @endphp
                        <div class="rounded-xl px-2 py-2 text-center ring-1 transition {{ $isCurrent ? 'bg-javora-600 text-white ring-javora-600 shadow-sm' : ($isUnlocked ? 'bg-javora-50/70 text-javora-600 ring-javora-200' : 'bg-slate-50/70 text-slate-400 ring-slate-200/70 opacity-60') }}">
                            <x-rank-badge :tier="$tierItem['tier']" :name="$tierItem['name']" class="mx-auto mb-1 h-7 w-7 {{ $isUnlocked ? '' : 'grayscale opacity-60' }}" />
                            <p class="text-[10px] font-extrabold leading-tight truncate" title="{{ $tierItem['name'] }}">{{ $tierItem['name'] }}</p>
                            <p class="text-[9px] mt-0.5 {{ $isCurrent ? 'text-javora-accent-400 font-bold' : 'opacity-75' }}">{{ $tierItem['min_xp'] }} XP</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Recent Activity ala Steam --}}
            <section class="rounded-3xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-slate-200/80">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-javora-600">Aktivitas Terbaru</h2>
                        <p class="text-[11px] text-slate-500">
                            {{ $isOwnProfile ? 'Kuis terakhir yang baru saja kamu selesaikan' : 'Kuis terakhir yang diselesaikan oleh ' . $user->name }}
                        </p>
                    </div>
                    @if ($isOwnProfile && $finishedCount > 0)
                        <a href="{{ route('history.index') }}" class="text-xs font-bold text-javora-accent-600 hover:underline shrink-0">
                            Lihat Semua →
                        </a>
                    @endif
                </div>

                @if ($recentAttempts->isEmpty())
                    <div class="mt-4 rounded-2xl bg-slate-50/80 p-6 text-center ring-1 ring-slate-200/60">
                        <p class="text-xs sm:text-sm font-medium text-slate-500">
                            {{ $isOwnProfile ? 'Belum ada kuis yang diselesaikan.' : $user->name . ' belum menyelesaikan kuis.' }}
                        </p>
                        @if ($isOwnProfile)
                            <a href="{{ route('dashboard') }}" class="mt-2.5 inline-flex items-center rounded-xl bg-javora-600 px-3.5 py-2 text-xs font-bold text-white hover:bg-javora-500">
                                Mulai Kuis Pertama
                            </a>
                        @endif
                    </div>
                @else
                    <div class="mt-3 space-y-2.5">
                        @foreach ($recentAttempts->take(4) as $attempt)
                            @php
                                $finishedAt = $attempt->completed_at ?? $attempt->updated_at;
                                $scorePercent = (int) round($attempt->percentage);
                                $difficultyLabel = match ($attempt->quiz?->difficulty) {
                                    'intermediate' => 'Intermediate',
                                    'advanced' => 'Advanced',
                                    default => 'Beginner',
                                };
                            @endphp
                            <div class="rounded-2xl bg-slate-50/80 p-3.5 ring-1 ring-slate-200/70 transition hover:bg-javora-50/50 hover:ring-javora-200">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <h3 class="text-xs sm:text-sm font-extrabold text-javora-600 truncate">
                                                {{ $attempt->quiz?->title ?? 'Kuis Java' }}
                                            </h3>
                                            <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-slate-600 ring-1 ring-slate-200/80">
                                                {{ $difficultyLabel }}
                                            </span>
                                        </div>
                                        <p class="mt-0.5 text-[11px] text-slate-400">
                                            Dikerjakan {{ $finishedAt?->diffForHumans() }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $attempt->is_passed ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-200' }}">
                                            {{ $attempt->is_passed ? 'Lulus' : 'Belum Lulus' }}
                                        </span>
                                        <span class="text-xs font-extrabold text-javora-accent-600">
                                            +{{ $attempt->xp_earned }} XP
                                        </span>
                                    </div>
                                </div>

                                {{-- Mini Progress Bar Skor ala Steam Achievement Bar --}}
                                <div class="mt-2.5 flex items-center gap-3">
                                    <div class="flex-1 h-1.5 overflow-hidden rounded-full bg-slate-200/80">
                                        <div class="h-full rounded-full {{ $attempt->is_passed ? 'bg-emerald-500' : 'bg-javora-accent-500' }}" style="width: {{ max(4, $scorePercent) }}%"></div>
                                    </div>
                                    <span class="text-[11px] font-extrabold text-javora-600 shrink-0">{{ $scorePercent }}%</span>
                                    @if ($isOwnProfile)
                                        <a href="{{ route('attempts.result', $attempt) }}"
                                            class="text-[11px] font-bold text-javora-accent-600 hover:underline shrink-0">
                                            Pembahasan →
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- Kolom Kanan (4/12): Statistik Ringkas + Showcase Lencana ala Steam --}}
        <aside class="lg:col-span-4 space-y-5">
            {{-- Statistik 2x2 Kompak --}}
            <section class="rounded-3xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-slate-200/80">
                <h2 class="text-sm font-extrabold text-javora-600 mb-3">Ringkasan Belajar</h2>
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="rounded-2xl bg-slate-50 p-3 text-center ring-1 ring-slate-200/70">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Selesai</p>
                        <p class="mt-0.5 text-lg font-extrabold text-javora-600">{{ $finishedCount }}</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-50/60 p-3 text-center ring-1 ring-emerald-200/70">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-emerald-700/80">Lulus</p>
                        <p class="mt-0.5 text-lg font-extrabold text-emerald-600">{{ $passedCount }}</p>
                    </div>
                    <div class="rounded-2xl bg-javora-accent-50/60 p-3 text-center ring-1 ring-javora-accent-200/70">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Rata-rata</p>
                        <p class="mt-0.5 text-lg font-extrabold text-javora-accent-600">{{ $averageScore }}%</p>
                    </div>
                    <div class="rounded-2xl bg-amber-50/70 p-3 text-center ring-1 ring-amber-200/70">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-amber-700">Streak Terbaik</p>
                        <p class="mt-0.5 text-lg font-extrabold text-amber-600">🔥 {{ $user->longest_streak }}</p>
                    </div>
                </div>
            </section>

            {{-- Showcase Lencana Pencapaian ala Steam Badges --}}
            <section class="rounded-3xl bg-white p-4 sm:p-5 shadow-sm ring-1 ring-slate-200/80">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <h2 class="text-sm font-extrabold text-javora-600">Lencana Pencapaian</h2>
                    <span class="rounded-full bg-javora-accent-50 px-2.5 py-0.5 text-[11px] font-extrabold text-javora-accent-600 ring-1 ring-javora-accent-100">
                        {{ collect($badges)->where('unlocked', true)->count() }} / {{ count($badges) }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2.5">
                    @foreach ($badges as $badge)
                        @php
                            $col = $loop->index % 3;
                            $popoverPos = match ($col) {
                                0 => 'left-0',
                                2 => 'right-0',
                                default => 'left-1/2 -translate-x-1/2',
                            };
                        @endphp
                        <div
                            tabindex="0"
                            class="group relative flex flex-col items-center rounded-2xl p-2.5 text-center ring-1 cursor-default select-none transition-all duration-200 ease-out hover:-translate-y-1 hover:scale-[1.04] hover:z-30 hover:shadow-lg hover:shadow-sky-950/15 focus-visible:z-30 focus-visible:-translate-y-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-javora-accent-400 {{ $badge['unlocked'] ? 'bg-javora-50/80 ring-javora-200 hover:bg-white hover:ring-javora-accent-300' : 'bg-slate-50/70 ring-slate-200/70 opacity-60 hover:opacity-100 hover:bg-white hover:ring-slate-300' }}"
                        >
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl text-base font-bold transition-transform duration-200 group-hover:scale-110 {{ $badge['unlocked'] ? 'bg-javora-accent-500 text-white shadow-sm group-hover:shadow-md group-hover:shadow-javora-accent-500/30' : 'bg-slate-200 text-slate-500 group-hover:bg-slate-300' }}">
                                @switch($badge['icon'])
                                    @case('flag') 🚩 @break
                                    @case('check') ✓ @break
                                    @case('star') ★ @break
                                    @case('flame') 🔥 @break
                                    @case('trophy') 🏆 @break
                                    @case('bolt') ⚡ @break
                                    @default 🔖
                                @endswitch
                            </div>
                            <p class="mt-1.5 text-[10px] font-extrabold text-javora-600 leading-tight line-clamp-2">
                                {{ $badge['title'] }}
                            </p>

                            {{-- Tooltip Penjelasan Timbul saat Hover / Focus --}}
                            <div
                                role="tooltip"
                                class="pointer-events-none absolute bottom-full mb-2.5 {{ $popoverPos }} z-40 w-52 rounded-2xl border border-sky-300/25 bg-[#081529]/95 p-3 text-left text-white shadow-xl shadow-sky-950/40 backdrop-blur-md opacity-0 translate-y-1.5 scale-95 transition-all duration-200 ease-out group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100 group-focus-visible:opacity-100 group-focus-visible:translate-y-0 group-focus-visible:scale-100"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $badge['unlocked'] ? 'text-emerald-300' : 'text-slate-400' }}">
                                        {{ $badge['unlocked'] ? '✓ Terbuka' : '🔒 Terkunci' }}
                                    </span>
                                    @if ($badge['unlocked'] && ! empty($badge['awarded_at']))
                                        <span class="text-[9px] text-sky-200/75">
                                            {{ $badge['awarded_at']->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 text-xs font-extrabold text-white">
                                    {{ $badge['title'] }}
                                </p>
                                <p class="mt-0.5 text-[11px] text-slate-300 leading-snug">
                                    {{ $badge['description'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
