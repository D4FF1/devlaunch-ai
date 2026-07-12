@props([
    'variant' => 'primary',
    'href' => '#',
    'type' => 'link',
    'size' => 'md',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 font-medium rounded-2xl transition-all duration-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 focus-visible:ring-offset-background btn-shine';

    $sizeClasses = match($size) {
        'sm' => 'px-4 py-2 text-sm',
        'lg' => 'px-8 py-4 text-base',
        default => 'px-6 py-3 text-sm',
    };

    $variantClasses = match($variant) {
        'primary' => 'bg-gradient-to-r from-primary to-secondary text-white shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] active:scale-[0.98]',
        'secondary' => 'glass text-text hover:bg-surface/80 border border-border/60 hover:border-primary/30',
        'ghost' => 'text-muted hover:text-text hover:bg-surface/50',
        'outline' => 'border border-border text-text hover:border-primary/50 hover:text-primary',
        default => 'bg-primary text-white',
    };
@endphp

@if($type === 'button')
    <button {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}>
        {{ $slot }}
    </button>
@else
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}>
        {{ $slot }}
    </a>
@endif
