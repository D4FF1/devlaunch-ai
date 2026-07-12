<div
    x-show="notificationsOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    class="absolute right-0 top-full mt-2 w-80 glass-strong rounded-2xl border border-border/50 shadow-2xl z-50"
    x-cloak
>
    <div class="p-4 border-b border-border/30 flex items-center justify-between">
        <h3 class="font-semibold text-text">Notifications</h3>
        <button class="text-xs text-primary hover:text-primary/80 transition-colors">Mark all read</button>
    </div>
    
    <div class="max-h-80 overflow-y-auto">
        {{-- Notification Item 1 --}}
        <div class="p-4 border-b border-border/20 hover:bg-surface/30 transition-colors cursor-pointer">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                    AS
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text">Alex Smith</p>
                    <p class="text-xs text-muted mt-0.5 line-clamp-2">Liked your project "AI Dashboard Template"</p>
                    <p class="text-xs text-muted/60 mt-1">2 minutes ago</p>
                </div>
                <div class="h-2 w-2 rounded-full bg-primary flex-shrink-0 mt-2"></div>
            </div>
        </div>

        {{-- Notification Item 2 --}}
        <div class="p-4 border-b border-border/20 hover:bg-surface/30 transition-colors cursor-pointer">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-secondary to-accent flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                    MJ
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text">Maria Johnson</p>
                    <p class="text-xs text-muted mt-0.5 line-clamp-2">Commented on your blog post</p>
                    <p class="text-xs text-muted/60 mt-1">15 minutes ago</p>
                </div>
                <div class="h-2 w-2 rounded-full bg-primary flex-shrink-0 mt-2"></div>
            </div>
        </div>

        {{-- Notification Item 3 --}}
        <div class="p-4 border-b border-border/20 hover:bg-surface/30 transition-colors cursor-pointer">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-accent to-primary flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                    DW
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text">David Wilson</p>
                    <p class="text-xs text-muted mt-0.5 line-clamp-2">Started following you</p>
                    <p class="text-xs text-muted/60 mt-1">1 hour ago</p>
                </div>
                <div class="h-2 w-2 rounded-full bg-primary flex-shrink-0 mt-2"></div>
            </div>
        </div>

        {{-- Notification Item 4 --}}
        <div class="p-4 hover:bg-surface/30 transition-colors cursor-pointer">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-success to-success/80 flex items-center justify-center text-white text-sm font-semibold flex-shrink-0">
                    <i data-lucide="check" class="h-5 w-5"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-text">System</p>
                    <p class="text-xs text-muted mt-0.5 line-clamp-2">Your project has been approved</p>
                    <p class="text-xs text-muted/60 mt-1">3 hours ago</p>
                </div>
            </div>
        </div>
    </div>

    <div class="p-3 border-t border-border/30">
        <a href="{{ route('dashboard.notifications') }}" class="block text-center text-sm text-primary hover:text-primary/80 transition-colors">
            View all notifications
        </a>
    </div>
</div>
