@props([
    'variant' => 'neutral',
    'icon' => null,
])

@php
    $variantClasses = match ($variant) {
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'status' => 'bg-light-secondary-container text-light-on-secondary-container',
        'primary' => 'bg-light-primary-container text-light-on-primary-container',
        default => 'bg-light-surface-container-high text-light-on-surface-variant',
    };
@endphp

<span role="status" {{ $attributes->merge(['class' => "inline-flex items-center gap-gutter-xs px-3 py-1 rounded-full font-body text-label-sm whitespace-nowrap {$variantClasses}"]) }}>
    @if ($icon)
        <span class="material-symbols-outlined text-[14px] shrink-0" aria-hidden="true">{{ $icon }}</span>
    @endif
    {{ $slot }}
</span>
