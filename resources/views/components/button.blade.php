@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'icon' => null,
    'iconPosition' => 'left',
    'disabled' => false,
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-gutter-sm font-body text-label-lg rounded-sm transition-colors duration-state-change ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent';

    $variantClasses = match ($variant) {
        'secondary' => 'min-h-[44px] px-gutter-lg py-3 border border-light-primary text-light-primary bg-light-surface-container-lowest hover:bg-light-surface-container-low',
        'accent' => 'min-h-[44px] px-gutter-lg py-3 bg-light-secondary text-light-on-secondary hover:bg-light-tertiary-container focus-visible:ring-light-primary',
        'outline-light' => 'min-h-[44px] px-gutter-lg py-3 border border-light-on-primary-container text-light-on-primary bg-transparent hover:bg-light-primary',
        'icon' => 'w-10 h-10 border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low',
        default => 'min-h-[44px] px-gutter-lg py-3 bg-light-primary text-light-on-primary hover:bg-light-primary-container',
    };

    if ($disabled) {
        $variantClasses = 'min-h-[44px] px-gutter-lg py-3 bg-light-surface-container-highest text-light-on-surface-variant cursor-not-allowed opacity-70';
    }

    $classes = trim("{$baseClasses} {$variantClasses}");
@endphp

@if ($href && ! $disabled)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">{{ $icon }}</span>
        @endif
        {{ $slot }}
        @if ($icon && $iconPosition === 'right')
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">{{ $icon }}</span>
        @endif
    </a>
@else
    <button type="{{ $type }}" @if ($disabled) disabled @endif {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">{{ $icon }}</span>
        @endif
        {{ $slot }}
        @if ($icon && $iconPosition === 'right')
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true">{{ $icon }}</span>
        @endif
    </button>
@endif
