@extends('layouts.app')

@section('title', 'Papan Peringkat — Javora')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-javora-600">Papan Peringkat</h1>
        <p class="mt-1 text-sm text-slate-500">
            Peringkat mahasiswa berdasarkan total XP dari kuis OOP Java
        </p>
    </div>

    {{-- Podium Top 3 --}}
    @if ($topThree->isNotEmpty())
        @php
            $first = $topThree->get(0);
            $second = $topThree->get(1);
            $third = $topThree->get(2);
            $podiumOrder = array_values(array_filter([$second, $first, $third]));
        @endphp

        <section class="rounded-3xl bg-white p-6 sm:p-8 shadow-sm ring-1 ring-slate-200/80">
            <div class="grid grid-cols-3 items-end gap-3 sm:gap-6 max-w-xl mx-auto text-center">
                @foreach ($podiumOrder as $entry)
                    @php
                        $isFirst = $entry['rank'] === 1;
                        $badgeColor = match ($entry['rank']) {
                            1 => 'bg-amber-400 text-amber-950',
                            2 => 'bg-slate-300 text-slate-800',
                            default => 'bg-orange-300 text-orange-950',
                        };
                    @endphp

                    <div class="flex flex-col items-center {{ $isFirst ? '-mt-4' : '' }}">
                        <a href="{{ route('users.show', $entry['user']) }}"
                            title="Lihat profil {{ $entry['user']->name }}"
                            class="group flex flex-col items-center max-w-full focus:outline-none">
                            <div class="relative transition-transform duration-200 group-hover:scale-105">
                                <x-user-avatar
                                    :user="$entry['user']"
                                    :text-class="$isFirst ? 'text-xl sm:text-2xl' : 'text-lg sm:text-xl'"
                                    class="rounded-full text-white shadow-md {{ $isFirst ? 'h-16 w-16 sm:h-20 sm:w-20 bg-javora-600 ring-4 ring-amber-300' : 'h-13 w-13 sm:h-16 sm:w-16 bg-javora-500 ring-2 ring-slate-200' }}"
                                />
                                <span class="absolute -bottom-1.5 -right-1.5 flex h-6 w-6 items-center justify-center rounded-full text-xs font-extrabold shadow {{ $badgeColor }}">
                                    {{ $entry['rank'] }}
                                </span>
                            </div>

                            <p class="mt-3 text-xs sm:text-sm font-extrabold text-javora-600 truncate max-w-full transition-colors group-hover:text-javora-accent-600 group-hover:underline">
                                {{ $entry['user']->name }}
                            </p>
                        </a>
                        <p class="text-[11px] sm:text-xs font-bold text-javora-accent-600">
                            {{ $entry['user']->xp }} XP
                        </p>
                        @php $podiumRank = $entry['user']->rankInfo(); @endphp
                        <div class="mt-1 inline-flex items-center justify-center gap-1">
                            <x-rank-badge :tier="$podiumRank['tier']" :name="$podiumRank['name']" class="h-5 w-5 shrink-0" />
                            <span class="text-[10px] font-semibold text-slate-500">{{ $podiumRank['name'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Highlight Posisi Pengguna Saat Ini --}}
    @if ($currentUser->isStudent())
        @php $myRankInfo = $currentUser->rankInfo(); @endphp
        <section class="rounded-2xl bg-javora-600 p-4 sm:p-5 text-white shadow-md shadow-javora-600/20 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-sm font-extrabold">
                    #{{ $currentRank }}
                </span>
                <x-user-avatar :user="$currentUser" text-class="text-xs" class="h-10 w-10 shrink-0 rounded-full bg-white/15 text-white ring-1 ring-white/25" />
                <div>
                    <p class="text-sm sm:text-base font-extrabold">
                        {{ $currentUser->name }} <span class="text-javora-accent-400">(Kamu)</span>
                    </p>
                    <p class="text-xs text-javora-200">
                        {{ $myRankInfo['name'] }} • Teruskan semangat latihanmu!
                    </p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-lg sm:text-xl font-extrabold text-javora-accent-400">{{ $currentUser->xp }}</p>
                <p class="text-[11px] text-javora-200">Total XP</p>
            </div>
        </section>
    @endif

    {{-- Daftar Peringkat Lainnya --}}
    <section class="rounded-3xl bg-white shadow-sm ring-1 ring-slate-200/80 overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-sm font-extrabold text-javora-600">Semua Peringkat</h2>
        </div>

        @if ($topThree->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                Belum ada data peringkat mahasiswa.
            </div>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($topThree->concat($others) as $entry)
                    @php
                        $isMe = $entry['user']->id === $currentUser->id;
                        $entryRankInfo = $entry['user']->rankInfo();
                    @endphp
                    <li class="flex items-center justify-between gap-4 px-5 py-3.5 {{ $isMe ? 'bg-javora-accent-50/70' : '' }}">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <span class="w-7 text-center text-sm font-extrabold {{ $entry['rank'] <= 3 ? 'text-javora-accent-600' : 'text-slate-400' }}">
                                #{{ $entry['rank'] }}
                            </span>
                            <a href="{{ route('users.show', $entry['user']) }}"
                                title="Lihat profil {{ $entry['user']->name }}"
                                class="group flex items-center gap-3.5 min-w-0 focus:outline-none">
                                <x-user-avatar
                                    :user="$entry['user']"
                                    text-class="text-xs"
                                    class="h-9 w-9 shrink-0 rounded-full bg-javora-100 text-javora-600 transition group-hover:ring-2 group-hover:ring-javora-accent-400 group-hover:scale-105"
                                />
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-javora-600 truncate transition-colors group-hover:text-javora-accent-600 group-hover:underline">
                                        {{ $entry['user']->name }}
                                        @if ($isMe)
                                            <span class="ml-1 rounded-full bg-javora-accent-500 px-2 py-0.5 text-[10px] font-bold text-white">Kamu</span>
                                        @endif
                                    </p>
                                    <div class="mt-0.5 flex items-center gap-1.5">
                                        <x-rank-badge :tier="$entryRankInfo['tier']" :name="$entryRankInfo['name']" class="h-4 w-4 shrink-0" />
                                        <span class="text-xs text-slate-400">{{ $entryRankInfo['name'] }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <span class="text-sm font-extrabold text-javora-600 shrink-0">
                            {{ $entry['user']->xp }} <span class="text-xs font-semibold text-slate-400">XP</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
