<div
    x-show="profileOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    class="absolute right-0 top-full mt-2 w-56 glass-strong rounded-2xl border border-border/50 shadow-2xl z-50 overflow-hidden"
    x-cloak
>
    <div class="p-4 border-b border-border/30">
        <div class="flex items-center gap-3">
            <div class="h-11 w-11 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-sm font-semibold overflow-hidden flex-shrink-0">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="h-full w-full object-cover" />
                @else
                    {{ substr(auth()->user()->name, 0, 1) }}{{ substr(explode(' ', auth()->user()->name)[1] ?? '', 0, 1) }}
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-text truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-muted truncate">{{ auth()->user()->email }}</p>
            </div>
        </div>
    </div>

    <div class="py-2">
        <a href="{{ route('dashboard.settings.profile') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-muted hover:text-text hover:bg-surface/50 transition-colors">
            <i data-lucide="user" class="h-4 w-4"></i>
            Profile
        </a>
        <a href="{{ route('dashboard.settings.index') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-muted hover:text-text hover:bg-surface/50 transition-colors">
            <i data-lucide="settings" class="h-4 w-4"></i>
            Settings
        </a>
        <a href="{{ route('dashboard.settings.billing') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-muted hover:text-text hover:bg-surface/50 transition-colors">
            <i data-lucide="credit-card" class="h-4 w-4"></i>
            Billing
        </a>
        <a href="{{ route('dashboard.settings.appearance') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-muted hover:text-text hover:bg-surface/50 transition-colors">
            <i data-lucide="palette" class="h-4 w-4"></i>
            Appearance
        </a>
        <a href="{{ route('dashboard.support') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-muted hover:text-text hover:bg-surface/50 transition-colors">
            <i data-lucide="help-circle" class="h-4 w-4"></i>
            Help
        </a>
    </div>

    <div class="border-t border-border/30 py-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-error hover:bg-error/10 transition-colors">
                <i data-lucide="log-out" class="h-4 w-4"></i>
                Logout
            </button>
        </form>
    </div>
</div>
