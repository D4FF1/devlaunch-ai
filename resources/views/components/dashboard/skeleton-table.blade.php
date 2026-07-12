@props([
    'rows' => 5,
    'columns' => 4,
])

<div class="rounded-2xl bg-surface/30 border border-border/30 overflow-hidden animate-pulse">
    <div class="grid grid-cols-{{ $columns }} gap-4 p-4 border-b border-border/30">
        @for($i = 0; $i < $columns; $i++)
            <div class="h-4 bg-surface/50 rounded-lg"></div>
        @endfor
    </div>
    
    @for($row = 0; $row < $rows; $row++)
        <div class="grid grid-cols-{{ $columns }} gap-4 p-4 {{ $row < $rows - 1 ? 'border-b border-border/30' : '' }}">
            @for($col = 0; $col < $columns; $col++)
                <div class="h-4 {{ $col === 0 ? 'w-3/4' : 'w-1/2' }} bg-surface/50 rounded-lg"></div>
            @endfor
        </div>
    @endfor
</div>
