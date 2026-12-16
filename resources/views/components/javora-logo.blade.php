@props([
    'accent' => '#f26532',
])

<svg {{ $attributes->merge(['viewBox' => '0 0 64 64', 'fill' => 'none', 'xmlns' => 'http://www.w3.org/2000/svg', 'aria-hidden' => 'true']) }}>
    {{-- Checkmark --}}
    <path
        d="M15.5 16.5L20 21L27.5 10.5"
        stroke="{{ $accent }}"
        stroke-width="3.8"
        stroke-linecap="round"
        stroke-linejoin="round"
    />

    {{-- Steam --}}
    <path
        d="M29 22.5C28.7 17.4 35.5 14.8 35.2 9.8C35 7.6 33.8 6.4 32.7 5.6"
        stroke="currentColor"
        stroke-width="3.6"
        stroke-linecap="round"
        stroke-linejoin="round"
    />

    {{-- Sparkle star --}}
    <path
        d="M38.5 15.5C39 18.4 39.8 19.2 42.5 19.7C39.8 20.2 39 21 38.5 23.9C38 21 37.2 20.2 34.5 19.7C37.2 19.2 38 18.4 38.5 15.5Z"
        fill="{{ $accent }}"
    />

    {{-- Outer cup body --}}
    <path
        d="M43 27V39A15 15 0 0 1 13 39V27"
        stroke="currentColor"
        stroke-width="4"
        stroke-linecap="round"
        stroke-linejoin="round"
    />

    {{-- Top rim & inner J curve --}}
    <path
        d="M13 27H33C34.8 27 36 28.2 36 30V39A8 8 0 0 1 20 39V36.5"
        stroke="currentColor"
        stroke-width="4"
        stroke-linecap="round"
        stroke-linejoin="round"
    />

    {{-- Cup handle --}}
    <path
        d="M43 31.5C52 31.5 52 44.5 41.8 44.5"
        stroke="currentColor"
        stroke-width="4"
        stroke-linecap="round"
        stroke-linejoin="round"
    />
</svg>
