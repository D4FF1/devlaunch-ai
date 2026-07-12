<section class="section-padding relative overflow-hidden">
    <div class="container-landing">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-block text-sm font-medium text-primary mb-4" data-aos="fade-up">How It Works</span>
            <h2 class="font-display text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
                Your journey from code to career
            </h2>
            <p class="text-muted text-lg" data-aos="fade-up" data-aos-delay="200">
                Four simple steps to launch your developer brand and start earning from your expertise.
            </p>
        </div>

        <div class="max-w-3xl mx-auto">
            @foreach([
                ['icon' => 'rocket', 'title' => 'Build', 'description' => 'Create your professional portfolio, upload projects, and set up your developer profile in minutes with our intuitive builder.'],
                ['icon' => 'upload', 'title' => 'Publish', 'description' => 'Share your work with the world. Publish blog posts, list templates, and showcase your open-source contributions.'],
                ['icon' => 'dollar-sign', 'title' => 'Sell', 'description' => 'Monetize your skills through the AI prompt marketplace, template store, and premium content offerings.'],
                ['icon' => 'trending-up', 'title' => 'Grow', 'description' => 'Track analytics, engage with the community, and scale your personal brand with data-driven insights.'],
            ] as $index => $step)
                <div class="relative" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="flex gap-6 items-start">
                        {{-- Icon --}}
                        <div class="relative shrink-0">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-primary/20 to-secondary/20 text-primary border border-primary/20">
                                <i data-lucide="{{ $step['icon'] }}" class="h-6 w-6"></i>
                            </div>
                            @if($index < 3)
                                <div class="absolute top-16 left-1/2 -translate-x-1/2 flex flex-col items-center py-2">
                                    <div class="w-px h-8 bg-gradient-to-b from-primary/50 to-secondary/30"></div>
                                    <svg class="h-4 w-4 text-primary/50 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 5v14M5 12l7 7 7-7"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Content --}}
                        <div class="glass rounded-2xl p-6 flex-1 mb-6 card-lift glow-hover">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-xs font-medium text-primary bg-primary/10 px-2 py-0.5 rounded-full">Step {{ $index + 1 }}</span>
                                <h3 class="font-display text-xl font-semibold">{{ $step['title'] }}</h3>
                            </div>
                            <p class="text-muted text-sm leading-relaxed">{{ $step['description'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
