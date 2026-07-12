<section id="preview" class="section-padding bg-surface/20 relative overflow-hidden">
    <div class="absolute inset-0 grid-pattern opacity-30 pointer-events-none"></div>

    <div class="container-landing relative">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block text-sm font-medium text-primary mb-4" data-aos="fade-up">Platform Preview</span>
            <h2 class="font-display text-3xl md:text-5xl font-bold mb-6" data-aos="fade-up" data-aos-delay="100">
                See DevLaunch AI in action
            </h2>
            <p class="text-muted text-lg" data-aos="fade-up" data-aos-delay="200">
                Explore the platform through an interactive preview of our core features.
            </p>
        </div>

        <div
            x-data="{ activeTab: 'portfolio' }"
            class="max-w-5xl mx-auto"
            data-aos="fade-up"
            data-aos-delay="300"
        >
            {{-- Browser Chrome --}}
            <div class="glass-strong rounded-3xl overflow-hidden shadow-2xl shadow-primary/5 border border-border/40">
                {{-- Browser Header --}}
                <div class="flex items-center gap-3 px-5 py-4 border-b border-border/40 bg-surface/60">
                    <div class="flex gap-2">
                        <div class="h-3 w-3 rounded-full bg-error/80"></div>
                        <div class="h-3 w-3 rounded-full bg-warning/80"></div>
                        <div class="h-3 w-3 rounded-full bg-success/80"></div>
                    </div>
                    <div class="flex-1 flex justify-center">
                        <div class="flex items-center gap-2 rounded-lg bg-surface/80 px-4 py-1.5 text-xs text-muted max-w-md w-full">
                            <i data-lucide="globe" class="h-3 w-3"></i>
                            <span>devlaunch.ai/<span x-text="activeTab"></span></span>
                        </div>
                    </div>
                </div>

                {{-- Tabs --}}
                <div class="flex gap-1 p-2 border-b border-border/30 bg-surface/30 overflow-x-auto">
                    @foreach(['portfolio' => 'Portfolio', 'marketplace' => 'Marketplace', 'blog' => 'Blog', 'analytics' => 'Analytics'] as $key => $label)
                        <button
                            type="button"
                            @click="activeTab = '{{ $key }}'; if ('{{ $key }}' === 'analytics') { $nextTick(() => window.initPreviewChart?.()) }"
                            :class="activeTab === '{{ $key }}' ? 'bg-primary/20 text-primary border-primary/30' : 'text-muted hover:text-text hover:bg-surface/50 border-transparent'"
                            class="px-4 py-2 text-sm font-medium rounded-xl border transition-all duration-300 whitespace-nowrap"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                {{-- Tab Content --}}
                <div class="p-6 md:p-8 min-h-[400px]">
                    {{-- Portfolio Tab --}}
                    <div x-show="activeTab === 'portfolio'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="grid md:grid-cols-3 gap-4">
                            @foreach([
                                ['title' => 'E-Commerce API', 'tech' => 'Laravel · Redis', 'color' => 'from-primary/20 to-secondary/20'],
                                ['title' => 'AI Chat Widget', 'tech' => 'React · OpenAI', 'color' => 'from-accent/20 to-primary/20'],
                                ['title' => 'Dev Dashboard', 'tech' => 'Vue · Tailwind', 'color' => 'from-secondary/20 to-accent/20'],
                            ] as $project)
                                <div class="rounded-2xl bg-gradient-to-br {{ $project['color'] }} p-5 border border-border/30 card-lift">
                                    <div class="h-32 rounded-xl bg-surface/40 mb-4 flex items-center justify-center">
                                        <i data-lucide="code-2" class="h-8 w-8 text-muted"></i>
                                    </div>
                                    <h4 class="font-display font-semibold mb-1">{{ $project['title'] }}</h4>
                                    <p class="text-xs text-muted">{{ $project['tech'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Marketplace Tab --}}
                    <div id="marketplace" x-show="activeTab === 'marketplace'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="space-y-3">
                            @foreach([
                                ['name' => 'Full-Stack Code Review Prompt', 'price' => '$12.99', 'sales' => '847 sales', 'rating' => '4.9'],
                                ['name' => 'React Component Generator', 'price' => '$8.99', 'sales' => '1.2K sales', 'rating' => '4.8'],
                                ['name' => 'API Documentation Writer', 'price' => '$15.99', 'sales' => '523 sales', 'rating' => '5.0'],
                            ] as $prompt)
                                <div class="flex items-center justify-between gap-4 rounded-xl glass p-4 card-lift">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-10 rounded-lg bg-primary/20 flex items-center justify-center shrink-0">
                                            <i data-lucide="sparkles" class="h-5 w-5 text-primary"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-sm">{{ $prompt['name'] }}</p>
                                            <p class="text-xs text-muted">{{ $prompt['sales'] }} · {{ $prompt['rating'] }} ★</p>
                                        </div>
                                    </div>
                                    <span class="font-display font-bold text-primary shrink-0">{{ $prompt['price'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Blog Tab --}}
                    <div id="blog" x-show="activeTab === 'blog'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="grid md:grid-cols-2 gap-4">
                            @foreach([
                                ['title' => 'Building Scalable APIs with Laravel 12', 'date' => 'Mar 15, 2026', 'read' => '8 min read'],
                                ['title' => 'The Future of AI-Assisted Development', 'date' => 'Mar 10, 2026', 'read' => '12 min read'],
                            ] as $post)
                                <article class="rounded-2xl glass p-5 card-lift">
                                    <div class="h-28 rounded-xl bg-gradient-to-br from-primary/10 to-secondary/10 mb-4"></div>
                                    <h4 class="font-display font-semibold mb-2">{{ $post['title'] }}</h4>
                                    <p class="text-xs text-muted">{{ $post['date'] }} · {{ $post['read'] }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    {{-- Analytics Tab --}}
                    <div x-show="activeTab === 'analytics'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="grid md:grid-cols-4 gap-4 mb-6">
                            @foreach([
                                ['label' => 'Total Views', 'value' => '124.5K'],
                                ['label' => 'Unique Visitors', 'value' => '38.2K'],
                                ['label' => 'Conversion', 'value' => '4.8%'],
                                ['label' => 'Revenue', 'value' => '$8,420'],
                            ] as $metric)
                                <div class="rounded-xl glass p-4 text-center">
                                    <p class="text-xs text-muted mb-1">{{ $metric['label'] }}</p>
                                    <p class="font-display text-xl font-bold">{{ $metric['value'] }}</p>
                                </div>
                            @endforeach
                        </div>
                        <div class="rounded-xl glass p-4 h-[200px]">
                            <canvas id="previewAnalyticsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
