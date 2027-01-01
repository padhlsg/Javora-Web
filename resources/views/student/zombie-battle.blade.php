@extends('layouts.app')

@section('title', 'Zombie Battle OOP — Javora')

@section('content')
<div class="space-y-6" id="zombie-battle-app">
    {{-- Header / Top Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full bg-javora-accent-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-javora-accent-600 ring-1 ring-javora-accent-200">
                <span>⚔️</span>
                <span>Mini-Game Mode • Java OOP</span>
            </div>
            <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-javora-600">
                Zombie Battle: Lawan Bug Java!
            </h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-500">
                Jawab soal Java OOP dengan cepat untuk menebas gerombolan zombie sebelum 3 nyawamu habis.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                id="sfx-toggle-btn"
                class="inline-flex items-center gap-1.5 rounded-xl border border-sky-200 bg-white/90 px-3.5 py-2 text-xs font-bold text-javora-600 shadow-xs transition hover:bg-javora-50 cursor-pointer"
                title="Aktifkan atau matikan efek suara"
            >
                <span id="sfx-icon">🔊</span>
                <span id="sfx-label">Suara ON</span>
            </button>

            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 transition hover:bg-javora-50 hover:text-javora-600">
                ← Beranda
            </a>
        </div>
    </div>

    {{-- LOBBY / PILIH MISI --}}
    <section id="battle-lobby" class="rounded-3xl bg-white/95 backdrop-blur-sm p-6 sm:p-8 shadow-sm ring-1 ring-sky-100 space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-7 space-y-5">
                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-javora-600">
                        Siapkan Seranganmu, {{ $user->name }}!
                    </h2>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500">
                        Setiap jawaban benar memicu serangan pedang Java ke zombie. Jawab berturut-turut untuk memicu <strong>Combo Critical</strong>!
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="battle-topic" class="block text-xs font-bold text-javora-600 mb-1.5">
                            Pilih Topik Soal
                        </label>
                        <select
                            id="battle-topic"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-3.5 py-2.5 text-sm font-semibold text-javora-600 focus:border-javora-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-javora-600/15"
                        >
                            <option value="all">Semua Topik OOP Java (Acak)</option>
                            @foreach ($topics as $topic)
                                <option value="{{ $topic->slug }}">
                                    {{ $topic->topic ?: $topic->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="battle-waves" class="block text-xs font-bold text-javora-600 mb-1.5">
                            Jumlah Gelombang Zombie
                        </label>
                        <select
                            id="battle-waves"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/80 px-3.5 py-2.5 text-sm font-semibold text-javora-600 focus:border-javora-600 focus:bg-white focus:outline-none focus:ring-2 focus:ring-javora-600/15"
                        >
                            <option value="5">5 Gelombang (Cepat • Boss di Wave 5)</option>
                            <option value="8">8 Gelombang (Tantangan • Boss di Wave 8)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center">
                    <div class="rounded-2xl bg-javora-50 p-3 ring-1 ring-javora-100">
                        <p class="text-sm font-extrabold text-javora-600">+10 XP</p>
                        <p class="text-[11px] text-slate-500">Per zombie tumbang</p>
                    </div>
                    <div class="rounded-2xl bg-javora-accent-50 p-3 ring-1 ring-javora-accent-100">
                        <p class="text-sm font-extrabold text-javora-accent-600">+5 XP</p>
                        <p class="text-[11px] text-slate-500">Bonus Combo 3x</p>
                    </div>
                    <div class="rounded-2xl bg-emerald-50 p-3 ring-1 ring-emerald-200/70">
                        <p class="text-sm font-extrabold text-emerald-700">+25 XP</p>
                        <p class="text-[11px] text-slate-500">Bonus Menang</p>
                    </div>
                    <div class="rounded-2xl bg-rose-50 p-3 ring-1 ring-rose-200/70">
                        <p class="text-sm font-extrabold text-rose-600">3 Nyawa</p>
                        <p class="text-[11px] text-slate-500">30 detik / serangan</p>
                    </div>
                </div>

                <button
                    type="button"
                    id="start-battle-btn"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 rounded-2xl bg-gradient-to-r from-javora-600 to-javora-500 px-7 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-javora-600/25 transition hover:brightness-110 active:scale-[0.99] cursor-pointer"
                >
                    <span>⚔️</span>
                    <span id="start-battle-label">Mulai Pertarungan!</span>
                </button>
            </div>

            {{-- Preview Arena Mini --}}
            <div class="lg:col-span-5 rounded-3xl bg-gradient-to-br from-[#061021] via-[#102342] to-[#1a1635] p-6 text-white ring-1 ring-sky-300/20 relative overflow-hidden">
                <div class="pointer-events-none absolute -top-10 -right-10 h-36 w-36 rounded-full bg-emerald-400/15 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-10 -left-10 h-36 w-36 rounded-full bg-javora-accent-500/20 blur-2xl"></div>
                <div class="relative z-10 flex items-center justify-between gap-2 text-[11px] font-bold text-sky-200/90">
                    <span>⚔️ Ksatria Java</span>
                    <span class="text-javora-accent-400">VS</span>
                    <span>🧟 Gerombolan Zombie</span>
                </div>
                <div class="relative z-10 my-4 flex items-center justify-around">
                    {{-- Preview Hero --}}
                    <div class="hero-idle">
                        <svg class="h-28 w-28 drop-shadow-[0_8px_12px_rgba(0,0,0,0.45)]" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="56" cy="108" rx="26" ry="5" fill="#000" fill-opacity="0.4"/>
                            <path d="M35 56L18 92L42 88L46 58Z" fill="#D94E1F"/>
                            <path d="M38 56L24 90L42 86L46 58Z" fill="#F26532"/>
                            <path d="M44 82L40 104H48L51 82Z" fill="#0E1A30"/>
                            <path d="M60 82L64 104H72L67 82Z" fill="#131C2E"/>
                            <path d="M38 54C38 45 45 40 56 40C67 40 73 46 73 55L71 84H40L38 54Z" fill="#1E3A5F" stroke="#BAE0FD" stroke-width="2.2"/>
                            <path d="M48 52H63L60 72L55.5 76L51 72L48 52Z" fill="#0F172A" stroke="#FBBF24" stroke-width="1.5"/>
                            <circle cx="56" cy="29" r="14" fill="#FDE68A" stroke="#0E1A30" stroke-width="2.2"/>
                            <path d="M40 27C41 16 49 11 58 12C66 13 71 19 71 27C66 23 60 21 55 21C49 21 44 24 40 27Z" fill="#131C2E"/>
                            <path d="M43 22H69L66 27H45L43 22Z" fill="#38BDF8"/>
                            <path d="M71 53L99 24" stroke="#F26532" stroke-width="5.5" stroke-linecap="round"/>
                            <path d="M72 52L97 26" stroke="#FEF08A" stroke-width="2" stroke-linecap="round"/>
                            <path d="M67 49L76 58" stroke="#FBBF24" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </div>
                    {{-- Preview Zombie --}}
                    <div class="zombie-shamble">
                        <svg class="h-28 w-28 drop-shadow-[0_8px_12px_rgba(0,0,0,0.45)]" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="62" cy="108" rx="26" ry="5" fill="#000" fill-opacity="0.4"/>
                            {{-- Back Clawed Arm --}}
                            <path d="M46 58L22 50L15 55" stroke="#4D7C5A" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round"/>
                            {{-- Legs --}}
                            <path d="M52 84L45 104H53L59 84Z" fill="#1E293B"/>
                            <path d="M68 84L73 105H81L75 84Z" fill="#0F172A"/>
                            {{-- Tattered Coat --}}
                            <path d="M46 52C48 45 55 41 65 42C75 43 81 50 81 59L83 84L74 80L68 86L61 81L54 86L46 82V52Z" fill="#283548" stroke="#4ADE80" stroke-width="1.8" stroke-linejoin="round"/>
                            {{-- Rib / Code Wound --}}
                            <path d="M56 59H70M57 65H68" stroke="#86EFAC" stroke-width="2" stroke-linecap="round"/>
                            {{-- Slouched Head --}}
                            <path d="M46 28C45 18 52 12 63 13C73 14 79 21 78 32L76 42C75 47 70 50 62 50C53 50 47 45 46 37V28Z" fill="#6EE798" stroke="#14532D" stroke-width="2.2"/>
                            {{-- Exposed Brain Patch + Messy Hair --}}
                            <path d="M58 13C66 11 74 15 76 22C71 21 67 22 63 20C60 18 58 16 58 13Z" fill="#F472B6" stroke="#831843" stroke-width="1.5"/>
                            <path d="M44 25L49 17L54 21L59 14L63 20" stroke="#0F172A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            {{-- Fierce Brow & Glowing Eyes --}}
                            <path d="M50 26L58 29M72 26L64 29" stroke="#14532D" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="55" cy="31" r="3.6" fill="#052E16"/>
                            <circle cx="68" cy="31" r="3.6" fill="#052E16"/>
                            <circle cx="54.5" cy="31" r="1.7" fill="#EF4444"/>
                            <circle cx="67.5" cy="31" r="1.7" fill="#EF4444"/>
                            {{-- Jagged Teeth Mouth --}}
                            <path d="M53 39C57 37 66 37 70 40C68 45 56 46 53 39Z" fill="#14532D"/>
                            <path d="M56 39L57.5 42L59 39M62 39L63.5 42L65 39" stroke="#FEF9C3" stroke-width="1.4" stroke-linecap="round"/>
                            {{-- Front Clawed Arm --}}
                            <path d="M52 60L27 61L18 66" stroke="#6EE798" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M18 66L12 63M18 66L12 68M18 66L14 72" stroke="#D9F99D" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
                <p class="relative z-10 text-center text-xs text-slate-300">
                    Kalahkan <strong>StackOverflow Boss</strong> di gelombang terakhir!
                </p>
            </div>
        </div>
    </section>

    {{-- ARENA PERTARUNGAN AKTIF --}}
    <div id="battle-arena-wrapper" class="hidden space-y-5">
        {{-- Stage Visual Winter Graveyard --}}
        <section id="battle-stage" class="rounded-3xl bg-gradient-to-b from-[#050d1c] via-[#0e203d] to-[#172844] p-5 sm:p-6 text-white shadow-xl shadow-sky-950/25 ring-1 ring-sky-300/20 relative overflow-hidden">
            {{-- Bulan, Bintang & Bukit Salju Latar --}}
            <div class="pointer-events-none absolute top-4 right-10 h-14 w-14 rounded-full bg-sky-100/90 blur-[1px] shadow-[0_0_40px_rgba(186,230,253,0.5)]"></div>
            <svg class="pointer-events-none absolute inset-x-0 bottom-0 w-full h-24 text-sky-950/45" preserveAspectRatio="none" viewBox="0 0 800 120" fill="currentColor">
                <path d="M0 95 Q120 45 260 88 T540 72 T800 92 L800 120 L0 120 Z"/>
            </svg>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-sky-200/20 to-transparent border-t border-sky-200/15"></div>

            {{-- Damage Flash Overlay --}}
            <div id="stage-flash" class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-150 z-20"></div>

            {{-- Canvas Particle VFX (Sparks, Shockwaves, Slime) --}}
            <canvas id="battle-vfx-canvas" class="pointer-events-none absolute inset-0 h-full w-full z-20"></canvas>

            {{-- HUD Atas --}}
            <div class="relative z-10 grid grid-cols-1 sm:grid-cols-3 items-center gap-3">
                {{-- Status Pemain --}}
                <div class="rounded-2xl bg-white/10 px-4 py-2.5 backdrop-blur ring-1 ring-white/15">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-sky-100 truncate">{{ $user->name }}</span>
                        <span id="combo-pill" class="hidden rounded-full bg-javora-accent-500 px-2 py-0.5 text-[10px] font-extrabold text-white shadow">
                            🔥 Combo x2
                        </span>
                    </div>
                    <div class="mt-1.5 flex items-center justify-between gap-2">
                        <div id="player-hearts" class="flex items-center gap-1 text-base leading-none">
                            <span>❤️</span><span>❤️</span><span>❤️</span>
                        </div>
                        <span class="text-[11px] font-bold text-javora-accent-400">
                            +<span id="battle-xp-earned">0</span> XP
                        </span>
                    </div>
                </div>

                {{-- Gelombang & Timer --}}
                <div class="text-center">
                    <span id="wave-badge" class="inline-flex items-center gap-1.5 rounded-full bg-sky-400/20 px-3.5 py-1 text-xs font-extrabold text-sky-100 ring-1 ring-sky-300/30">
                        Wave 1 / 5
                    </span>
                    <div class="mt-2 mx-auto max-w-[190px]">
                        <div class="flex items-center justify-between text-[11px] font-mono font-bold text-sky-200 mb-1">
                            <span>⏱️ Waktu</span>
                            <span id="wave-timer-text">30s</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-white/15">
                            <div id="wave-timer-bar" class="h-full rounded-full bg-sky-400 transition-all duration-300" style="width: 100%"></div>
                        </div>
                    </div>
                </div>

                {{-- Status Zombie --}}
                <div class="rounded-2xl bg-white/10 px-4 py-2.5 backdrop-blur ring-1 ring-white/15">
                    <div class="flex items-center justify-between gap-2">
                        <span id="zombie-name" class="text-xs font-extrabold text-emerald-300 truncate">NullPointer Zombie</span>
                        <span id="zombie-boss-tag" class="hidden rounded-full bg-rose-500 px-2 py-0.5 text-[10px] font-extrabold text-white">BOSS</span>
                    </div>
                    <p id="zombie-title" class="text-[10px] text-slate-300 truncate mt-0.5">Mayat Hidup Referensi Kosong</p>
                    <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-black/40">
                        <div id="zombie-hp-bar" class="h-full rounded-full bg-emerald-400 transition-all duration-300" style="width: 100%"></div>
                    </div>
                </div>
            </div>

            {{-- Panggung Karakter & Pertarungan --}}
            <div class="relative z-10 mt-6 mb-1 flex items-end justify-between px-3 sm:px-14 min-h-[156px]">
                {{-- Hero Articulated Sprite --}}
                <div id="hero-actor" class="relative flex flex-col items-center transition-transform duration-200">
                    <div id="hero-float-text" class="pointer-events-none absolute -top-7 whitespace-nowrap text-xs sm:text-sm font-extrabold opacity-0 z-30"></div>
                    {{-- Red Claw Slash Overlay on Hero when hit --}}
                    <svg id="hero-claw-fx" class="pointer-events-none hidden absolute inset-0 m-auto h-24 w-24 z-30" viewBox="0 0 80 80" fill="none">
                        <path d="M16 14L62 60" stroke="#FB7185" stroke-width="5" stroke-linecap="round"/>
                        <path d="M28 10L68 50" stroke="#F43F5E" stroke-width="4" stroke-linecap="round"/>
                        <path d="M10 26L50 66" stroke="#FDA4AF" stroke-width="3.5" stroke-linecap="round"/>
                    </svg>
                    <div class="hero-idle">
                        <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_14px_rgba(0,0,0,0.5)] overflow-visible" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="56" cy="108" rx="26" ry="5" fill="#000" fill-opacity="0.45"/>
                            {{-- Flowing Cape --}}
                            <g class="cape-wave" style="transform-origin: 42px 56px;">
                                <path d="M36 56L14 93L41 88L46 58Z" fill="#D94E1F"/>
                                <path d="M38 56L22 90L42 86L46 58Z" fill="#F26532"/>
                            </g>
                            {{-- Legs --}}
                            <path d="M44 82L40 105H49L52 82Z" fill="#0E1A30"/>
                            <path d="M60 82L64 105H73L67 82Z" fill="#131C2E"/>
                            {{-- Torso Armor --}}
                            <path d="M38 54C38 45 45 40 56 40C67 40 73 46 73 55L71 84H40L38 54Z" fill="#1E3A5F" stroke="#BAE0FD" stroke-width="2.2"/>
                            <path d="M48 52H63L60 72L55.5 76L51 72L48 52Z" fill="#0F172A" stroke="#FBBF24" stroke-width="1.5"/>
                            {{-- Head & Glowing Visor --}}
                            <circle cx="56" cy="29" r="14" fill="#FDE68A" stroke="#0E1A30" stroke-width="2.2"/>
                            <path d="M40 27C41 16 49 11 58 12C66 13 71 19 71 27C66 23 60 21 55 21C49 21 44 24 40 27Z" fill="#131C2E"/>
                            <path d="M43 22H69L66 27H45L43 22Z" fill="#38BDF8"/>
                            {{-- Articulated Sword Arm --}}
                            <g id="hero-sword-arm" style="transform-origin: 68px 54px;">
                                <path d="M68 54L100 22" stroke="#F26532" stroke-width="6" stroke-linecap="round"/>
                                <path d="M70 52L98 24" stroke="#FEF08A" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M64 49L74 59" stroke="#FBBF24" stroke-width="4.5" stroke-linecap="round"/>
                                <circle cx="66" cy="54" r="4.5" fill="#1E3A5F" stroke="#BAE0FD" stroke-width="1.5"/>
                            </g>
                        </svg>
                    </div>
                </div>

                {{-- Arena Midpoint Slash Arc & Projectile --}}
                <div class="pointer-events-none flex-1 flex items-center justify-center relative h-28 overflow-visible">
                    <div id="hero-projectile" class="hidden absolute left-0 h-5 w-14 rounded-full bg-gradient-to-r from-amber-300 via-javora-accent-500 to-white shadow-[0_0_20px_#f26532]"></div>
                    <svg id="slash-arc-fx" class="hidden h-28 w-28 z-30 drop-shadow-[0_0_16px_rgba(242,101,50,0.9)]" viewBox="0 0 100 100" fill="none">
                        <path d="M20 15C65 22 86 52 72 88C78 58 60 32 18 24Z" fill="#FEF08A"/>
                        <path d="M26 12C72 22 90 56 72 90" stroke="#F26532" stroke-width="6" stroke-linecap="round"/>
                    </svg>
                </div>

                {{-- Zombie Articulated Sprite --}}
                <div id="zombie-actor" class="relative flex flex-col items-center transition-all duration-200">
                    <div id="zombie-float-text" class="pointer-events-none absolute -top-7 whitespace-nowrap text-xs sm:text-sm font-extrabold opacity-0 z-30"></div>
                    {{-- Boss Crown --}}
                    <svg id="zombie-crown" class="hidden -mb-2 h-8 w-8 text-amber-400 drop-shadow-[0_0_10px_rgba(251,191,36,0.65)] z-10" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 18h18v2H3v-2Zm0-2L5 7l4.5 4L12 5l2.5 6L19 7l2 9H3Z"/>
                    </svg>
                    {{-- Zombie Sprite Slot (Dynamic per Wave) --}}
                    <div id="zombie-sprite-slot" class="zombie-shamble"></div>
                </div>
            </div>
        </section>

        {{-- Kartu Soal & Serangan --}}
        <section id="question-card" class="rounded-3xl bg-white/95 backdrop-blur-sm p-5 sm:p-7 shadow-sm ring-1 ring-sky-100">
            <h2 id="question-text" class="text-base sm:text-lg font-extrabold text-javora-600 leading-relaxed"></h2>

            <div id="question-code-wrap" class="hidden mt-4 rounded-2xl bg-javora-900 ring-1 ring-javora-700 overflow-hidden shadow-inner">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2">
                    <div class="flex items-center gap-1.5">
                        <span class="h-2.5 w-2.5 rounded-full bg-javora-accent-500"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-400/80"></span>
                    </div>
                    <span class="font-mono text-[11px] text-slate-400">Battle.java</span>
                </div>
                <pre class="p-4 sm:p-5 font-mono text-xs sm:text-sm leading-relaxed text-slate-100 overflow-x-auto"><code id="question-code"></code></pre>
            </div>

            <div id="battle-options" class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3"></div>

            {{-- Umpan Balik Serangan --}}
            <div id="battle-feedback" class="hidden mt-5 rounded-2xl border p-4">
                <p id="battle-feedback-title" class="text-sm font-extrabold"></p>
                <p id="battle-feedback-exp" class="mt-1 text-xs sm:text-sm leading-relaxed"></p>
                <button
                    type="button"
                    id="next-wave-btn"
                    class="mt-4 w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-javora-accent-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-javora-accent-600 cursor-pointer"
                >
                    <span id="next-wave-label">Hadapi Zombie Berikutnya</span>
                    <span>→</span>
                </button>
            </div>
        </section>
    </div>

    {{-- LAYAR HASIL AKHIR (MENANG / KALAH) --}}
    <section id="battle-summary" class="hidden rounded-3xl bg-white/95 backdrop-blur-sm p-6 sm:p-8 shadow-sm ring-1 ring-sky-100 text-center space-y-6">
        <div>
            <span id="summary-badge" class="inline-flex items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider"></span>
            <h2 id="summary-title" class="mt-3 text-2xl sm:text-3xl font-extrabold text-javora-600"></h2>
            <p id="summary-subtitle" class="mt-1 text-sm text-slate-500"></p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 max-w-2xl mx-auto">
            <div class="rounded-2xl bg-javora-50 p-4 ring-1 ring-javora-100">
                <p class="text-xs font-semibold text-slate-500">Zombie Tumbang</p>
                <p id="sum-kills" class="mt-1 text-2xl font-extrabold text-javora-600">0</p>
            </div>
            <div class="rounded-2xl bg-amber-50 p-4 ring-1 ring-amber-200/70">
                <p class="text-xs font-semibold text-slate-500">Max Combo</p>
                <p id="sum-combo" class="mt-1 text-2xl font-extrabold text-amber-600">0x</p>
            </div>
            <div class="rounded-2xl bg-javora-accent-50 p-4 ring-1 ring-javora-accent-100">
                <p class="text-xs font-semibold text-slate-500">Total XP Didapat</p>
                <p id="sum-xp" class="mt-1 text-2xl font-extrabold text-javora-accent-600">+0</p>
            </div>
            <div class="rounded-2xl bg-sky-50 p-4 ring-1 ring-sky-200/70">
                <p class="text-xs font-semibold text-slate-500">Total XP Kamu</p>
                <p id="sum-total-xp" class="mt-1 text-2xl font-extrabold text-javora-600">{{ $user->xp }}</p>
            </div>
        </div>

        <div id="sum-badges-wrap" class="hidden max-w-xl mx-auto rounded-2xl border border-javora-accent-100 bg-javora-accent-50/70 p-4 text-left">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-javora-accent-600">
                🏆 Lencana Baru Terbuka!
            </p>
            <div id="sum-badges-list" class="mt-2 flex flex-wrap gap-2"></div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <button
                type="button"
                id="play-again-btn"
                class="inline-flex items-center gap-2 rounded-xl bg-javora-600 px-6 py-3 text-sm font-bold text-white shadow-md shadow-javora-600/20 transition hover:bg-javora-500 cursor-pointer"
            >
                ⚔️ Main Lagi
            </button>
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-javora-600 transition hover:bg-javora-50">
                Kembali ke Beranda
            </a>
        </div>
    </section>
</div>

<style>
    @keyframes hero-idle {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    @keyframes cape-wave {
        0%, 100% { transform: rotate(0deg) skewY(0deg); }
        50% { transform: rotate(6deg) skewY(-4deg); }
    }
    @keyframes zombie-shamble {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        25% { transform: translateY(-3px) rotate(-2.5deg); }
        75% { transform: translateY(-2px) rotate(2deg); }
    }
    @keyframes zombie-arm-reach {
        0%, 100% { transform: rotate(0deg); }
        50% { transform: rotate(-9deg); }
    }
    @keyframes zombie-head-twitch {
        0%, 88%, 100% { transform: rotate(0deg); }
        92% { transform: rotate(5deg); }
        96% { transform: rotate(-4deg); }
    }
    @keyframes hero-dash-strike {
        0% { transform: translateX(0) scale(1); }
        28% { transform: translateX(135px) scale(1.1); }
        55% { transform: translateX(148px) scale(1.12); }
        100% { transform: translateX(0) scale(1); }
    }
    @keyframes sword-swing {
        0% { transform: rotate(0deg); }
        25% { transform: rotate(-52deg); }
        52% { transform: rotate(78deg); }
        100% { transform: rotate(0deg); }
    }
    @keyframes zombie-dash-bite {
        0% { transform: translateX(0) scale(1); }
        32% { transform: translateX(-140px) scale(1.12) rotate(-6deg); }
        60% { transform: translateX(-132px) scale(1.08) rotate(3deg); }
        100% { transform: translateX(0) scale(1) rotate(0deg); }
    }
    @keyframes projectile-shoot {
        0% { opacity: 0; transform: translateX(-30px) scale(0.6); }
        20% { opacity: 1; transform: translateX(20px) scale(1); }
        100% { opacity: 0; transform: translateX(160px) scale(1.15); }
    }
    @keyframes slash-pop {
        0% { opacity: 0; transform: scale(0.4) rotate(-25deg); }
        35% { opacity: 1; transform: scale(1.25) rotate(8deg); }
        100% { opacity: 0; transform: scale(1.5) rotate(22deg); }
    }
    @keyframes zombie-knockback-ko {
        0% { transform: translateX(0) rotate(0deg); filter: brightness(1); opacity: 1; }
        20% { transform: translateX(26px) rotate(14deg); filter: brightness(2.2); opacity: 1; }
        45% { transform: translateX(18px) rotate(8deg); filter: brightness(1.4); opacity: 0.9; }
        100% { transform: translateX(34px) translateY(22px) rotate(28deg) scale(0.86); filter: grayscale(0.7); opacity: 0.25; }
    }
    @keyframes hit-shake {
        0%, 100% { transform: translateX(0); filter: brightness(1); }
        20% { transform: translateX(-12px); filter: brightness(1.8) saturate(1.6); }
        40% { transform: translateX(12px); }
        60% { transform: translateX(-9px); }
        80% { transform: translateX(7px); }
    }
    @keyframes stage-quake {
        0%, 100% { transform: translate(0, 0); }
        20% { transform: translate(-5px, 3px); }
        40% { transform: translate(5px, -3px); }
        60% { transform: translate(-4px, -2px); }
        80% { transform: translate(4px, 2px); }
    }
    @keyframes float-up {
        0% { opacity: 0; transform: translateY(10px) scale(0.85); }
        20% { opacity: 1; transform: translateY(0) scale(1.1); }
        100% { opacity: 0; transform: translateY(-32px) scale(1); }
    }
    .hero-idle { animation: hero-idle 2.2s ease-in-out infinite; }
    .cape-wave { animation: cape-wave 1.8s ease-in-out infinite; }
    .zombie-shamble { animation: zombie-shamble 2.4s ease-in-out infinite; }
    .zombie-arm-front { animation: zombie-arm-reach 1.9s ease-in-out infinite; }
    .zombie-arm-back { animation: zombie-arm-reach 2.3s ease-in-out infinite reverse; }
    .zombie-head-bob { animation: zombie-head-twitch 3.5s ease-in-out infinite; }
    .anim-hero-dash { animation: hero-dash-strike 0.62s cubic-bezier(0.22, 1, 0.36, 1); }
    .anim-sword-swing { animation: sword-swing 0.58s cubic-bezier(0.22, 1, 0.36, 1); }
    .anim-zombie-dash { animation: zombie-dash-bite 0.62s cubic-bezier(0.22, 1, 0.36, 1); }
    .anim-projectile { animation: projectile-shoot 0.38s ease-out forwards; }
    .anim-slash-pop { animation: slash-pop 0.45s ease-out forwards; }
    .anim-zombie-ko { animation: zombie-knockback-ko 0.72s ease-out forwards; }
    .anim-hit-shake { animation: hit-shake 0.45s ease-in-out; }
    .anim-stage-quake { animation: stage-quake 0.36s ease-in-out; }
    .anim-float-up { animation: float-up 1.1s ease-out forwards; }
</style>
@endsection

@push('scripts')
<script>
    (function () {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const startUrl = "{{ route('zombie-battle.start') }}";
        const answerUrl = "{{ route('zombie-battle.answer') }}";

        const lobbyEl = document.getElementById('battle-lobby');
        const arenaEl = document.getElementById('battle-arena-wrapper');
        const summaryEl = document.getElementById('battle-summary');
        const battleStage = document.getElementById('battle-stage');
        const stageFlash = document.getElementById('stage-flash');
        const vfxCanvas = document.getElementById('battle-vfx-canvas');
        const vfxCtx = vfxCanvas ? vfxCanvas.getContext('2d') : null;

        const startBtn = document.getElementById('start-battle-btn');
        const startLabel = document.getElementById('start-battle-label');
        const topicSelect = document.getElementById('battle-topic');
        const wavesSelect = document.getElementById('battle-waves');
        const playAgainBtn = document.getElementById('play-again-btn');

        const sfxBtn = document.getElementById('sfx-toggle-btn');
        const sfxIcon = document.getElementById('sfx-icon');
        const sfxLabel = document.getElementById('sfx-label');

        const heartsEl = document.getElementById('player-hearts');
        const comboPill = document.getElementById('combo-pill');
        const battleXpEl = document.getElementById('battle-xp-earned');
        const waveBadge = document.getElementById('wave-badge');
        const timerText = document.getElementById('wave-timer-text');
        const timerBar = document.getElementById('wave-timer-bar');

        const zombieNameEl = document.getElementById('zombie-name');
        const zombieTitleEl = document.getElementById('zombie-title');
        const zombieBossTag = document.getElementById('zombie-boss-tag');
        const zombieHpBar = document.getElementById('zombie-hp-bar');
        const zombieCrown = document.getElementById('zombie-crown');
        const zombieSpriteSlot = document.getElementById('zombie-sprite-slot');

        const ZOMBIE_SPRITES = {
            nullpointer: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_14px_rgba(0,0,0,0.5)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="26" ry="5" fill="#000" fill-opacity="0.45"/>
                    <g class="zombie-arm-back" style="transform-origin: 48px 56px;">
                        <path d="M48 56L22 48L14 54" stroke="#4D7C5A" stroke-width="6.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14 54L9 51M14 54L9 56" stroke="#D9F99D" stroke-width="1.8" stroke-linecap="round"/>
                    </g>
                    <path d="M52 84L45 105H53L59 84Z" fill="#1E293B"/>
                    <path d="M68 84L74 106H82L75 84Z" fill="#0F172A"/>
                    <path d="M46 52C48 45 55 41 65 42C75 43 81 50 81 59L83 84L74 80L68 86L61 81L54 86L46 82V52Z" fill="#283548" stroke="#4ADE80" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M56 59H70M57 65H68M58 71H66" stroke="#86EFAC" stroke-width="2" stroke-linecap="round"/>
                    <g class="zombie-head-bob" style="transform-origin: 62px 46px;">
                        <path d="M46 28C45 18 52 12 63 13C73 14 79 21 78 32L76 42C75 47 70 50 62 50C53 50 47 45 46 37V28Z" fill="#6EE798" stroke="#14532D" stroke-width="2.2"/>
                        <path d="M58 13C66 11 74 15 76 22C71 21 67 22 63 20C60 18 58 16 58 13Z" fill="#F472B6" stroke="#831843" stroke-width="1.5"/>
                        <path d="M44 25L49 17L54 21L59 14L63 20" stroke="#0F172A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M50 26L58 29M72 26L64 29" stroke="#14532D" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="55" cy="31" r="3.8" fill="#052E16"/>
                        <circle cx="68" cy="31" r="3.8" fill="#052E16"/>
                        <circle cx="54.5" cy="31" r="1.8" fill="#EF4444"/>
                        <circle cx="67.5" cy="31" r="1.8" fill="#EF4444"/>
                        <path d="M53 39C57 37 66 37 70 40C68 46 56 46 53 39Z" fill="#14532D"/>
                        <path d="M56 39L57.5 42.5L59 39M62 39L63.5 42.5L65 39" stroke="#FEF9C3" stroke-width="1.5" stroke-linecap="round"/>
                        <path d="M66 44C66 47 67 49 66 51" stroke="#A3E635" stroke-width="2" stroke-linecap="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 60px;">
                        <path d="M54 60L26 61L17 67" stroke="#6EE798" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M17 67L10 64M17 67L10 69M17 67L12 73" stroke="#D9F99D" stroke-width="2.2" stroke-linecap="round"/>
                    </g>
                </svg>`,
            infiniteloop: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_16px_rgba(45,212,191,0.35)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="22" ry="4.5" fill="#2DD4BF" fill-opacity="0.25"/>
                    {{-- Swirling Infinity Halo behind head --}}
                    <path d="M40 24C34 17 44 8 54 15C62 21 66 21 74 15C84 8 92 18 85 25" stroke="#2DD4BF" stroke-width="2.6" stroke-linecap="round" opacity="0.75"/>
                    <g class="zombie-arm-back" style="transform-origin: 48px 54px;">
                        <path d="M48 54L22 44L14 50" stroke="#0F766E" stroke-width="6" stroke-linecap="round"/>
                        <path d="M14 50L8 48M14 50L9 55" stroke="#99F6E4" stroke-width="2" stroke-linecap="round"/>
                    </g>
                    {{-- Floating Ghostly Tattered Cloak (no legs!) --}}
                    <path d="M45 50C47 42 56 39 66 41C76 42 82 50 82 60L87 96L76 88L69 99L61 89L53 99L43 89L45 50Z" fill="#134E4A" stroke="#2DD4BF" stroke-width="2.2" stroke-linejoin="round"/>
                    <text x="64" y="72" text-anchor="middle" fill="#5EEAD4" font-size="16" font-weight="bold">∞</text>
                    <g class="zombie-head-bob" style="transform-origin: 63px 44px;">
                        <path d="M47 26C47 16 54 10 64 11C74 12 80 19 79 30L77 41C75 46 70 49 62 49C53 49 48 44 47 36V26Z" fill="#99F6E4" stroke="#115E59" stroke-width="2.2"/>
                        <path d="M51 12L56 6L62 12L69 5L74 14" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        {{-- Hypnotic Spiral Eyes --}}
                        <circle cx="56" cy="29" r="5" fill="#042F2E" stroke="#2DD4BF" stroke-width="1.4"/>
                        <circle cx="69" cy="29" r="5" fill="#042F2E" stroke="#2DD4BF" stroke-width="1.4"/>
                        <circle cx="56" cy="29" r="2" fill="#5EEAD4"/>
                        <circle cx="69" cy="29" r="2" fill="#5EEAD4"/>
                        <path d="M54 39Q63 45 71 39" stroke="#042F2E" stroke-width="2.8" stroke-linecap="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 58px;">
                        <path d="M54 58L26 57L16 63" stroke="#5EEAD4" stroke-width="6.5" stroke-linecap="round"/>
                        <path d="M16 63L10 60M16 63L10 65M16 63L12 70" stroke="#CCFBF1" stroke-width="2" stroke-linecap="round"/>
                    </g>
                </svg>`,
            spaghetti: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_14px_rgba(0,0,0,0.5)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="26" ry="5" fill="#000" fill-opacity="0.45"/>
                    <g class="zombie-arm-back" style="transform-origin: 48px 56px;">
                        <path d="M48 56L22 46L14 52" stroke="#65A30D" stroke-width="6" stroke-linecap="round"/>
                    </g>
                    <path d="M52 84L44 105H53L59 84Z" fill="#3F2E21"/>
                    <path d="M68 84L74 106H82L75 84Z" fill="#292524"/>
                    {{-- Body wrapped in tangled spaghetti wires --}}
                    <path d="M46 51C48 44 55 41 65 42C75 43 81 50 81 59L82 85H46V51Z" fill="#365314" stroke="#A3E635" stroke-width="2"/>
                    <path d="M44 56C56 50 68 64 82 54M45 66C60 74 70 58 83 68M46 76C58 70 72 80 82 74" stroke="#F59E0B" stroke-width="2.8" stroke-linecap="round"/>
                    <path d="M47 61C58 68 69 52 80 61" stroke="#EF4444" stroke-width="2.2" stroke-linecap="round"/>
                    <g class="zombie-head-bob" style="transform-origin: 62px 45px;">
                        <path d="M46 28C45 17 53 12 63 13C73 14 79 21 78 32L76 42C74 47 69 50 61 50C53 50 47 44 46 37V28Z" fill="#BEF264" stroke="#365314" stroke-width="2.2"/>
                        {{-- Noodle/Wire Hair Mess --}}
                        <path d="M46 20C40 12 52 6 58 14C62 6 73 7 74 16C80 12 84 20 77 24" stroke="#F59E0B" stroke-width="3.2" stroke-linecap="round"/>
                        <path d="M51 15C55 9 67 8 70 15" stroke="#EF4444" stroke-width="2" stroke-linecap="round"/>
                        {{-- Mismatched Crazy Eyes --}}
                        <circle cx="55" cy="30" r="4.5" fill="#1A2E05"/>
                        <circle cx="69" cy="29" r="3.2" fill="#1A2E05"/>
                        <circle cx="55" cy="30" r="2" fill="#FACC15"/>
                        <circle cx="69" cy="29" r="1.5" fill="#EF4444"/>
                        <path d="M53 40L58 38L62 41L66 38L71 40" stroke="#1A2E05" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 60px;">
                        <path d="M54 60L25 60L16 66" stroke="#BEF264" stroke-width="6.5" stroke-linecap="round"/>
                        <path d="M35 55C32 63 39 64 36 70" stroke="#F59E0B" stroke-width="2.4" stroke-linecap="round"/>
                        <path d="M16 66L10 64M16 66L10 70" stroke="#FEF08A" stroke-width="2" stroke-linecap="round"/>
                    </g>
                </svg>`,
            memoryleak: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_14px_rgba(56,189,248,0.3)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="30" ry="5.5" fill="#000" fill-opacity="0.5"/>
                    {{-- Bulky Shoulder RAM Spikes --}}
                    <rect x="38" y="34" width="7" height="14" rx="1.5" transform="rotate(-18 38 34)" fill="#38BDF8" stroke="#0C4A6E" stroke-width="1.5"/>
                    <rect x="76" y="32" width="7" height="14" rx="1.5" transform="rotate(18 76 32)" fill="#38BDF8" stroke="#0C4A6E" stroke-width="1.5"/>
                    <g class="zombie-arm-back" style="transform-origin: 44px 56px;">
                        <path d="M44 56L17 50L10 58" stroke="#3B82F6" stroke-width="9" stroke-linecap="round"/>
                    </g>
                    <path d="M48 84L42 106H52L57 84Z" fill="#0F172A"/>
                    <path d="M70 84L76 106H86L79 84Z" fill="#1E293B"/>
                    {{-- Wide Brute Armor --}}
                    <path d="M39 49C41 40 52 37 64 38C76 39 85 45 86 55L84 86H42L39 49Z" fill="#1E3A8A" stroke="#38BDF8" stroke-width="2.4"/>
                    {{-- Glowing Leaking Core --}}
                    <rect x="52" y="54" width="22" height="16" rx="4" fill="#0C4A6E" stroke="#7DD3FC" stroke-width="1.8"/>
                    <path d="M56 62H70M60 58V66M66 58V66" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
                    <path d="M62 70V82" stroke="#38BDF8" stroke-width="3" stroke-linecap="round" stroke-dasharray="3 3"/>
                    <g class="zombie-head-bob" style="transform-origin: 63px 42px;">
                        <path d="M47 26C47 16 54 11 64 12C74 13 80 20 79 30L77 39C75 44 70 46 62 46C53 46 48 42 47 34V26Z" fill="#93C5FD" stroke="#1E3A8A" stroke-width="2.4"/>
                        <path d="M49 23L58 27M76 23L67 27" stroke="#1E3A8A" stroke-width="3" stroke-linecap="round"/>
                        <circle cx="56" cy="29" r="3.4" fill="#0F172A"/>
                        <circle cx="69" cy="29" r="3.4" fill="#0F172A"/>
                        <circle cx="55.5" cy="29" r="1.6" fill="#38BDF8"/>
                        <circle cx="68.5" cy="29" r="1.6" fill="#38BDF8"/>
                        <path d="M53 38H72L70 42H55L53 38Z" fill="#1E3A8A"/>
                        <path d="M56 38V42M61 38V42M66 38V42" stroke="#E0F2FE" stroke-width="1.5"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 48px 60px;">
                        <path d="M48 60L21 63L12 71" stroke="#60A5FA" stroke-width="9.5" stroke-linecap="round"/>
                        <path d="M12 71L6 68M12 71L7 75" stroke="#BAE6FD" stroke-width="2.5" stroke-linecap="round"/>
                    </g>
                </svg>`,
            deadlock: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_16px_rgba(192,132,252,0.35)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="24" ry="5" fill="#C084FC" fill-opacity="0.25"/>
                    <g class="zombie-arm-back" style="transform-origin: 48px 56px;">
                        <path d="M48 56L20 48L12 55" stroke="#6B21A8" stroke-width="6" stroke-linecap="round"/>
                    </g>
                    {{-- Spectral Hooded Cloak --}}
                    <path d="M44 48C46 40 55 38 65 39C76 40 83 49 83 60L86 98L74 90L65 100L56 90L44 97V48Z" fill="#2E1065" stroke="#C084FC" stroke-width="2.2" stroke-linejoin="round"/>
                    {{-- Iron Chains & Padlock --}}
                    <path d="M45 56L82 72M45 72L82 56" stroke="#94A3B8" stroke-width="3" stroke-dasharray="4 3" stroke-linecap="round"/>
                    <rect x="57" y="59" width="14" height="12" rx="2.5" fill="#FBBF24" stroke="#78350F" stroke-width="1.6"/>
                    <path d="M60 59V56A4 4 0 0 1 68 56V59" stroke="#CBD5E1" stroke-width="2.2"/>
                    <g class="zombie-head-bob" style="transform-origin: 63px 44px;">
                        {{-- Dark Hood --}}
                        <path d="M44 33C44 16 53 9 64 10C75 11 82 19 81 35L78 46H47L44 33Z" fill="#3B0764" stroke="#C084FC" stroke-width="2.2"/>
                        <ellipse cx="62" cy="31" rx="11" ry="12" fill="#090D16"/>
                        <circle cx="57" cy="30" r="2.6" fill="#E879F9"/>
                        <circle cx="67" cy="30" r="2.6" fill="#E879F9"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 60px;">
                        <path d="M54 60L25 61L15 68" stroke="#A855F7" stroke-width="6.5" stroke-linecap="round"/>
                        <path d="M15 68L9 65M15 68L9 71" stroke="#F3E8FF" stroke-width="2.2" stroke-linecap="round"/>
                    </g>
                </svg>`,
            classcast: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_14px_rgba(251,191,36,0.3)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="26" ry="5" fill="#000" fill-opacity="0.45"/>
                    <g class="zombie-arm-back" style="transform-origin: 48px 56px;">
                        <path d="M48 56L22 46L14 53" stroke="#D97706" stroke-width="6.5" stroke-linecap="round"/>
                    </g>
                    <path d="M52 84L45 105H53L59 84Z" fill="#1E293B"/>
                    <path d="M68 84L74 106H82L75 84Z" fill="#0F172A"/>
                    <path d="M46 52C48 45 55 41 65 42C75 43 81 50 81 59L83 84H46V52Z" fill="#292524" stroke="#FBBF24" stroke-width="2.2"/>
                    <text x="64" y="68" text-anchor="middle" fill="#FBBF24" font-size="11" font-family="monospace" font-weight="bold">(Cast)</text>
                    <g class="zombie-head-bob" style="transform-origin: 62px 45px;">
                        {{-- Split-Color Mutant Head --}}
                        <path d="M46 28C45 18 52 12 63 13V50C53 50 47 45 46 37V28Z" fill="#FDE047" stroke="#78350F" stroke-width="2"/>
                        <path d="M63 13C73 14 79 21 78 32L76 42C75 47 70 50 63 50V13Z" fill="#4ADE80" stroke="#14532D" stroke-width="2"/>
                        {{-- Asymmetric Mutant Horn & Bolt --}}
                        <path d="M72 15L82 7L77 20Z" fill="#F59E0B" stroke="#78350F" stroke-width="1.5"/>
                        <path d="M43 27H47M43 32H47" stroke="#94A3B8" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="55" cy="30" r="3.4" fill="#1C1917"/>
                        <circle cx="69" cy="28" r="4.2" fill="#052E16"/>
                        <circle cx="55" cy="30" r="1.6" fill="#F59E0B"/>
                        <circle cx="69" cy="28" r="2" fill="#EF4444"/>
                        <path d="M53 40C58 43 66 37 71 41" stroke="#1C1917" stroke-width="2.5" stroke-linecap="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 60px;">
                        <path d="M54 60L25 60L16 66" stroke="#FBBF24" stroke-width="7" stroke-linecap="round"/>
                        <path d="M16 66L10 63M16 66L10 69" stroke="#FEF08A" stroke-width="2.2" stroke-linecap="round"/>
                    </g>
                </svg>`,
            racecondition: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_14px_rgba(251,113,133,0.35)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="25" ry="5" fill="#000" fill-opacity="0.45"/>
                    {{-- Speed Blur Streaks --}}
                    <path d="M84 30H104M88 46H110M86 64H106" stroke="#FB7185" stroke-width="2.4" stroke-linecap="round" opacity="0.7"/>
                    <g class="zombie-arm-back" style="transform-origin: 48px 54px;">
                        <path d="M48 54L18 45L8 51" stroke="#BE123C" stroke-width="6" stroke-linecap="round"/>
                        <path d="M8 51L2 49M8 51L4 56" stroke="#FDA4AF" stroke-width="2.2" stroke-linecap="round"/>
                    </g>
                    <path d="M52 84L44 105H52L59 84Z" fill="#1F2937"/>
                    <path d="M68 84L76 105H84L75 84Z" fill="#111827"/>
                    <path d="M46 51C48 44 55 41 65 42C75 43 81 50 81 59L82 85L72 80L64 86L55 80L46 84V51Z" fill="#4C0519" stroke="#FB7185" stroke-width="2.2"/>
                    <path d="M64 49L58 62H67L61 76" stroke="#FDA4AF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                    <g class="zombie-head-bob" style="transform-origin: 62px 45px;">
                        <path d="M46 28C45 18 52 12 63 13C73 14 79 21 78 32L76 42C74 47 69 50 61 50C53 50 47 44 46 37V28Z" fill="#FDA4AF" stroke="#881337" stroke-width="2.2"/>
                        <path d="M66 13L82 8L76 22Z" fill="#F43F5E"/>
                        <path d="M50 27L60 30L51 32Z" fill="#FFE4E6"/>
                        <path d="M72 27L63 30L72 32Z" fill="#FFE4E6"/>
                        <path d="M54 40L69 38" stroke="#881337" stroke-width="2.8" stroke-linecap="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 60px;">
                        <path d="M54 60L24 58L12 65" stroke="#FB7185" stroke-width="6.5" stroke-linecap="round"/>
                        <path d="M12 65L4 62M12 65L4 67M12 65L6 72" stroke="#FFE4E6" stroke-width="2.4" stroke-linecap="round"/>
                    </g>
                </svg>`,
            stackoverflow: () => `
                <svg class="h-36 w-36 sm:h-40 sm:w-40 drop-shadow-[0_14px_20px_rgba(242,101,50,0.45)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="109" rx="32" ry="6" fill="#F26532" fill-opacity="0.3"/>
                    {{-- Fiery Boss Cape --}}
                    <path d="M40 48L84 48L94 94L76 86L64 98L50 86L34 94Z" fill="#7C2D12" stroke="#F26532" stroke-width="2"/>
                    <g class="zombie-arm-back" style="transform-origin: 45px 56px;">
                        <path d="M45 56L16 44L8 52" stroke="#EA580C" stroke-width="8.5" stroke-linecap="round"/>
                        <path d="M8 52L2 49M8 52L3 57" stroke="#FEF08A" stroke-width="2.4" stroke-linecap="round"/>
                    </g>
                    <path d="M49 84L42 107H52L58 84Z" fill="#131C2E"/>
                    <path d="M69 84L75 107H85L78 84Z" fill="#091326"/>
                    {{-- Obsidian Boss Armor with Stack Bars --}}
                    <path d="M41 49C43 41 53 38 64 39C76 40 84 47 84 57L82 86H44L41 49Z" fill="#131C2E" stroke="#F26532" stroke-width="2.5"/>
                    <rect x="52" y="54" width="22" height="4.5" rx="2" fill="#F26532"/>
                    <rect x="50" y="61" width="26" height="4.5" rx="2" fill="#FBBF24"/>
                    <rect x="52" y="68" width="22" height="4.5" rx="2" fill="#FEF08A"/>
                    <g class="zombie-head-bob" style="transform-origin: 63px 43px;">
                        {{-- Demon Boss Horns --}}
                        <path d="M47 22L36 8L52 16Z" fill="#FBBF24" stroke="#78350F" stroke-width="1.5"/>
                        <path d="M77 22L88 8L72 16Z" fill="#FBBF24" stroke="#78350F" stroke-width="1.5"/>
                        <path d="M46 26C46 16 53 11 63 12C73 13 80 20 79 31L77 41C75 46 70 49 62 49C53 49 47 44 46 36V26Z" fill="#FDBA74" stroke="#9A3412" stroke-width="2.4"/>
                        <path d="M49 24L59 28M76 24L66 28" stroke="#7C2D12" stroke-width="3" stroke-linecap="round"/>
                        <circle cx="55" cy="30" r="4" fill="#131C2E"/>
                        <circle cx="70" cy="30" r="4" fill="#131C2E"/>
                        <circle cx="55" cy="30" r="2" fill="#F26532"/>
                        <circle cx="70" cy="30" r="2" fill="#F26532"/>
                        <path d="M52 38C57 35 68 35 73 39C71 45 55 46 52 38Z" fill="#431407"/>
                        <path d="M55 38L57 42L59 38M62 38L64 42L66 38M68 38L70 41" stroke="#FEF9C3" stroke-width="1.6" stroke-linecap="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 50px 60px;">
                        <path d="M50 60L21 60L12 67" stroke="#FB923C" stroke-width="8.5" stroke-linecap="round"/>
                        <path d="M12 67L4 64M12 67L4 70M12 67L7 75" stroke="#FEF08A" stroke-width="2.4" stroke-linecap="round"/>
                    </g>
                </svg>`,
            syntaxmummy: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_14px_rgba(250,204,21,0.3)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="26" ry="5" fill="#000" fill-opacity="0.45"/>
                    <g class="zombie-arm-back" style="transform-origin: 48px 56px;">
                        <path d="M48 56L20 48L12 55" stroke="#CA8A04" stroke-width="6.5" stroke-linecap="round"/>
                        <path d="M24 49L20 58" stroke="#FEF9C3" stroke-width="2.2" stroke-linecap="round"/>
                    </g>
                    <path d="M52 84L45 105H53L59 84Z" fill="#713F12"/>
                    <path d="M68 84L74 106H82L75 84Z" fill="#422006"/>
                    {{-- Bandaged Torso --}}
                    <path d="M46 51C48 44 55 41 65 42C75 43 81 50 81 59L82 85H46V51Z" fill="#E7E5E4" stroke="#A16207" stroke-width="2"/>
                    <path d="M46 55L81 60M46 64L82 58M46 72L82 77M46 80L81 73" stroke="#78716C" stroke-width="2"/>
                    <text x="64" y="71" text-anchor="middle" fill="#EF4444" font-size="14" font-family="monospace" font-weight="bold">;</text>
                    <g class="zombie-head-bob" style="transform-origin: 62px 45px;">
                        <path d="M46 28C45 18 52 12 63 13C73 14 79 21 78 32L76 42C75 47 70 50 62 50C53 50 47 45 46 37V28Z" fill="#F5F5F4" stroke="#A16207" stroke-width="2.2"/>
                        <path d="M46 21L78 26M46 36L77 40M48 16L76 19" stroke="#78716C" stroke-width="1.8"/>
                        {{-- Dark Eye Slit --}}
                        <rect x="49" y="26" width="26" height="8" rx="3" fill="#1C1917"/>
                        <circle cx="56" cy="30" r="2.2" fill="#FACC15"/>
                        <circle cx="68" cy="30" r="2.2" fill="#FACC15"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 60px;">
                        <path d="M54 60L24 61L15 67" stroke="#E7E5E4" stroke-width="7" stroke-linecap="round"/>
                        <path d="M40 57L38 64M31 58L29 65" stroke="#78716C" stroke-width="2"/>
                        <path d="M15 67L11 77" stroke="#FEF9C3" stroke-width="2.4" stroke-linecap="round"/>
                    </g>
                </svg>`,
            frostyeti: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_18px_rgba(125,211,252,0.4)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="30" ry="5.5" fill="#7DD3FC" fill-opacity="0.25"/>
                    {{-- Ice Crystal Spikes on Shoulders --}}
                    <path d="M42 46L33 29L48 39Z" fill="#38BDF8" stroke="#E0F2FE" stroke-width="1.5"/>
                    <path d="M80 46L91 28L75 39Z" fill="#38BDF8" stroke="#E0F2FE" stroke-width="1.5"/>
                    <g class="zombie-arm-back" style="transform-origin: 44px 56px;">
                        <path d="M44 56L16 49L9 57" stroke="#BAE6FD" stroke-width="9" stroke-linecap="round"/>
                    </g>
                    <path d="M48 84L42 106H52L57 84Z" fill="#0C4A6E"/>
                    <path d="M70 84L76 106H86L79 84Z" fill="#075985"/>
                    {{-- Furry Ice Body --}}
                    <path d="M39 50C41 41 52 38 64 39C76 40 85 46 86 56L84 86L76 81L69 87L61 81L52 87L42 82L39 50Z" fill="#E0F2FE" stroke="#38BDF8" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M63 52L66 60L74 62L66 65L63 73L60 65L52 62L60 60Z" fill="#0284C7"/>
                    <g class="zombie-head-bob" style="transform-origin: 63px 42px;">
                        <path d="M46 26C46 15 54 10 64 11C74 12 80 19 79 30L77 41C75 46 70 48 62 48C53 48 47 43 46 35V26Z" fill="#BAE6FD" stroke="#0369A1" stroke-width="2.2"/>
                        <path d="M51 24C56 20 70 20 75 24" stroke="#0284C7" stroke-width="3" stroke-linecap="round"/>
                        <circle cx="56" cy="29" r="3.4" fill="#0C4A6E"/>
                        <circle cx="70" cy="29" r="3.4" fill="#0C4A6E"/>
                        <circle cx="56" cy="29" r="1.6" fill="#38BDF8"/>
                        <circle cx="70" cy="29" r="1.6" fill="#38BDF8"/>
                        <path d="M54 39L57 36L60 39L64 36L68 39L71 36" stroke="#0C4A6E" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 48px 60px;">
                        <path d="M48 60L20 62L11 70" stroke="#F0F9FF" stroke-width="9.5" stroke-linecap="round"/>
                        <path d="M11 70L5 66M11 70L5 73" stroke="#38BDF8" stroke-width="2.6" stroke-linecap="round"/>
                    </g>
                </svg>`,
            gcreaper: () => `
                <svg class="h-32 w-32 sm:h-36 sm:w-36 drop-shadow-[0_12px_16px_rgba(148,163,184,0.35)] overflow-visible" viewBox="0 0 120 120" fill="none">
                    <ellipse cx="62" cy="108" rx="24" ry="5" fill="#000" fill-opacity="0.45"/>
                    {{-- Giant Scythe --}}
                    <path d="M22 24L42 100" stroke="#94A3B8" stroke-width="3.5" stroke-linecap="round"/>
                    <path d="M22 24C8 28 3 41 12 52C11 40 16 33 25 29Z" fill="#38BDF8" stroke="#E2E8F0" stroke-width="1.5"/>
                    {{-- Reaper Cloak --}}
                    <path d="M44 48C46 40 55 38 65 39C76 40 83 49 83 60L87 99L74 90L65 101L56 90L43 98V48Z" fill="#0F172A" stroke="#94A3B8" stroke-width="2.2" stroke-linejoin="round"/>
                    <path d="M56 58H72M58 64H70M60 70H68" stroke="#E2E8F0" stroke-width="2" stroke-linecap="round"/>
                    <g class="zombie-head-bob" style="transform-origin: 63px 44px;">
                        <path d="M44 32C44 16 53 9 64 10C75 11 82 19 81 34L78 46H47L44 32Z" fill="#1E293B" stroke="#94A3B8" stroke-width="2.2"/>
                        {{-- Skull Face --}}
                        <circle cx="62" cy="30" r="10" fill="#E2E8F0"/>
                        <circle cx="58" cy="29" r="2.4" fill="#0F172A"/>
                        <circle cx="66" cy="29" r="2.4" fill="#0F172A"/>
                        <circle cx="58" cy="29" r="1.1" fill="#38BDF8"/>
                        <circle cx="66" cy="29" r="1.1" fill="#38BDF8"/>
                        <path d="M58 36H66" stroke="#0F172A" stroke-width="2" stroke-linecap="round"/>
                    </g>
                    <g class="zombie-arm-front" style="transform-origin: 54px 60px;">
                        <path d="M54 60L28 60" stroke="#CBD5E1" stroke-width="5.5" stroke-linecap="round"/>
                    </g>
                </svg>`,
        };

        const heroActor = document.getElementById('hero-actor');
        const heroSwordArm = document.getElementById('hero-sword-arm');
        const heroClawFx = document.getElementById('hero-claw-fx');
        const zombieActor = document.getElementById('zombie-actor');
        const heroFloat = document.getElementById('hero-float-text');
        const zombieFloat = document.getElementById('zombie-float-text');
        const heroProjectile = document.getElementById('hero-projectile');
        const slashArcFx = document.getElementById('slash-arc-fx');

        const questionText = document.getElementById('question-text');
        const codeWrap = document.getElementById('question-code-wrap');
        const codeEl = document.getElementById('question-code');
        const optionsEl = document.getElementById('battle-options');
        const feedbackEl = document.getElementById('battle-feedback');
        const feedbackTitle = document.getElementById('battle-feedback-title');
        const feedbackExp = document.getElementById('battle-feedback-exp');
        const nextWaveBtn = document.getElementById('next-wave-btn');
        const nextWaveLabel = document.getElementById('next-wave-label');

        let sfxEnabled = true;
        let audioCtx = null;
        let battleState = null;
        let currentWave = null;
        let pendingNextWave = null;
        let pendingFinalResult = null;
        let waveTimer = null;
        let secondsLeft = 30;
        let locked = false;

        // Particle burst system on Battle Stage
        let particles = [];
        let particleAnimId = null;

        const resizeVfxCanvas = () => {
            if (!vfxCanvas || !battleStage) return;
            const rect = battleStage.getBoundingClientRect();
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            vfxCanvas.width = Math.max(1, Math.floor(rect.width * dpr));
            vfxCanvas.height = Math.max(1, Math.floor(rect.height * dpr));
            if (vfxCtx) vfxCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
        };

        const spawnBurst = (targetEl, colors, count = 26) => {
            if (!vfxCanvas || !vfxCtx || !battleStage || !targetEl) return;
            resizeVfxCanvas();
            const stageRect = battleStage.getBoundingClientRect();
            const targetRect = targetEl.getBoundingClientRect();
            const cx = (targetRect.left - stageRect.left) + targetRect.width / 2;
            const cy = (targetRect.top - stageRect.top) + targetRect.height / 2;

            for (let i = 0; i < count; i++) {
                const angle = Math.random() * Math.PI * 2;
                const speed = 1.8 + Math.random() * 5.2;
                particles.push({
                    x: cx,
                    y: cy,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed - 1.4,
                    size: 2.5 + Math.random() * 4,
                    life: 1,
                    decay: 0.025 + Math.random() * 0.025,
                    color: colors[i % colors.length],
                });
            }

            if (!particleAnimId) {
                const renderParticles = () => {
                    const rect = battleStage.getBoundingClientRect();
                    vfxCtx.clearRect(0, 0, rect.width, rect.height);
                    particles = particles.filter((p) => p.life > 0);

                    for (const p of particles) {
                        p.x += p.vx;
                        p.y += p.vy;
                        p.vy += 0.16;
                        p.life -= p.decay;

                        vfxCtx.globalAlpha = Math.max(0, p.life);
                        vfxCtx.fillStyle = p.color;
                        vfxCtx.beginPath();
                        vfxCtx.arc(p.x, p.y, p.size * p.life, 0, Math.PI * 2);
                        vfxCtx.fill();
                    }
                    vfxCtx.globalAlpha = 1;

                    if (particles.length > 0) {
                        particleAnimId = requestAnimationFrame(renderParticles);
                    } else {
                        particleAnimId = null;
                    }
                };
                particleAnimId = requestAnimationFrame(renderParticles);
            }
        };

        const flashStage = (bgClass) => {
            stageFlash.className = `pointer-events-none absolute inset-0 z-20 transition-opacity duration-150 ${bgClass} opacity-35`;
            setTimeout(() => {
                stageFlash.classList.remove('opacity-35');
                stageFlash.classList.add('opacity-0');
            }, 160);
        };

        const playTone = (freq, duration, type = 'triangle', gainVal = 0.08, delay = 0) => {
            if (!sfxEnabled) return;
            try {
                audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
                const now = audioCtx.currentTime + delay;
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = type;
                osc.frequency.setValueAtTime(freq, now);
                gain.gain.setValueAtTime(gainVal, now);
                gain.gain.exponentialRampToValueAtTime(0.001, now + duration);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start(now);
                osc.stop(now + duration);
            } catch (_) {}
        };

        const playSfx = (kind) => {
            if (kind === 'hit') {
                playTone(520, 0.09, 'sawtooth', 0.07, 0);
                playTone(780, 0.14, 'triangle', 0.08, 0.06);
            } else if (kind === 'crit') {
                playTone(587, 0.08, 'square', 0.07, 0);
                playTone(880, 0.1, 'square', 0.07, 0.06);
                playTone(1174, 0.16, 'triangle', 0.09, 0.12);
            } else if (kind === 'hurt') {
                playTone(190, 0.15, 'sawtooth', 0.09, 0);
                playTone(130, 0.22, 'sawtooth', 0.08, 0.1);
            } else if (kind === 'victory') {
                [523, 659, 784, 1046].forEach((f, idx) => playTone(f, 0.18, 'triangle', 0.08, idx * 0.1));
            }
        };

        sfxBtn.addEventListener('click', () => {
            sfxEnabled = !sfxEnabled;
            sfxIcon.textContent = sfxEnabled ? '🔊' : '🔇';
            sfxLabel.textContent = sfxEnabled ? 'Suara ON' : 'Suara OFF';
        });

        const escapeHtml = (str) => String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        const formatInlineCode = (str) => escapeHtml(str).replace(
            /`([^`]+)`/g,
            '<code class="rounded-md bg-slate-100 px-1.5 py-0.5 font-mono text-[0.88em] font-semibold text-javora-700">$1</code>'
        );

        const triggerAnim = (el, className, ms = 620) => {
            el.classList.remove(className);
            void el.offsetWidth;
            el.classList.add(className);
            if (ms > 0) {
                setTimeout(() => el.classList.remove(className), ms);
            }
        };

        const showFloatingText = (el, text, colorClass) => {
            el.className = `pointer-events-none absolute -top-7 whitespace-nowrap text-xs sm:text-sm font-extrabold ${colorClass} anim-float-up z-30`;
            el.textContent = text;
        };

        const stopWaveTimer = () => {
            if (waveTimer) {
                clearInterval(waveTimer);
                waveTimer = null;
            }
        };

        const startWaveTimer = () => {
            stopWaveTimer();
            secondsLeft = 30;
            const renderClock = () => {
                timerText.textContent = secondsLeft + 's';
                const pct = Math.max(0, Math.round((secondsLeft / 30) * 100));
                timerBar.style.width = pct + '%';
                timerBar.className = 'h-full rounded-full transition-all duration-300 ' +
                    (secondsLeft <= 6 ? 'bg-rose-500' : (secondsLeft <= 12 ? 'bg-amber-400' : 'bg-sky-400'));
            };
            renderClock();

            waveTimer = setInterval(() => {
                if (locked) return;
                secondsLeft -= 1;
                renderClock();
                if (secondsLeft <= 0) {
                    stopWaveTimer();
                    submitAnswer(null, true);
                }
            }, 1000);
        };

        const renderBattleHud = () => {
            const hp = battleState.player_hp;
            const maxHp = battleState.max_hp;
            heartsEl.innerHTML = Array.from({ length: maxHp }, (_, i) => (i < hp ? '❤️' : '🖤')).join('');
            battleXpEl.textContent = battleState.xp_earned;

            if (battleState.combo >= 2) {
                comboPill.textContent = `🔥 Combo x${battleState.combo}`;
                comboPill.classList.remove('hidden');
            } else {
                comboPill.classList.add('hidden');
            }
        };

        const renderWave = (wave) => {
            currentWave = wave;
            pendingNextWave = null;
            locked = false;

            const z = wave.zombie;
            waveBadge.textContent = `Wave ${wave.wave_number} / ${wave.total_waves}`;
            zombieNameEl.textContent = z.name;
            zombieNameEl.style.color = z.accent || '#4ADE80';
            zombieTitleEl.textContent = z.title;
            zombieHpBar.style.width = '100%';
            zombieHpBar.style.backgroundColor = z.accent || '#4ADE80';
            zombieBossTag.classList.toggle('hidden', !z.is_boss);
            zombieCrown.classList.toggle('hidden', !z.is_boss);

            const spriteBuilder = ZOMBIE_SPRITES[z.variant] || ZOMBIE_SPRITES.nullpointer;
            zombieSpriteSlot.innerHTML = spriteBuilder();
            zombieActor.classList.remove('anim-zombie-ko');
            zombieActor.style.opacity = '1';

            const q = wave.question;
            questionText.innerHTML = formatInlineCode(q.question_text);
            if (q.code_snippet) {
                codeEl.textContent = q.code_snippet;
                codeWrap.classList.remove('hidden');
            } else {
                codeWrap.classList.add('hidden');
            }

            feedbackEl.classList.add('hidden');
            optionsEl.innerHTML = '';
            const letters = ['A', 'B', 'C', 'D'];

            q.options.forEach((opt, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.optionId = opt.id;
                btn.className = 'battle-option-btn group flex items-center gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 sm:p-4 text-left transition hover:border-javora-600 hover:bg-javora-50/70 cursor-pointer';
                btn.innerHTML = `
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-extrabold text-slate-600 transition group-hover:bg-javora-600 group-hover:text-white">${letters[idx] || (idx + 1)}</span>
                    <span class="flex-1 text-sm font-semibold text-slate-800 leading-snug">${formatInlineCode(opt.option_text)}</span>
                `;
                btn.addEventListener('click', () => submitAnswer(opt.id, false));
                optionsEl.appendChild(btn);
            });

            renderBattleHud();
            startWaveTimer();
        };

        const submitAnswer = async (optionId, timedOut) => {
            if (locked || !battleState || !currentWave) return;
            locked = true;
            stopWaveTimer();

            const buttons = optionsEl.querySelectorAll('.battle-option-btn');
            buttons.forEach((b) => { b.disabled = true; });

            try {
                const res = await fetch(answerUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        battle_id: battleState.battle_id,
                        question_id: currentWave.question.id,
                        option_id: optionId ? Number(optionId) : null,
                        timed_out: timedOut,
                    }),
                });

                const data = await res.json();
                battleState = data.battle;
                pendingNextWave = data.next_wave;
                pendingFinalResult = data;

                buttons.forEach((btn) => {
                    const id = Number(btn.dataset.optionId);
                    if (id === Number(data.correct_option_id)) {
                        btn.classList.remove('border-slate-200', 'bg-white');
                        btn.classList.add('border-emerald-500', 'bg-emerald-50');
                    } else if (optionId && id === Number(optionId) && !data.is_correct) {
                        btn.classList.remove('border-slate-200', 'bg-white');
                        btn.classList.add('border-rose-400', 'bg-rose-50');
                    }
                });

                if (data.is_correct) {
                    playSfx(data.is_critical ? 'crit' : 'hit');
                    // Hero dashes forward, swings sword, fires energy bolt
                    triggerAnim(heroActor, 'anim-hero-dash', 640);
                    triggerAnim(heroSwordArm, 'anim-sword-swing', 600);
                    heroProjectile.classList.remove('hidden');
                    triggerAnim(heroProjectile, 'anim-projectile', 380);
                    setTimeout(() => heroProjectile.classList.add('hidden'), 380);

                    // Impact at ~200ms when hero reaches zombie
                    setTimeout(() => {
                        slashArcFx.classList.remove('hidden');
                        triggerAnim(slashArcFx, 'anim-slash-pop', 450);
                        setTimeout(() => slashArcFx.classList.add('hidden'), 450);

                        triggerAnim(battleStage, 'anim-stage-quake', 360);
                        flashStage(data.is_critical ? 'bg-amber-400' : 'bg-sky-300');
                        spawnBurst(
                            zombieActor,
                            data.is_critical
                                ? ['#FBBF24', '#F26532', '#FEF08A', '#FFFFFF']
                                : ['#38BDF8', '#4ADE80', '#F26532', '#FFFFFF'],
                            data.is_critical ? 36 : 24
                        );

                        zombieHpBar.style.width = '0%';
                        zombieActor.classList.add('anim-zombie-ko');
                        showFloatingText(
                            zombieFloat,
                            (data.is_critical ? 'CRITICAL! ' : '') + `-${data.damage_dealt} HP (+${data.xp_gained} XP)`,
                            data.is_critical ? 'text-amber-300' : 'text-emerald-300'
                        );
                    }, 180);
                } else {
                    playSfx('hurt');
                    // Zombie lunges across arena and claws hero
                    triggerAnim(zombieActor, 'anim-zombie-dash', 640);
                    setTimeout(() => {
                        heroClawFx.classList.remove('hidden');
                        setTimeout(() => heroClawFx.classList.add('hidden'), 420);

                        triggerAnim(battleStage, 'anim-stage-quake', 360);
                        triggerAnim(heroActor, 'anim-hit-shake', 460);
                        flashStage('bg-rose-500');
                        spawnBurst(heroActor, ['#F43F5E', '#FB7185', '#FDA4AF'], 20);
                        showFloatingText(heroFloat, timedOut ? 'WAKTU HABIS! -1 ❤️' : 'KENA CAKAR! -1 ❤️', 'text-rose-400');
                    }, 200);
                }

                renderBattleHud();

                feedbackEl.classList.remove('hidden', 'bg-emerald-50', 'border-emerald-200', 'text-emerald-900', 'bg-rose-50', 'border-rose-200', 'text-rose-900');
                if (data.is_correct) {
                    feedbackEl.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-900');
                    feedbackTitle.textContent = (data.is_critical ? '🔥 CRITICAL HIT! ' : '⚔️ Serangan Telak! ') +
                        `${currentWave.zombie.name} tumbang (+${data.xp_gained} XP)`;
                } else {
                    feedbackEl.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-900');
                    feedbackTitle.textContent = (timedOut ? '⏱️ Terlambat Menyerang! ' : '🧟 Meleset! ') +
                        `Jawaban benar: ${data.correct_option_text || '-'}`;
                }

                feedbackExp.innerHTML = formatInlineCode(data.explanation || '');

                if (battleState.status === 'active' && pendingNextWave) {
                    nextWaveLabel.textContent = pendingNextWave.zombie.is_boss
                        ? '⚠️ Hadapi FINAL BOSS!'
                        : 'Hadapi Zombie Berikutnya';
                } else {
                    nextWaveLabel.textContent = 'Lihat Hasil Pertarungan';
                }
            } catch (_) {
                locked = false;
                buttons.forEach((b) => { b.disabled = false; });
                alert('Gagal mengirim serangan. Periksa koneksi lalu coba lagi.');
            }
        };

        const showSummary = () => {
            stopWaveTimer();
            arenaEl.classList.add('hidden');
            summaryEl.classList.remove('hidden');

            const isVictory = battleState.status === 'victory';
            const badge = document.getElementById('summary-badge');
            const title = document.getElementById('summary-title');
            const subtitle = document.getElementById('summary-subtitle');

            if (isVictory) {
                playSfx('victory');
                badge.className = 'inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-emerald-700 ring-1 ring-emerald-200';
                badge.textContent = '🏆 Kemenangan Mutlak!';
                title.textContent = 'Semua Zombie Bug Berhasil Dikalahkan!';
                subtitle.textContent = 'Arena Java OOP kembali aman berkat ketepatan kodemu.';
            } else {
                badge.className = 'inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-rose-700 ring-1 ring-rose-200';
                badge.textContent = '💀 Nyawa Habis';
                title.textContent = 'Kamu Terkalahkan oleh Gerombolan Zombie!';
                subtitle.textContent = 'XP dari zombie yang sudah kamu tumbangkan tetap masuk ke akunmu. Ayo balas dendam!';
            }

            document.getElementById('sum-kills').textContent = battleState.zombies_defeated + ' / ' + battleState.total_waves;
            document.getElementById('sum-combo').textContent = battleState.max_combo + 'x';
            document.getElementById('sum-xp').textContent = '+' + battleState.xp_earned;
            document.getElementById('sum-total-xp').textContent = (pendingFinalResult?.user_xp ?? {{ $user->xp }}) + ' XP';

            const badgesWrap = document.getElementById('sum-badges-wrap');
            const badgesList = document.getElementById('sum-badges-list');
            const newBadges = pendingFinalResult?.newly_unlocked_badges || [];
            if (newBadges.length > 0) {
                badgesList.innerHTML = newBadges.map((b) =>
                    `<span class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3 py-1.5 text-xs font-bold text-javora-600 ring-1 ring-javora-accent-200">${escapeHtml(b.title)}</span>`
                ).join('');
                badgesWrap.classList.remove('hidden');
            } else {
                badgesWrap.classList.add('hidden');
            }
        };

        nextWaveBtn.addEventListener('click', () => {
            if (battleState.status === 'active' && pendingNextWave) {
                renderWave(pendingNextWave);
            } else {
                showSummary();
            }
        });

        const startBattle = async () => {
            startBtn.disabled = true;
            startLabel.textContent = 'Memanggil Zombie...';

            try {
                const res = await fetch(startUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        topic_slug: topicSelect.value,
                        waves: Number(wavesSelect.value),
                    }),
                });

                const data = await res.json();
                battleState = data.battle;

                lobbyEl.classList.add('hidden');
                summaryEl.classList.add('hidden');
                arenaEl.classList.remove('hidden');
                resizeVfxCanvas();

                renderWave(data.wave);
            } catch (_) {
                alert('Gagal memulai Zombie Battle. Coba muat ulang halaman.');
            } finally {
                startBtn.disabled = false;
                startLabel.textContent = 'Mulai Pertarungan!';
            }
        };

        startBtn.addEventListener('click', startBattle);
        playAgainBtn.addEventListener('click', () => {
            summaryEl.classList.add('hidden');
            lobbyEl.classList.remove('hidden');
        });
        window.addEventListener('resize', resizeVfxCanvas, { passive: true });

        // Shortcut keyboard: 1-4 / A-D untuk menyerang, Enter untuk lanjut gelombang
        document.addEventListener('keydown', (event) => {
            if (arenaEl.classList.contains('hidden')) return;
            if (event.target.tagName === 'INPUT' || event.target.tagName === 'SELECT') return;

            const key = event.key.toLowerCase();
            if (!locked) {
                const map = { '1': 0, '2': 1, '3': 2, '4': 3, 'a': 0, 'b': 1, 'c': 2, 'd': 3 };
                const btns = optionsEl.querySelectorAll('.battle-option-btn');
                if (key in map && btns[map[key]]) {
                    btns[map[key]].click();
                }
            } else if (key === 'enter' && !feedbackEl.classList.contains('hidden')) {
                event.preventDefault();
                nextWaveBtn.click();
            }
        });
    })();
</script>
@endpush
