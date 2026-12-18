@props([
    'tier' => 1,
    'name' => 'Byte Novice',
])

@php
    $tier = (int) $tier;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center justify-center select-none', 'title' => $name, 'role' => 'img', 'aria-label' => $name]) }}>
    @switch($tier)
        @case(2)
            {{-- Tier 2: Syntax Crafter — Brushed Steel Hexagon with Cyan Syntax Brackets --}}
            <svg class="h-full w-full drop-shadow-sm" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="rank-grad-2" x1="10" y1="6" x2="54" y2="58" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#F1F5F9"/>
                        <stop offset="50%" stop-color="#94A3B8"/>
                        <stop offset="100%" stop-color="#475569"/>
                    </linearGradient>
                    <linearGradient id="rank-core-2" x1="18" y1="14" x2="46" y2="50" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#1E293B"/>
                        <stop offset="100%" stop-color="#0F172A"/>
                    </linearGradient>
                </defs>
                <polygon points="32,5 55,18.5 55,45.5 32,59 9,45.5 9,18.5" fill="url(#rank-grad-2)" stroke="#334155" stroke-width="2.5" stroke-linejoin="round"/>
                <polygon points="32,12 49,22 49,42 32,52 15,42 15,22" fill="url(#rank-core-2)" stroke="#E2E8F0" stroke-width="1.5" stroke-linejoin="round"/>
                {{-- Syntax <> brackets --}}
                <path d="M26 26L19.5 32L26 38" stroke="#38BDF8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M38 26L44.5 32L38 38" stroke="#38BDF8" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M34 24L30 40" stroke="#E2E8F0" stroke-width="2.6" stroke-linecap="round"/>
            </svg>
            @break

        @case(3)
            {{-- Tier 3: Class Builder — Emerald Winged Shield with Layered Class Block --}}
            <svg class="h-full w-full drop-shadow-sm" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="rank-grad-3" x1="12" y1="8" x2="52" y2="58" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#6EE7B7"/>
                        <stop offset="50%" stop-color="#10B981"/>
                        <stop offset="100%" stop-color="#065F46"/>
                    </linearGradient>
                    <linearGradient id="rank-core-3" x1="20" y1="16" x2="44" y2="48" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#064E3B"/>
                        <stop offset="100%" stop-color="#022C22"/>
                    </linearGradient>
                </defs>
                {{-- Side wings --}}
                <path d="M12 22L4 27L11 33L7 39L16 40" fill="#10B981" stroke="#064E3B" stroke-width="2" stroke-linejoin="round"/>
                <path d="M52 22L60 27L53 33L57 39L48 40" fill="#10B981" stroke="#064E3B" stroke-width="2" stroke-linejoin="round"/>
                {{-- Shield --}}
                <path d="M32 6L52 15V33C52 45 43 53.5 32 58C21 53.5 12 45 12 33V15L32 6Z" fill="url(#rank-grad-3)" stroke="#064E3B" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M32 12L46 18.5V32.5C46 41.5 39.5 48 32 51.5C24.5 48 18 41.5 18 32.5V18.5L32 12Z" fill="url(#rank-core-3)" stroke="#A7F3D0" stroke-width="1.5" stroke-linejoin="round"/>
                {{-- Layered Class Cube --}}
                <polygon points="32,20 41,25 32,30 23,25" fill="#A7F3D0"/>
                <polygon points="23,27 31,31.5 31,41 23,36.5" fill="#34D399"/>
                <polygon points="41,27 33,31.5 33,41 41,36.5" fill="#10B981"/>
            </svg>
            @break

        @case(4)
            {{-- Tier 4: OOP Architect — Royal Sapphire Winged Crest with Crowned Pillars --}}
            <svg class="h-full w-full drop-shadow-sm" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="rank-grad-4" x1="12" y1="6" x2="52" y2="58" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#A5B4FC"/>
                        <stop offset="50%" stop-color="#6366F1"/>
                        <stop offset="100%" stop-color="#312E81"/>
                    </linearGradient>
                    <linearGradient id="rank-core-4" x1="20" y1="16" x2="44" y2="50" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#1E1B4B"/>
                        <stop offset="100%" stop-color="#0F172A"/>
                    </linearGradient>
                </defs>
                {{-- Sharp wings --}}
                <path d="M13 18L3 22L10 29L5 36L14 41" fill="#818CF8" stroke="#312E81" stroke-width="2" stroke-linejoin="round"/>
                <path d="M51 18L61 22L54 29L59 36L50 41" fill="#818CF8" stroke="#312E81" stroke-width="2" stroke-linejoin="round"/>
                {{-- Diamond Crest --}}
                <path d="M32 5L51 16L48 41L32 59L16 41L13 16L32 5Z" fill="url(#rank-grad-4)" stroke="#1E1B4B" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M32 11.5L45 19L43 38.5L32 52L21 38.5L19 19L32 11.5Z" fill="url(#rank-core-4)" stroke="#C7D2FE" stroke-width="1.5" stroke-linejoin="round"/>
                {{-- Architectural Diamond + Star --}}
                <polygon points="32,20 39,31 32,42 25,31" fill="#6366F1" stroke="#E0E7FF" stroke-width="1.5" stroke-linejoin="round"/>
                <circle cx="32" cy="31" r="3" fill="#38BDF8"/>
            </svg>
            @break

        @case(5)
            {{-- Tier 5: JVM Maestro — Golden Crowned Winged Crest with Flame Core --}}
            <svg class="h-full w-full drop-shadow-sm" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="rank-grad-5" x1="12" y1="6" x2="52" y2="58" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FEF08A"/>
                        <stop offset="50%" stop-color="#F59E0B"/>
                        <stop offset="100%" stop-color="#92400E"/>
                    </linearGradient>
                    <linearGradient id="rank-core-5" x1="20" y1="18" x2="44" y2="50" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#451A03"/>
                        <stop offset="100%" stop-color="#1C1917"/>
                    </linearGradient>
                </defs>
                {{-- Crown --}}
                <path d="M21 13L25 5L32 10L39 5L43 13" fill="#FDE047" stroke="#92400E" stroke-width="2" stroke-linejoin="round"/>
                {{-- Golden Wings --}}
                <path d="M13 20L2 23L9 31L4 38L15 44" fill="#FBBF24" stroke="#92400E" stroke-width="2" stroke-linejoin="round"/>
                <path d="M51 20L62 23L55 31L60 38L49 44" fill="#FBBF24" stroke="#92400E" stroke-width="2" stroke-linejoin="round"/>
                {{-- Main Crest --}}
                <path d="M32 10L51 19L48 43L32 59L16 43L13 19L32 10Z" fill="url(#rank-grad-5)" stroke="#78350F" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M32 16L45 22.5L43 40.5L32 52L21 40.5L19 22.5L32 16Z" fill="url(#rank-core-5)" stroke="#FDE68A" stroke-width="1.5" stroke-linejoin="round"/>
                {{-- Inner Gold/Orange Flame Gem --}}
                <path d="M32 22C32 22 39 28.5 39 34.5C39 38.5 35.9 42 32 42C28.1 42 25 38.5 25 34.5C25 28.5 32 22 32 22Z" fill="#F26532" stroke="#FDE047" stroke-width="1.6"/>
                <circle cx="32" cy="35" r="2.6" fill="#FEF08A"/>
            </svg>
            @break

        @case(6)
            {{-- Tier 6: Java Grandmaster — Mythic Navy, Gold & Javora Spark Orange Crest --}}
            <svg class="h-full w-full drop-shadow-sm" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="rank-grad-6" x1="8" y1="6" x2="56" y2="58" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FF9A62"/>
                        <stop offset="45%" stop-color="#F26532"/>
                        <stop offset="100%" stop-color="#B91C1C"/>
                    </linearGradient>
                    <linearGradient id="rank-gold-6" x1="16" y1="4" x2="48" y2="58" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FEF08A"/>
                        <stop offset="50%" stop-color="#FBBF24"/>
                        <stop offset="100%" stop-color="#D97706"/>
                    </linearGradient>
                </defs>
                {{-- Crown --}}
                <path d="M20 13L24 4L32 9L40 4L44 13" fill="url(#rank-gold-6)" stroke="#78350F" stroke-width="2" stroke-linejoin="round"/>
                {{-- Mythic Wings --}}
                <path d="M13 18L2 20L8 28L3 35L11 40L8 46L17 47" fill="url(#rank-grad-6)" stroke="#131C2E" stroke-width="2" stroke-linejoin="round"/>
                <path d="M51 18L62 20L56 28L61 35L53 40L56 46L47 47" fill="url(#rank-grad-6)" stroke="#131C2E" stroke-width="2" stroke-linejoin="round"/>
                {{-- Outer Gold Frame --}}
                <path d="M32 9L52 19L49 44L32 60L15 44L12 19L32 9Z" fill="url(#rank-gold-6)" stroke="#131C2E" stroke-width="2.4" stroke-linejoin="round"/>
                {{-- Deep Javora Navy Core --}}
                <path d="M32 15L46 22.5L44 41.5L32 53L20 41.5L18 22.5L32 15Z" fill="#131C2E" stroke="#FDE68A" stroke-width="1.4" stroke-linejoin="round"/>
                {{-- Signature Javora Sparkle + Cup Core --}}
                <path d="M32 20.5L34.2 26.5L40 28.5L34.2 30.5L32 36.5L29.8 30.5L24 28.5L29.8 26.5L32 20.5Z" fill="#F26532" stroke="#FDE047" stroke-width="1.2" stroke-linejoin="round"/>
                <path d="M26 39H38C38 42.5 35.3 45 32 45C28.7 45 26 42.5 26 39Z" fill="#FBBF24"/>
            </svg>
            @break

        @default
            {{-- Tier 1: Byte Novice — Warm Bronze Shield with Single Chevron --}}
            <svg class="h-full w-full drop-shadow-sm" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="rank-grad-1" x1="12" y1="8" x2="52" y2="56" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FDBA74"/>
                        <stop offset="50%" stop-color="#C2783C"/>
                        <stop offset="100%" stop-color="#7C2D12"/>
                    </linearGradient>
                    <linearGradient id="rank-core-1" x1="20" y1="16" x2="44" y2="48" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#431407"/>
                        <stop offset="100%" stop-color="#1C1917"/>
                    </linearGradient>
                </defs>
                <path d="M32 7L51 15.5V32.5C51 44 42.5 52.5 32 57C21.5 52.5 13 44 13 32.5V15.5L32 7Z" fill="url(#rank-grad-1)" stroke="#431407" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M32 13L45 19V32C45 40.5 39 47 32 50.5C25 47 19 40.5 19 32V19L32 13Z" fill="url(#rank-core-1)" stroke="#FED7AA" stroke-width="1.5" stroke-linejoin="round"/>
                {{-- Single Novice Chevron + Dot --}}
                <path d="M25 34L32 27L39 34" stroke="#FDBA74" stroke-width="3.4" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="32" cy="39" r="2.2" fill="#F26532"/>
            </svg>
    @endswitch
</span>
