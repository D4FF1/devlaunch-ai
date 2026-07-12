<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2 sm:gap-3">
    <a href="{{ route('dashboard.projects.create') }}" class="flex flex-col items-center gap-2 p-3 sm:p-4 rounded-xl bg-surface/50 border border-border/50 hover:border-primary/50 hover:bg-primary/5 transition-all group">
        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white group-hover:scale-110 transition-transform flex-shrink-0">
            <i data-lucide="plus" class="h-5 w-5"></i>
        </div>
        <span class="text-xs font-medium text-text text-center leading-tight">Create Project</span>
    </a>

    <a href="{{ route('dashboard.blog.create') }}" class="flex flex-col items-center gap-2 p-3 sm:p-4 rounded-xl bg-surface/50 border border-border/50 hover:border-secondary/50 hover:bg-secondary/5 transition-all group">
        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-secondary to-accent flex items-center justify-center text-white group-hover:scale-110 transition-transform flex-shrink-0">
            <i data-lucide="pen-tool" class="h-5 w-5"></i>
        </div>
        <span class="text-xs font-medium text-text text-center leading-tight">Write Blog</span>
    </a>

    <a href="{{ route('dashboard.marketplace.upload') }}" class="flex flex-col items-center gap-2 p-3 sm:p-4 rounded-xl bg-surface/50 border border-border/50 hover:border-accent/50 hover:bg-accent/5 transition-all group">
        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-accent to-primary flex items-center justify-center text-white group-hover:scale-110 transition-transform flex-shrink-0">
            <i data-lucide="upload" class="h-5 w-5"></i>
        </div>
        <span class="text-xs font-medium text-text text-center leading-tight">Upload Prompt</span>
    </a>

    <a href="{{ route('dashboard.marketplace') }}" class="flex flex-col items-center gap-2 p-3 sm:p-4 rounded-xl bg-surface/50 border border-border/50 hover:border-success/50 hover:bg-success/5 transition-all group">
        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-success to-success/80 flex items-center justify-center text-white group-hover:scale-110 transition-transform flex-shrink-0">
            <i data-lucide="shopping-bag" class="h-5 w-5"></i>
        </div>
        <span class="text-xs font-medium text-text text-center leading-tight">Browse Market</span>
    </a>

    <a href="{{ route('dashboard.settings.profile') }}" class="flex flex-col items-center gap-2 p-3 sm:p-4 rounded-xl bg-surface/50 border border-border/50 hover:border-warning/50 hover:bg-warning/5 transition-all group">
        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-warning to-warning/80 flex items-center justify-center text-white group-hover:scale-110 transition-transform flex-shrink-0">
            <i data-lucide="user" class="h-5 w-5"></i>
        </div>
        <span class="text-xs font-medium text-text text-center leading-tight">Edit Profile</span>
    </a>

    <a href="{{ route('dashboard.analytics') }}" class="flex flex-col items-center gap-2 p-3 sm:p-4 rounded-xl bg-surface/50 border border-border/50 hover:border-error/50 hover:bg-error/5 transition-all group">
        <div class="h-10 w-10 rounded-lg bg-gradient-to-br from-error to-error/80 flex items-center justify-center text-white group-hover:scale-110 transition-transform flex-shrink-0">
            <i data-lucide="bar-chart-3" class="h-5 w-5"></i>
        </div>
        <span class="text-xs font-medium text-text text-center leading-tight">View Analytics</span>
    </a>
</div>
