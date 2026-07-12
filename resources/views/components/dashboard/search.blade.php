<div x-data="{ searchQuery: '' }" class="relative">
    <div class="relative">
        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted"></i>
        <input
            type="text"
            x-model="searchQuery"
            placeholder="Search projects, blogs, prompts..."
            class="w-full pl-10 pr-12 py-2.5 bg-surface/50 border border-border/50 rounded-xl text-sm text-text placeholder:text-muted focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all"
        >
        <div class="absolute right-3 top-1/2 -translate-y-1/2 flex items-center gap-1">
            <kbd class="hidden sm:inline-flex items-center gap-1 px-1.5 py-0.5 text-xs text-muted bg-surface/80 border border-border/50 rounded">
                <span>Ctrl</span>
                <span>K</span>
            </kbd>
        </div>
    </div>

    {{-- Search Results Dropdown --}}
    <div
        x-show="searchQuery.length > 0"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="absolute top-full left-0 right-0 mt-2 glass-strong rounded-2xl border border-border/50 shadow-2xl z-50 overflow-hidden"
        x-cloak
    >
        <div class="p-2">
            <p class="px-3 py-2 text-xs font-medium text-muted uppercase tracking-wider">Quick Results</p>
            
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-surface/50 transition-colors">
                <div class="h-8 w-8 rounded-lg bg-primary/20 flex items-center justify-center">
                    <i data-lucide="rocket" class="h-4 w-4 text-primary"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text">AI Dashboard Template</p>
                    <p class="text-xs text-muted">Project</p>
                </div>
            </a>

            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-surface/50 transition-colors">
                <div class="h-8 w-8 rounded-lg bg-secondary/20 flex items-center justify-center">
                    <i data-lucide="book-open" class="h-4 w-4 text-secondary"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text">Getting Started with AI</p>
                    <p class="text-xs text-muted">Blog Post</p>
                </div>
            </a>

            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-surface/50 transition-colors">
                <div class="h-8 w-8 rounded-lg bg-accent/20 flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="h-4 w-4 text-accent"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text">Premium UI Kit</p>
                    <p class="text-xs text-muted">Marketplace</p>
                </div>
            </a>
        </div>

        <div class="border-t border-border/30 p-2">
            <a href="#" class="flex items-center justify-center gap-2 px-3 py-2.5 text-sm text-primary hover:text-primary/80 transition-colors">
                View all results
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </a>
        </div>
    </div>
</div>
