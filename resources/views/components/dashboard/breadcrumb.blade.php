@props([
    'items' => null,
])

@php
    if (!$items) {
        $items = [
            ['label' => 'Dashboard', 'href' => route('dashboard.index')],
        ];
        
        $currentRoute = request()->route();
        if ($currentRoute && $currentRoute->getName() !== 'dashboard.index') {
            $routeName = $currentRoute->getName();
            $segments = explode('.', $routeName);
            if (count($segments) > 1) {
                $label = ucfirst(end($segments));
                $items[] = ['label' => $label, 'href' => ''];
            }
        }
    }
@endphp

<nav aria-label="Breadcrumb" class="flex items-center gap-2 text-sm">
    @foreach($items as $index => $item)
        @if($index > 0)
            <i data-lucide="chevron-right" class="h-4 w-4 text-muted"></i>
        @endif
        
        @if(empty($item['href']) || $index === count($items) - 1)
            <span class="font-medium text-text">{{ $item['label'] }}</span>
        @else
            <a href="{{ $item['href'] }}" class="text-muted hover:text-text transition-colors">
                {{ $item['label'] }}
            </a>
        @endif
    @endforeach
</nav>
