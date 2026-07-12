@props([
    'title' => 'Ready to Launch Your Developer Journey?',
    'subtitle' => 'Join thousands of developers building their brand, selling their work, and growing their audience on DevLaunch AI.',
    'buttonText' => 'Start Free Today',
    'buttonHref' => null,
])

@php
    // If no href is provided, redirect based on auth state
    if ($buttonHref === null) {
        $buttonHref = auth()->check() ? route('dashboard.index') : route('register');
    }
@endphp

<section class="section-padding relative overflow-hidden">
    <div class="container-landing">
        <div class="relative rounded-3xl overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary via-secondary to-accent opacity-90"></div>
            <div class="absolute inset-0 grid-pattern opacity-20"></div>

            {{-- Decorative shapes --}}
            <div class="absolute -top-20 -right-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-accent/20 blur-3xl"></div>

            <div class="relative px-8 py-16 md:px-16 md:py-24 text-center" data-aos="fade-up">
                <h2 class="font-display text-3xl md:text-5xl font-bold text-white mb-6 max-w-2xl mx-auto leading-tight">
                    {{ $title }}
                </h2>
                <p class="text-white/80 text-lg mb-10 max-w-xl mx-auto">
                    {{ $subtitle }}
                </p>
                <x-landing.button
                    variant="secondary"
                    :href="$buttonHref"
                    size="lg"
                    class="!bg-white !text-primary hover:!bg-white/90 !border-0 shadow-xl"
                >
                    {{ $buttonText }}
                    <i data-lucide="arrow-right" class="h-5 w-5"></i>
                </x-landing.button>
            </div>
        </div>
    </div>
</section>
