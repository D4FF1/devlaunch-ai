@props([
    'icon' => 'inbox',
    'title' => 'No items found',
    'description' => 'Get started by creating your first item.',
    'actionText' => null,
    'actionUrl' => null,
])

<div class="flex flex-col items-center justify-center py-12 px-6 text-center">
    <div class="h-20 w-20 rounded-2xl bg-surface/50 border border-border/50 flex items-center justify-center mb-6">
        <i data-lucide="{{ $icon }}" class="h-10 w-10 text-muted"></i>
    </div>
    
    <h3 class="text-lg font-semibold text-text mb-2">{{ $title }}</h3>
    <p class="text-sm text-muted max-w-sm mb-6">{{ $description }}</p>
    
    @if($actionText && $actionUrl)
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] transition-all">
            {{ $actionText }}
            <i data-lucide="arrow-right" class="h-4 w-4"></i>
        </a>
    @endif
</div>
