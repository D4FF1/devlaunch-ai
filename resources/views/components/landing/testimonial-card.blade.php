@props([
    'name' => '',
    'role' => '',
    'avatar' => '',
    'quote' => '',
])

<div class="glass rounded-2xl p-6 md:p-8 card-lift min-w-[320px] md:min-w-[380px] shrink-0">
    <div class="flex gap-1 mb-4">
        @for($i = 0; $i < 5; $i++)
            <i data-lucide="star" class="h-4 w-4 text-warning fill-warning"></i>
        @endfor
    </div>
    <blockquote class="text-sm md:text-base text-muted leading-relaxed mb-6">
        "{{ $quote }}"
    </blockquote>
    <div class="flex items-center gap-4">
        <div class="h-12 w-12 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-semibold text-sm shrink-0">
            {{ $avatar }}
        </div>
        <div>
            <p class="font-medium text-sm">{{ $name }}</p>
            <p class="text-xs text-muted">{{ $role }}</p>
        </div>
    </div>
</div>
