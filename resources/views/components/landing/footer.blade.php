<footer class="border-t border-border/50 bg-surface/30 pt-16 pb-8">
    <div class="container-landing">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 lg:gap-12 mb-12">
            {{-- Brand --}}
            <div class="col-span-2 md:col-span-4 lg:col-span-1">
                <a href="{{ url('/') }}" class="flex items-center gap-3 mb-4">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-secondary">
                        <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                        </svg>
                    </div>
                    <span class="font-display text-lg font-bold">DevLaunch<span class="text-primary">AI</span></span>
                </a>
                <p class="text-sm text-muted leading-relaxed mb-6">
                    Build. Showcase. Sell. Grow. The all-in-one platform for developer success.
                </p>
                <div class="flex items-center gap-3">
                    @php
                        $socialLinks = [
                            'github' => 'https://github.com',
                            'twitter' => 'https://twitter.com',
                            'linkedin' => 'https://linkedin.com',
                            'youtube' => 'https://youtube.com',
                        ];
                    @endphp
                    @foreach($socialLinks as $social => $url)
                        <a
                            href="{{ $url }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex h-9 w-9 items-center justify-center rounded-lg glass text-muted hover:text-primary transition-colors"
                            aria-label="{{ ucfirst($social) }}"
                            title="Visit our {{ ucfirst($social) }}"
                        >
                            <i data-lucide="{{ $social }}" class="h-4 w-4"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Links --}}
            @foreach([
                'Product' => [
                    ['label' => 'Features', 'href' => '#features', 'anchor' => true],
                    ['label' => 'Marketplace', 'href' => auth()->check() ? route('dashboard.marketplace') : '#marketplace', 'anchor' => !auth()->check()],
                    ['label' => 'Pricing', 'href' => '#pricing', 'anchor' => true],
                ],
                'Resources' => [
                    ['label' => 'Documentation', 'href' => '#', 'disabled' => true],
                    ['label' => 'Tutorials', 'href' => '#', 'disabled' => true],
                    ['label' => 'API Reference', 'href' => '#', 'disabled' => true],
                    ['label' => 'Status', 'href' => '#', 'disabled' => true],
                ],
                'Community' => [
                    ['label' => 'Community', 'href' => auth()->check() ? route('dashboard.community') : '#community', 'anchor' => !auth()->check()],
                    ['label' => 'Discord', 'href' => '#', 'disabled' => true],
                    ['label' => 'Forum', 'href' => '#', 'disabled' => true],
                    ['label' => 'Events', 'href' => '#', 'disabled' => true],
                ],
                'Company' => [
                    ['label' => 'About', 'href' => '#', 'disabled' => true],
                    ['label' => 'Careers', 'href' => '#', 'disabled' => true],
                    ['label' => 'Press', 'href' => '#', 'disabled' => true],
                    ['label' => 'Contact', 'href' => '#', 'disabled' => true],
                ],
            ] as $column => $links)
                <div>
                    <h4 class="font-display font-semibold text-sm mb-4">{{ $column }}</h4>
                    <ul class="space-y-3">
                        @foreach($links as $link)
                            <li>
                                @if(isset($link['disabled']) && $link['disabled'])
                                    <span class="text-sm text-muted/50 cursor-not-allowed">{{ $link['label'] }}</span>
                                @else
                                    <a href="{{ $link['href'] }}" class="text-sm text-muted hover:text-text transition-colors">{{ $link['label'] }}</a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="border-t border-border/50 pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
            <p class="text-sm text-muted">
                &copy; {{ date('Y') }} DevLaunch AI. Built for Developers.
            </p>
            <div class="flex items-center gap-6 text-sm text-muted">
                <span class="cursor-not-allowed opacity-50">Privacy Policy</span>
                <span class="cursor-not-allowed opacity-50">Terms of Service</span>
                <span class="cursor-not-allowed opacity-50">Cookies</span>
            </div>
        </div>
    </div>
</footer>
