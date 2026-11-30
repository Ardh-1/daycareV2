@props(['size' => 'md'])

@php
    $dim = match ($size) {
        'sm' => 'w-9 h-9',
        'lg' => 'w-16 h-16',
        default => 'w-11 h-11',
    };
@endphp

<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $dim.' shrink-0']) }} aria-hidden="true">
    {{-- Cute pastel sun peeking behind cloud --}}
    <circle cx="46" cy="20" r="10" fill="#FFEE99" stroke="#F7CA36" stroke-width="2"/>
    <path d="M46 6V8.5M58 20H60.5M54.5 11.5L56.2 9.8M54.5 28.5L56.2 30.2M37.5 11.5L35.8 9.8" stroke="#F7CA36" stroke-width="2.2" stroke-linecap="round"/>

    {{-- Fluffy smiling pastel cloud --}}
    <path d="M18 48H46C51.5228 48 56 43.5228 56 38C56 32.85 52.104 28.61 47.098 28.06C45.735 22.3 40.562 18 34.4 18C27.55 18 21.95 23.31 21.44 30.04C20.97 29.95 20.49 29.9 20 29.9C14.477 29.9 10 34.377 10 39.9C10 44.374 13.582 48 18 48Z" fill="#DCEFFF" stroke="#87C7FF" stroke-width="2.2" stroke-linejoin="round"/>

    {{-- Cute cheeks --}}
    <circle cx="23.5" cy="39" r="2.8" fill="#FFC8AD"/>
    <circle cx="42.5" cy="39" r="2.8" fill="#FFC8AD"/>

    {{-- Cute eyes --}}
    <circle cx="27" cy="35" r="2" fill="#3B3540"/>
    <circle cx="39" cy="35" r="2" fill="#3B3540"/>
    <circle cx="27.6" cy="34.4" r="0.6" fill="#FFFFFF"/>
    <circle cx="39.6" cy="34.4" r="0.6" fill="#FFFFFF"/>

    {{-- Happy smile --}}
    <path d="M30 38.5C31.2 40.5 34.8 40.5 36 38.5" stroke="#3B3540" stroke-width="2" stroke-linecap="round"/>

    {{-- Tiny pastel stars --}}
    <path d="M12 20L13.2 22.6L16 23.5L13.2 24.4L12 27L10.8 24.4L8 23.5L10.8 22.6L12 20Z" fill="#BEA6FF"/>
    <circle cx="20" cy="14" r="2" fill="#B4EBD2"/>
</svg>

