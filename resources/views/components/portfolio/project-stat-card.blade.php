@props([
    'title' => '',
    'value' => '0',
    'icon' => 'activity',
    'color' => 'primary',
    'change' => null,
    'changeType' => 'positive',
])

@php
    $colors = [
        'primary' => 'from-primary to-secondary',
        'secondary' => 'from-secondary to-accent',
        'accent' => 'from-accent to-primary',
        'success' => 'from-success to-emerald-500',
        'warning' => 'from-yellow-500 to-orange-500',
        'danger' => 'from-red-500 to-rose-500',
    ];
    $gradient = $colors[$color] ?? $colors['primary'];
@endphp

<div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-4">
    <div class="flex items-center justify-between mb-3">
        <div class="h-10 w-10 rounded-lg bg-gradient-to-br {{ $gradient }} flex items-center justify-center text-white">
            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
        </div>
        @if($change)
            <span class="text-xs font-medium {{ $changeType === 'positive' ? 'text-success' : 'text-red-500' }}">
                {{ $changeType === 'positive' ? '+' : '' }}{{ $change }}
            </span>
        @endif
    </div>
    <p class="text-2xl font-bold text-text">{{ $value }}</p>
    <p class="text-sm text-muted">{{ $title }}</p>
</div>
