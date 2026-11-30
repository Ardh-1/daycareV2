@props(['child', 'size' => 'md'])

@php
    $dim = match ($size) {
        'sm' => 'w-10 h-10',
        'lg' => 'w-20 h-20',
        'xl' => 'w-24 h-24',
        default => 'w-14 h-14',
    };

    $variant = ($child->id ?? 1) % 4;
    $bgColors = [
        0 => 'bg-peach-100 border-peach-200',
        1 => 'bg-mint-100 border-mint-200',
        2 => 'bg-sky-100 border-sky-200',
        3 => 'bg-lavender-100 border-lavender-200',
    ];
    $bgClass = $bgColors[$variant];
@endphp

@if ($child->photoUrl())
    <img src="{{ $child->photoUrl() }}" alt="{{ $child->name }}" {{ $attributes->merge(['class' => "{$dim} rounded-2xl object-cover border-2 border-white shadow-sm shrink-0"]) }}>
@else
    <div {{ $attributes->merge(['class' => "{$dim} {$bgClass} rounded-2xl border-2 flex items-center justify-center shadow-sm shrink-0 overflow-hidden"]) }}>
        @if ($variant === 0)
            {{-- Cute Pastel Bear --}}
            <svg viewBox="0 0 64 64" class="w-4/5 h-4/5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <circle cx="18" cy="18" r="8" fill="#F6B89E"/>
                <circle cx="18" cy="18" r="4.5" fill="#FFE4D6"/>
                <circle cx="46" cy="18" r="8" fill="#F6B89E"/>
                <circle cx="46" cy="18" r="4.5" fill="#FFE4D6"/>
                <circle cx="32" cy="34" r="20" fill="#F6B89E"/>
                <ellipse cx="32" cy="40" rx="9" ry="7" fill="#FFF4EE"/>
                <circle cx="24" cy="31" r="2.3" fill="#3B3540"/>
                <circle cx="40" cy="31" r="2.3" fill="#3B3540"/>
                <circle cx="19" cy="36" r="3" fill="#FFA57D" fill-opacity="0.55"/>
                <circle cx="45" cy="36" r="3" fill="#FFA57D" fill-opacity="0.55"/>
                <ellipse cx="32" cy="37" rx="3" ry="2.2" fill="#3B3540"/>
                <path d="M29 41.5C30.5 43 33.5 43 35 41.5" stroke="#3B3540" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        @elseif ($variant === 1)
            {{-- Cute Pastel Bunny --}}
            <svg viewBox="0 0 64 64" class="w-4/5 h-4/5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <ellipse cx="23" cy="17" rx="5.5" ry="13" fill="#FFFFFF" stroke="#80DBB5" stroke-width="2"/>
                <ellipse cx="23" cy="17" rx="2.5" ry="8" fill="#FFE4D6"/>
                <ellipse cx="41" cy="17" rx="5.5" ry="13" fill="#FFFFFF" stroke="#80DBB5" stroke-width="2"/>
                <ellipse cx="41" cy="17" rx="2.5" ry="8" fill="#FFE4D6"/>
                <circle cx="32" cy="39" r="18" fill="#FFFFFF" stroke="#80DBB5" stroke-width="2"/>
                <circle cx="25" cy="37" r="2.2" fill="#3B3540"/>
                <circle cx="39" cy="37" r="2.2" fill="#3B3540"/>
                <circle cx="20" cy="41" r="3" fill="#FFC8AD" fill-opacity="0.7"/>
                <circle cx="44" cy="41" r="3" fill="#FFC8AD" fill-opacity="0.7"/>
                <path d="M30 40.5L32 42L34 40.5" stroke="#FF8552" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M29 44.5C30.5 46 33.5 46 35 44.5" stroke="#3B3540" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        @elseif ($variant === 2)
            {{-- Cute Pastel Duckling --}}
            <svg viewBox="0 0 64 64" class="w-4/5 h-4/5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M29 15C29 11 33 10 34 14C36 11 39 13 37 16" stroke="#F7CA36" stroke-width="2.5" stroke-linecap="round"/>
                <circle cx="32" cy="36" r="19" fill="#FFEE99" stroke="#F7CA36" stroke-width="2"/>
                <circle cx="24" cy="33" r="2.3" fill="#3B3540"/>
                <circle cx="40" cy="33" r="2.3" fill="#3B3540"/>
                <circle cx="19" cy="38" r="3" fill="#FFC8AD"/>
                <circle cx="45" cy="38" r="3" fill="#FFC8AD"/>
                <ellipse cx="32" cy="39.5" rx="5.5" ry="3.5" fill="#FFA57D"/>
            </svg>
        @else
            {{-- Cute Pastel Kitty --}}
            <svg viewBox="0 0 64 64" class="w-4/5 h-4/5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M16 28L18 13L29 22Z" fill="#D9CCFF" stroke="#9E7DF5" stroke-width="2" stroke-linejoin="round"/>
                <path d="M48 28L46 13L35 22Z" fill="#D9CCFF" stroke="#9E7DF5" stroke-width="2" stroke-linejoin="round"/>
                <circle cx="32" cy="37" r="18" fill="#FFFFFF" stroke="#BEA6FF" stroke-width="2"/>
                <circle cx="25" cy="35" r="2.2" fill="#3B3540"/>
                <circle cx="39" cy="35" r="2.2" fill="#3B3540"/>
                <circle cx="20" cy="39" r="2.8" fill="#FFC8AD" fill-opacity="0.75"/>
                <circle cx="44" cy="39" r="2.8" fill="#FFC8AD" fill-opacity="0.75"/>
                <path d="M14 37H19M14 41H19M45 37H50M45 41H50" stroke="#9E7DF5" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M30 39.5L32 41L34 39.5" stroke="#FF8552" stroke-width="1.8" stroke-linecap="round"/>
                <path d="M29 43.5C30.5 45 33.5 45 35 43.5" stroke="#3B3540" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
        @endif
    </div>
@endif

