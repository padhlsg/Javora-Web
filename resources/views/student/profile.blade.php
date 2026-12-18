@extends('layouts.app')

@section('title', 'Profil — Javora')

@section('content')
<div class="space-y-6">
    {{-- Kartu Profil Pengguna --}}
    <section class="rounded-3xl bg-white p-6 sm:p-7 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-javora-600 text-2xl font-extrabold text-white shadow-md shadow-javora-600/20">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <span class="inline-flex items-center rounded-full bg-javora-50 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-javora-600 ring-1 ring-javora-100">
                        {{ $user->isAdmin() ? 'Admin' : 'Mahasiswa' }}
                    </span>
                    <h1 class="mt-1 text-xl sm:text-2xl font-extrabold text-javora-600">{{ $user->name }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500">{{ $user->email }}</p>
                </div>
            </div>

            <button type="button" data-logout-trigger
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs sm:text-sm font-bold text-slate-600 transition hover:bg-rose-50 hover:border-rose-200 hover:text-rose-600 cursor-pointer">
                Keluar (Logout)
            </button>
        </div>

        {{-- Bar Rank & Statistik --}}
        <div class="mt-6 rounded-2xl bg-javora-50 p-4 ring-1 ring-javora-100">
            <div class="flex items-center justify-between gap-3 text-xs font-bold">
                <div class="flex items-center gap-2.5">
                    <x-rank-badge :tier="$rankInfo['tier']" :name="$rankInfo['name']" class="h-10 w-10 shrink-0" />
                    <div>
                        <span class="block text-sm font-extrabold text-javora-600">{{ $rankInfo['name'] }}</span>
                        <span class="text-[11px] font-medium text-slate-500">Rank Saat Ini</span>
                    </div>
                </div>
                <span class="text-javora-accent-600">
                    {{ $user->xp }} XP
                    @if ($rankInfo['next_min_xp'])
                        ({{ $user->xp }}/{{ $rankInfo['next_min_xp'] }})
                    @endif
                </span>
            </div>
            <div class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-white">
                <div class="h-full rounded-full bg-javora-accent-500 transition-all" style="width: {{ $rankInfo['progress_percent'] }}%"></div>
            </div>
            <p class="mt-2 text-[11px] text-slate-500">
                @if ($rankInfo['next_name'])
                    Butuh <span class="font-bold text-javora-600">{{ $rankInfo['xp_to_next'] }} XP</span> lagi untuk naik ke rank <span class="font-bold text-javora-accent-600">{{ $rankInfo['next_name'] }}</span>.
                @else
                    Kamu sudah mencapai rank tertinggi Java Grandmaster!
                @endif
            </p>

            {{-- Jalur Kenaikan Rank Java --}}
            <div class="mt-3.5 pt-3 border-t border-javora-200/70 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
                @foreach ($ranks as $tierItem)
                    @php
                        $isCurrent = $tierItem['tier'] === $rankInfo['tier'];
                        $isUnlocked = $user->xp >= $tierItem['min_xp'];
                    @endphp
                    <div class="rounded-xl px-2.5 py-2.5 text-center ring-1 transition {{ $isCurrent ? 'bg-javora-600 text-white ring-javora-600 shadow-sm' : ($isUnlocked ? 'bg-white text-javora-600 ring-javora-200' : 'bg-white/60 text-slate-400 ring-slate-200/70 opacity-60') }}">
                        <x-rank-badge :tier="$tierItem['tier']" :name="$tierItem['name']" class="mx-auto mb-1.5 h-9 w-9 {{ $isUnlocked ? '' : 'grayscale opacity-60' }}" />
                        <p class="text-[11px] font-extrabold truncate">{{ $tierItem['name'] }}</p>
                        <p class="text-[10px] {{ $isCurrent ? 'text-javora-accent-400 font-bold' : 'opacity-75' }}">{{ $tierItem['min_xp'] }} XP</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="rounded-2xl bg-slate-50 p-3.5 text-center ring-1 ring-slate-200/70">
                <p class="text-[11px] font-semibold text-slate-500">Total Selesai</p>
                <p class="mt-1 text-xl font-extrabold text-javora-600">{{ $finishedCount }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-3.5 text-center ring-1 ring-slate-200/70">
                <p class="text-[11px] font-semibold text-slate-500">Kuis Lulus</p>
                <p class="mt-1 text-xl font-extrabold text-emerald-600">{{ $passedCount }}</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-3.5 text-center ring-1 ring-slate-200/70">
                <p class="text-[11px] font-semibold text-slate-500">Rata-rata Skor</p>
                <p class="mt-1 text-xl font-extrabold text-javora-accent-600">{{ $averageScore }}%</p>
            </div>
            <div class="rounded-2xl bg-amber-50/70 p-3.5 text-center ring-1 ring-amber-200/70">
                <p class="text-[11px] font-semibold text-amber-700">Streak Harian</p>
                <p class="mt-1 text-xl font-extrabold text-amber-600">🔥 {{ $user->current_streak }}</p>
                <p class="text-[10px] text-amber-600/80">Terbaik: {{ $user->longest_streak }} hari</p>
            </div>
        </div>
    </section>

    {{-- Lencana & Pencapaian --}}
    <section class="rounded-3xl bg-white p-5 sm:p-6 shadow-sm ring-1 ring-slate-200/80">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-extrabold text-javora-600">Lencana Pencapaian</h2>
                <p class="text-xs text-slate-500">Kumpulkan badge dari aktivitas belajar dan kuis OOP Java</p>
            </div>
            <span class="text-xs font-bold text-javora-accent-600">
                {{ collect($badges)->where('unlocked', true)->count() }} / {{ count($badges) }} Terbuka
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach ($badges as $badge)
                <div class="flex items-start gap-3 rounded-2xl p-3.5 ring-1 transition {{ $badge['unlocked'] ? 'bg-javora-50/80 ring-javora-200' : 'bg-slate-50/70 ring-slate-200/70 opacity-60' }}">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-base font-bold {{ $badge['unlocked'] ? 'bg-javora-accent-500 text-white shadow-sm' : 'bg-slate-200 text-slate-500' }}">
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
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-extrabold text-javora-600 truncate">
                            {{ $badge['title'] }}
                        </h3>
                        <p class="mt-0.5 text-[11px] text-slate-500 leading-snug">
                            {{ $badge['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
