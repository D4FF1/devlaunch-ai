@props([
    'name' => '',
    'price' => '',
    'period' => '/month',
    'description' => '',
    'features' => [],
    'highlighted' => false,
    'cta' => 'Get Started',
])

<div @class([
    'relative rounded-3xl p-8 card-lift transition-all duration-300',
    'gradient-border bg-surface/80 shadow-2xl shadow-primary/10 scale-[1.02]' => $highlighted,
    'glass' => !$highlighted,
])>
    @if($highlighted)
        <div class="absolute -top-4 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-r from-primary to-secondary px-4 py-1 text-xs font-semibold text-white shadow-lg">
            Most Popular
        </div>
    @endif

    <div class="mb-6">
        <h3 class="font-display text-xl font-semibold mb-1">{{ $name }}</h3>
        <p class="text-sm text-muted">{{ $description }}</p>
    </div>

    <div class="mb-8">
        <span class="font-display text-4xl font-bold">{{ $price }}</span>
        @if($price !== 'Custom')
            <span class="text-muted text-sm">{{ $period }}</span>
        @endif
    </div>

    <ul class="space-y-3 mb-8">
        @foreach($features as $feature)
            <li class="flex items-start gap-3 text-sm">
                <i data-lucide="check" class="h-4 w-4 text-success mt-0.5 shrink-0"></i>
                <span class="text-muted">{{ $feature }}</span>
            </li>
        @endforeach
    </ul>

    <x-landing.button
        :variant="$highlighted ? 'primary' : 'secondary'"
        :href="auth()->check() ? route('dashboard.settings.billing') : route('register')"
        class="w-full"
    >
        {{ $cta }}
    </x-landing.button>
</div>
