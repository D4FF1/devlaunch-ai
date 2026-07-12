@props([
    'title' => '',
    'value' => '',
    'change' => null,
    'changeType' => 'positive',
    'icon' => 'trending-up',
    'color' => 'primary',
    'delay' => 0,
])

@php
    $colorClasses = match($color) {
        'primary' => 'from-primary/20 to-primary/10 text-primary',
        'secondary' => 'from-secondary/20 to-secondary/10 text-secondary',
        'accent' => 'from-accent/20 to-accent/10 text-accent',
        'success' => 'from-success/20 to-success/10 text-success',
        'warning' => 'from-warning/20 to-warning/10 text-warning',
        'error' => 'from-error/20 to-error/10 text-error',
        default => 'from-primary/20 to-primary/10 text-primary',
    };

    $iconBgClasses = match($color) {
        'primary' => 'bg-primary/20 text-primary',
        'secondary' => 'bg-secondary/20 text-secondary',
        'accent' => 'bg-accent/20 text-accent',
        'success' => 'bg-success/20 text-success',
        'warning' => 'bg-warning/20 text-warning',
        'error' => 'bg-error/20 text-error',
        default => 'bg-primary/20 text-primary',
    };
@endphp

<div
    data-aos="fade-up"
    data-aos-delay="{{ $delay }}"
    class="gradient-border rounded-2xl p-6 card-lift glow-hover bg-surface/50 backdrop-blur-sm"
>
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="text-sm text-muted mb-1">{{ $title }}</p>
            <p class="text-2xl font-bold text-text mb-2" data-counter="{{ preg_replace('/[^0-9]/', '', $value) }}">{{ $value }}</p>
            
            @if($change)
                <div class="flex items-center gap-1 text-sm">
                    @if($changeType === 'positive')
                        <i data-lucide="trending-up" class="h-4 w-4 text-success"></i>
                        <span class="text-success">{{ $change }}</span>
                    @else
                        <i data-lucide="trending-down" class="h-4 w-4 text-error"></i>
                        <span class="text-error">{{ $change }}</span>
                    @endif
                    <span class="text-muted/60">vs last month</span>
                </div>
            @endif
        </div>
        
        <div class="h-12 w-12 rounded-xl {{ $iconBgClasses }} flex items-center justify-center flex-shrink-0">
            <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
        </div>
    </div>
</div>
