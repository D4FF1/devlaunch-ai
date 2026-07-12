@props([
    'lines' => 3,
])

<div class="rounded-2xl bg-surface/30 border border-border/30 p-6 animate-pulse">
    <div class="flex items-start justify-between mb-4">
        <div class="h-6 w-32 bg-surface/50 rounded-lg"></div>
        <div class="h-10 w-10 bg-surface/50 rounded-xl"></div>
    </div>
    
    @for($i = 0; $i < $lines; $i++)
        <div class="h-4 {{ $i === 0 ? 'w-full' : ($i === 1 ? 'w-3/4' : 'w-1/2') }} bg-surface/50 rounded-lg mb-2"></div>
    @endfor
</div>
