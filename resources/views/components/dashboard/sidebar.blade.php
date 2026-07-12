@props([
    'collapsed' => false,
])

<div x-data="{ collapsed: {{ $collapsed ? 'true' : 'false' }}, expandedMenus: {} }" class="h-full flex flex-col bg-surface/50 backdrop-blur-xl border-r border-border/50">
    {{-- Logo Section --}}
    <div class="flex items-center justify-between px-4 sm:px-6 py-4 sm:py-5 border-b border-border/30">
        <a href="{{ route('dashboard.index') }}" class="flex items-center gap-3 group min-w-0">
            <div class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-secondary shadow-lg shadow-primary/30 transition-transform group-hover:scale-105 flex-shrink-0">
                <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                </svg>
            </div>
            <span x-show="!collapsed" x-transition class="font-display text-lg font-bold tracking-tight whitespace-nowrap">
                DevLaunch<span class="text-primary">AI</span>
            </span>
        </a>
        <button
            @click="collapsed = !collapsed"
            class="hidden lg:flex h-8 w-8 items-center justify-center rounded-lg text-muted hover:text-text hover:bg-surface/50 transition-colors flex-shrink-0"
            aria-label="Toggle sidebar"
        >
            <i data-lucide="chevron-down" class="h-4 w-4 transition-transform" :class="collapsed ? '-rotate-90' : ''"></i>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1" aria-label="Sidebar navigation">
        {{-- Dashboard --}}
        <a href="{{ route('dashboard.index') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.index') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <i data-lucide="layout-dashboard" class="h-5 w-5 flex-shrink-0"></i>
            <span x-show="!collapsed" x-transition class="truncate">Dashboard</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.index') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Portfolio --}}
        <a href="{{ route('dashboard.portfolio') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.portfolio*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <i data-lucide="palette" class="h-5 w-5 flex-shrink-0"></i>
            <span x-show="!collapsed" x-transition class="truncate">Portfolio</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.portfolio*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Projects --}}
        <a href="{{ route('dashboard.projects.index') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.projects*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <i data-lucide="rocket" class="h-5 w-5 flex-shrink-0"></i>
            <span x-show="!collapsed" x-transition class="truncate">Projects</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.projects*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Blog --}}
        <a href="{{ route('dashboard.blog') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.blog*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <i data-lucide="book-open" class="h-5 w-5 flex-shrink-0"></i>
            <span x-show="!collapsed" x-transition class="truncate">Blog</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.blog*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Marketplace --}}
        <a href="{{ route('dashboard.marketplace') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.marketplace*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <i data-lucide="shopping-bag" class="h-5 w-5 flex-shrink-0"></i>
            <span x-show="!collapsed" x-transition class="truncate">Marketplace</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.marketplace*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Community --}}
        <a href="{{ route('dashboard.community') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.community*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <i data-lucide="users" class="h-5 w-5 flex-shrink-0"></i>
            <span x-show="!collapsed" x-transition class="truncate">Community</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.community*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Messages --}}
        <a href="{{ route('dashboard.messages') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.messages*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <div class="relative">
                <i data-lucide="message-circle" class="h-5 w-5 flex-shrink-0"></i>
                <span class="absolute -top-1 -right-1 h-2 w-2 rounded-full bg-error"></span>
            </div>
            <span x-show="!collapsed" x-transition class="truncate">Messages</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.messages*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Notifications --}}
        <a href="{{ route('dashboard.notifications') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.notifications*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <div class="relative">
                <i data-lucide="bell" class="h-5 w-5 flex-shrink-0"></i>
                <span class="absolute -top-1 -right-1 h-2 w-2 rounded-full bg-error"></span>
            </div>
            <span x-show="!collapsed" x-transition class="truncate">Notifications</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.notifications*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        {{-- Analytics --}}
        <a href="{{ route('dashboard.analytics') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.analytics*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
            <i data-lucide="bar-chart-3" class="h-5 w-5 flex-shrink-0"></i>
            <span x-show="!collapsed" x-transition class="truncate">Analytics</span>
            <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.analytics*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
        </a>

        <div class="pt-4 border-t border-border/30 mt-4">
            {{-- Settings --}}
            <a href="{{ route('dashboard.settings.index') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.settings*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
                <i data-lucide="settings" class="h-5 w-5 flex-shrink-0"></i>
                <span x-show="!collapsed" x-transition class="truncate">Settings</span>
                <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.settings*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
            </a>

            {{-- Support --}}
            <a href="{{ route('dashboard.support') }}" class="sidebar-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->routeIs('dashboard.support*') ? 'bg-primary/10 text-primary' : 'text-muted hover:text-text hover:bg-surface/50' }}">
                <i data-lucide="help-circle" class="h-5 w-5 flex-shrink-0"></i>
                <span x-show="!collapsed" x-transition class="truncate">Support</span>
                <div class="ml-auto h-2 w-2 rounded-full {{ request()->routeIs('dashboard.support*') ? 'bg-primary' : 'opacity-0 group-hover:opacity-100 bg-muted' }}"></div>
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-link group w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 text-muted hover:text-error hover:bg-error/10">
                    <i data-lucide="log-out" class="h-5 w-5 flex-shrink-0"></i>
                    <span x-show="!collapsed" x-transition class="truncate">Logout</span>
                </button>
            </form>
        </div>
    </nav>

    {{-- User Profile (Bottom) --}}
    <div class="border-t border-border/30 p-3 sm:p-4">
        <a href="{{ route('dashboard.settings.profile') }}" class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-surface/50 transition-colors">
            <div class="h-9 w-9 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-sm font-semibold overflow-hidden flex-shrink-0">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover" />
                @else
                    {{ substr(auth()->user()->name, 0, 1) }}{{ substr(explode(' ', auth()->user()->name)[1] ?? '', 0, 1) }}
                @endif
            </div>
            <div x-show="!collapsed" x-transition class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-muted truncate">@{{ auth()->user()->username ?? auth()->user()->id }}</p>
            </div>
            <i data-lucide="chevron-right" x-show="!collapsed" class="h-4 w-4 text-muted flex-shrink-0"></i>
        </a>
    </div>
</div>
