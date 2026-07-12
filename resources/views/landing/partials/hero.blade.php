<section id="hero" class="relative min-h-screen flex items-center aurora-bg overflow-hidden pt-24 pb-16">
    {{-- Background elements --}}
    <div class="absolute inset-0 grid-pattern pointer-events-none"></div>
    <div class="parallax-layer absolute top-1/4 -left-32 h-96 w-96 rounded-full bg-primary/20 blur-[120px] animate-pulse-glow pointer-events-none"></div>
    <div class="parallax-layer absolute bottom-1/4 -right-32 h-80 w-80 rounded-full bg-secondary/15 blur-[100px] animate-pulse-glow pointer-events-none"></div>
    <div class="parallax-layer absolute top-1/2 left-1/2 -translate-x-1/2 h-64 w-64 rounded-full bg-accent/10 blur-[80px] pointer-events-none"></div>

    <div class="container-landing relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            {{-- Left Content --}}
            <div class="max-w-xl">
                <div
                    class="inline-flex items-center gap-2 rounded-full glass px-4 py-2 text-sm text-muted mb-8"
                    data-aos="fade-up"
                >
                    <span class="text-accent">✨</span>
                    Trusted by developers worldwide
                </div>

                <h1
                    class="font-display text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold leading-[1.1] tracking-tight mb-6"
                    data-aos="fade-up"
                    data-aos-delay="100"
                >
                    Launch Your
                    <span class="text-gradient block mt-1">Developer Career</span>
                </h1>

                <p
                    class="text-lg text-muted leading-relaxed mb-10 max-w-md"
                    data-aos="fade-up"
                    data-aos-delay="200"
                >
                    Build stunning portfolios, showcase your projects, publish technical blogs, sell AI prompts and templates — all from one powerful platform designed for developers.
                </p>

                <div
                    class="flex flex-col sm:flex-row gap-4"
                    data-aos="fade-up"
                    data-aos-delay="300"
                >
                    <x-landing.button
                        variant="primary"
                        :href="auth()->check() ? route('dashboard.index') : route('register')"
                        size="lg"
                    >
                        Get Started Free
                        <i data-lucide="arrow-right" class="h-5 w-5"></i>
                    </x-landing.button>
                    <x-landing.button variant="secondary" href="#preview" size="lg">
                        <i data-lucide="play" class="h-5 w-5"></i>
                        Watch Demo
                    </x-landing.button>
                </div>
            </div>

            {{-- Right: Dashboard Mockup --}}
            <div class="relative lg:pl-8" data-aos="fade-left" data-aos-delay="200">
                <div class="relative animate-float">
                    {{-- Main Dashboard Card --}}
                    <div class="glass-strong rounded-3xl p-6 shadow-2xl shadow-primary/10 border border-border/40">
                        {{-- Header --}}
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <p class="text-xs text-muted mb-1">Dashboard Overview</p>
                                <p class="font-display font-semibold">Welcome back, Alex</p>
                            </div>
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-primary/20 to-secondary/20">
                                <i data-lucide="layout-dashboard" class="h-5 w-5 text-primary"></i>
                            </div>
                        </div>

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-2 gap-3 mb-6">
                            @foreach([
                                ['label' => 'Projects', 'value' => '24', 'change' => '+3'],
                                ['label' => 'Followers', 'value' => '12.4K', 'change' => '+128'],
                                ['label' => 'Views', 'value' => '89.2K', 'change' => '+2.4K'],
                                ['label' => 'Revenue', 'value' => '$4,280', 'change' => '+18%'],
                            ] as $stat)
                                <div class="rounded-xl bg-surface/60 p-3 border border-border/30">
                                    <p class="text-xs text-muted mb-1">{{ $stat['label'] }}</p>
                                    <p class="font-display font-bold text-lg">{{ $stat['value'] }}</p>
                                    <p class="text-xs text-success">{{ $stat['change'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Chart --}}
                        <div class="rounded-xl bg-surface/40 p-4 border border-border/30 mb-4">
                            <p class="text-xs text-muted mb-3">Weekly Analytics</p>
                            <div class="h-[100px]">
                                <canvas id="heroAnalyticsChart"></canvas>
                            </div>
                        </div>

                        {{-- Activity --}}
                        <div class="space-y-2">
                            <p class="text-xs text-muted">Recent Activity</p>
                            @foreach([
                                ['text' => 'New sale: React Dashboard Template', 'time' => '2m ago'],
                                ['text' => 'Blog post published', 'time' => '1h ago'],
                            ] as $activity)
                                <div class="flex items-center justify-between text-xs rounded-lg bg-surface/30 px-3 py-2">
                                    <span class="text-muted truncate">{{ $activity['text'] }}</span>
                                    <span class="text-muted/60 shrink-0 ml-2">{{ $activity['time'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Floating Cards --}}
                    <div class="float-element absolute -top-4 -right-4 glass rounded-2xl p-4 shadow-xl border border-border/40 hidden sm:block">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-accent/20 flex items-center justify-center">
                                <i data-lucide="sparkles" class="h-4 w-4 text-accent"></i>
                            </div>
                            <div>
                                <p class="text-xs text-muted">Trending Prompt</p>
                                <p class="text-sm font-medium">Code Review AI</p>
                            </div>
                        </div>
                    </div>

                    <div class="float-element absolute -bottom-6 -left-6 glass rounded-2xl p-4 shadow-xl border border-border/40 hidden sm:block animate-float-delayed">
                        <div class="flex items-center gap-2">
                            <div class="h-2 w-2 rounded-full bg-success animate-pulse"></div>
                            <p class="text-sm font-medium">+$127 today</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
