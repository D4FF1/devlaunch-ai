<div x-data="{ searchOpen: false, notificationsOpen: false, profileOpen: false }" class="flex items-center justify-between gap-2 sm:gap-4 px-4 sm:px-6 py-3">
    {{-- Left: Mobile Menu Toggle + Breadcrumb --}}
    <div class="flex items-center gap-3 sm:gap-4 flex-1 min-w-0">
        <button
            @click="$dispatch('toggle-sidebar')"
            class="lg:hidden flex h-10 w-10 items-center justify-center rounded-xl text-muted hover:text-text hover:bg-surface/50 transition-colors flex-shrink-0"
            aria-label="Toggle sidebar"
        >
            <i data-lucide="menu" class="h-5 w-5"></i>
        </button>

        <div class="hidden sm:block flex-1 min-w-0">
            <x-dashboard.breadcrumb />
        </div>
    </div>

    {{-- Center: Search --}}
    <div class="hidden md:flex flex-1 max-w-xl mx-2 sm:mx-4">
        <x-dashboard.search />
    </div>

    {{-- Right: Actions --}}
    <div class="flex items-center gap-1.5 sm:gap-2 flex-shrink-0">
        {{-- Mobile Search Toggle --}}
        <button
            @click="searchOpen = !searchOpen"
            class="md:hidden flex h-10 w-10 items-center justify-center rounded-xl text-muted hover:text-text hover:bg-surface/50 transition-colors"
            aria-label="Search"
        >
            <i data-lucide="search" class="h-5 w-5"></i>
        </button>

        {{-- Theme Toggle --}}
        <button
            type="button"
            onclick="toggleTheme()"
            class="flex h-10 w-10 items-center justify-center rounded-xl text-muted hover:text-text hover:bg-surface/50 transition-colors"
            aria-label="Toggle dark mode"
        >
            <i data-lucide="sun" class="h-5 w-5 hidden dark:block"></i>
            <i data-lucide="moon" class="h-5 w-5 block dark:hidden"></i>
        </button>

        {{-- Notifications --}}
        <div class="relative" x-data="{ notificationsOpen: false }">
            <button
                @click="notificationsOpen = !notificationsOpen; profileOpen = false"
                @click.outside="notificationsOpen = false"
                class="relative flex h-10 w-10 items-center justify-center rounded-xl text-muted hover:text-text hover:bg-surface/50 transition-colors"
                aria-label="Notifications"
            >
                <i data-lucide="bell" class="h-5 w-5"></i>
                <span class="absolute top-2 right-2 h-2 w-2 rounded-full bg-error"></span>
            </button>

            <x-dashboard.notification-panel :open="false" />
        </div>

        {{-- Messages --}}
        <a href="{{ route('dashboard.messages') }}" class="relative flex h-10 w-10 items-center justify-center rounded-xl text-muted hover:text-text hover:bg-surface/50 transition-colors" aria-label="Messages">
            <i data-lucide="message-circle" class="h-5 w-5"></i>
            <span class="absolute top-2 right-2 h-2 w-2 rounded-full bg-error"></span>
        </a>

        {{-- Profile Dropdown --}}
        <div class="relative" x-data="{ profileOpen: false }">
            <button
                @click="profileOpen = !profileOpen; notificationsOpen = false"
                @click.outside="profileOpen = false"
                class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-secondary text-white shadow-lg shadow-primary/30 hover:scale-105 transition-transform overflow-hidden"
                aria-label="Profile menu"
                title="{{ auth()->user()->name }}"
            >
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover" />
                @else
                    <span class="text-sm font-semibold">
                        {{ substr(auth()->user()->name, 0, 1) }}{{ substr(explode(' ', auth()->user()->name)[1] ?? '', 0, 1) }}
                    </span>
                @endif
            </button>

            <x-dashboard.profile-dropdown :open="false" />
        </div>
    </div>

    {{-- Mobile Search Overlay --}}
    <div
        x-show="searchOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="absolute top-full left-0 right-0 md:hidden p-4 glass-strong border-b border-border/50 z-50"
        x-cloak
    >
        <x-dashboard.search />
    </div>
</div>
