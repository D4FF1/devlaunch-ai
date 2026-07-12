@props([
    'title' => '',
    'description' => null,
    'icon' => null,
    'variant' => 'default',
    'padding' => 'normal',
])

@php
    $variantClasses = match($variant) {
        'default' => 'gradient-border bg-surface/50 backdrop-blur-sm',
        'glass' => 'glass',
        'gradient' => 'bg-gradient-to-br from-primary/10 via-secondary/10 to-accent/10 border border-border/50',
        'bordered' => 'border border-border/50 bg-surface/30',
        default => 'gradient-border bg-surface/50 backdrop-blur-sm',
    };

    $paddingClasses = match($padding) {
        'tight' => 'p-4',
        'normal' => 'p-6',
        'loose' => 'p-8',
        default => 'p-6',
    };
@endphp

<div class="{{ $variantClasses }} {{ $paddingClasses }} rounded-2xl card-lift glow-hover">
    @if($title || $icon)
        <div class="flex items-start justify-between mb-4">
            @if($title)
                <h3 class="font-semibold text-text">{{ $title }}</h3>
            @endif
            
            @if($icon)
                <div class="h-10 w-10 rounded-xl bg-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                    <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
                </div>
            @endif
        </div>
    @endif

    @if($description)
        <p class="text-sm text-muted">{{ $description }}</p>
    @endif

    {{ $slot }}
</div>
