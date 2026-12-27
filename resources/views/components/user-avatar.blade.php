@props(['user', 'textClass' => 'text-sm'])

@php
    $avatarUrl = $user->avatarUrl();
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center justify-center overflow-hidden font-extrabold select-none']) }}>
    @if ($avatarUrl)
        <img
            src="{{ $avatarUrl }}"
            alt="{{ $user->name }}"
            class="h-full w-full object-cover"
        >
    @else
        <span class="{{ $textClass }}">{{ $user->avatarInitial() }}</span>
    @endif
</div>
