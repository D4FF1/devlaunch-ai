@props([
    'technology' => null,
    'clickable' => false,
])

@if($clickable)
    <a href="{{ route('portfolio.search', ['technology' => $technology->slug]) }}" 
       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-full transition-all hover:scale-105"
       style="background-color: {{ $technology->badge_color ?? 'bg-primary/20' }}; color: {{ $technology->color ?? 'text-primary' }}">
        @if($technology->icon)
            <i data-lucide="{{ $technology->icon }}" class="h-3.5 w-3.5"></i>
        @endif
        {{ $technology->name }}
    </a>
@else
    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium rounded-full"
          style="background-color: {{ $technology->badge_color ?? 'bg-primary/20' }}; color: {{ $technology->color ?? 'text-primary' }}">
        @if($technology->icon)
            <i data-lucide="{{ $technology->icon }}" class="h-3.5 w-3.5"></i>
        @endif
        {{ $technology->name }}
    </span>
@endif
