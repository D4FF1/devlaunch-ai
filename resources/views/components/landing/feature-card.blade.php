@props([
    'icon' => 'sparkles',
    'title' => '',
    'description' => '',
    'delay' => 0,
])

<div
    data-aos="fade-up"
    data-aos-delay="{{ $delay }}"
    class="group gradient-border rounded-2xl p-6 card-lift glow-hover bg-surface/50 backdrop-blur-sm"
>
    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-primary/20 to-secondary/20 text-primary transition-transform duration-300 group-hover:scale-110">
        <i data-lucide="{{ $icon }}" class="h-6 w-6"></i>
    </div>
    <h3 class="font-display text-lg font-semibold mb-2">{{ $title }}</h3>
    <p class="text-sm text-muted leading-relaxed">{{ $description }}</p>
</div>
