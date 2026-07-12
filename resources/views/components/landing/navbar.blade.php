<nav
    id="navbar"
    x-data="{ mobileOpen: false }"
    class="fixed top-0 left-0 right-0 z-50 py-5 transition-all duration-300"
    role="navigation"
    aria-label="Main navigation"
>
    <div class="container-landing">
        <div class="flex items-center justify-between gap-6">
            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 group" aria-label="DevLaunch AI Home">
                <div class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-secondary shadow-lg shadow-primary/30 transition-transform group-hover:scale-105">
                    <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                    </svg>
                </div>
                <span class="font-display text-xl font-bold tracking-tight">
                    DevLaunch<span class="text-primary">AI</span>
                </span>
            </a>

            {{-- Desktop Nav --}}
            <div class="hidden lg:flex items-center gap-1">
                <a href="#hero" class="px-4 py-2 text-sm text-muted hover:text-text rounded-xl transition-colors duration-200 hover:bg-surface/50">Home</a>
                <a href="#features" class="px-4 py-2 text-sm text-muted hover:text-text rounded-xl transition-colors duration-200 hover:bg-surface/50">Features</a>
                <a href="#marketplace" onclick="scrollToSection('marketplace')" class="px-4 py-2 text-sm text-muted hover:text-text rounded-xl transition-colors duration-200 hover:bg-surface/50">Marketplace</a>
                <a href="#community" class="px-4 py-2 text-sm text-muted hover:text-text rounded-xl transition-colors duration-200 hover:bg-surface/50">Community</a>
                <a href="#pricing" class="px-4 py-2 text-sm text-muted hover:text-text rounded-xl transition-colors duration-200 hover:bg-surface/50">Pricing</a>
                <a href="#blog" onclick="scrollToSection('blog')" class="px-4 py-2 text-sm text-muted hover:text-text rounded-xl transition-colors duration-200 hover:bg-surface/50">Blog</a>
            </div>

            {{-- Right Actions --}}
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    onclick="toggleTheme()"
                    class="flex h-10 w-10 items-center justify-center rounded-xl glass text-muted hover:text-text transition-colors"
                    aria-label="Toggle dark mode"
                >
                    <i data-lucide="sun" class="h-5 w-5 hidden dark:block"></i>
                    <i data-lucide="moon" class="h-5 w-5 block dark:hidden"></i>
                </button>

                @auth
                    <x-landing.button variant="ghost" href="{{ route('dashboard.index') }}" size="sm" class="hidden sm:inline-flex">
                        Dashboard
                    </x-landing.button>

                    <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center gap-2 font-medium rounded-2xl transition-all duration-300 px-6 py-3 text-sm glass text-text hover:bg-surface/80 border border-border/60 hover:border-primary/30">
                            Logout
                        </button>
                    </form>
                @else
                    <x-landing.button variant="ghost" href="{{ route('login') }}" size="sm" class="hidden sm:inline-flex">
                        Log in
                    </x-landing.button>

                    <x-landing.button variant="primary" href="{{ route('register') }}" size="sm" class="hidden sm:inline-flex">
                        Get Started
                    </x-landing.button>
                @endauth

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="flex lg:hidden h-10 w-10 items-center justify-center rounded-xl glass text-muted hover:text-text"
                    :aria-expanded="mobileOpen"
                    aria-label="Toggle menu"
                >
                    <i data-lucide="menu" class="h-5 w-5" x-show="!mobileOpen"></i>
                    <i data-lucide="x" class="h-5 w-5" x-show="mobileOpen" x-cloak></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden mt-4 glass rounded-2xl p-4"
            x-cloak
        >
            <div class="flex flex-col gap-1">
                <a href="#hero" @click="mobileOpen = false" class="px-4 py-3 text-sm text-muted hover:text-text rounded-xl transition-colors hover:bg-surface/50">Home</a>
                <a href="#features" @click="mobileOpen = false" class="px-4 py-3 text-sm text-muted hover:text-text rounded-xl transition-colors hover:bg-surface/50">Features</a>
                <a href="#marketplace" @click="mobileOpen = false; scrollToSection('marketplace')" class="px-4 py-3 text-sm text-muted hover:text-text rounded-xl transition-colors hover:bg-surface/50">Marketplace</a>
                <a href="#community" @click="mobileOpen = false" class="px-4 py-3 text-sm text-muted hover:text-text rounded-xl transition-colors hover:bg-surface/50">Community</a>
                <a href="#pricing" @click="mobileOpen = false" class="px-4 py-3 text-sm text-muted hover:text-text rounded-xl transition-colors hover:bg-surface/50">Pricing</a>
                <a href="#blog" @click="mobileOpen = false; scrollToSection('blog')" class="px-4 py-3 text-sm text-muted hover:text-text rounded-xl transition-colors hover:bg-surface/50">Blog</a>
                <div class="mt-2 flex flex-col gap-2 border-t border-border/50 pt-4">
                    @auth
                        <x-landing.button variant="ghost" href="{{ route('dashboard.index') }}" class="w-full">Dashboard</x-landing.button>
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 font-medium rounded-2xl transition-all duration-300 px-6 py-3 text-sm glass text-text hover:bg-surface/80 border border-border/60 hover:border-primary/30">
                                Logout
                            </button>
                        </form>
                    @else
                        <x-landing.button variant="ghost" href="{{ route('login') }}" class="w-full">Log in</x-landing.button>
                        <x-landing.button variant="primary" href="{{ route('register') }}" class="w-full">Get Started</x-landing.button>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    [x-cloak] { display: none !important; }
</style>
