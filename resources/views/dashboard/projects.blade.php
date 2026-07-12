@extends('layouts.dashboard')

@section('title', 'Projects')

@section('content')
<div x-data="projectsPage()" x-init="initPage()">
    {{-- Header --}}
    <div class="gradient-border rounded-2xl p-5 sm:p-6 lg:p-8 mb-4 sm:mb-6 bg-surface/50 backdrop-blur-sm">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4">
            <div class="min-w-0">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-text mb-2 truncate">Projects</h1>
                <p class="text-muted">Manage and showcase your developer portfolio.</p>
            </div>
            <a href="{{ route('dashboard.projects.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 hover:scale-[1.02] transition-all whitespace-nowrap flex-shrink-0">
                <i data-lucide="plus" class="h-4 w-4"></i>
                New Project
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-6">
        <x-portfolio.project-stat-card
            title="Total Projects"
            value="{{ $projects->total() }}"
            icon="rocket"
            color="primary"
        />
        <x-portfolio.project-stat-card
            title="Published"
            value="{{ $projects->where('status', 'published')->count() }}"
            icon="check-circle"
            color="success"
        />
        <x-portfolio.project-stat-card
            title="Drafts"
            value="{{ $projects->where('status', 'draft')->count() }}"
            icon="file-text"
            color="warning"
        />
        <x-portfolio.project-stat-card
            title="Total Views"
            value="{{ number_format($projects->sum('views_count')) }}"
            icon="eye"
            color="accent"
        />
    </div>

    {{-- Filters & Search --}}
    <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-3 sm:p-4 mb-4 sm:mb-6">
        <div class="flex flex-col lg:flex-row gap-3 sm:gap-4">
            {{-- Search --}}
            <div class="flex-1 min-w-0">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search projects..."
                           class="w-full pl-10 pr-4 py-2.5 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                </div>
            </div>

            {{-- Filters --}}
            <div class="flex flex-wrap gap-2 sm:gap-3">
                <select name="status" class="px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>

                <select name="category" class="px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="technology" class="px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                    <option value="">All Technologies</option>
                    @foreach($technologies as $technology)
                        <option value="{{ $technology->id }}" {{ request('technology') == $technology->id ? 'selected' : '' }}>
                            {{ $technology->name }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" class="px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                    <option value="">Sort by</option>
                    <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                    <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                    <option value="most_viewed" {{ request('sort') === 'most_viewed' ? 'selected' : '' }}>Most Viewed</option>
                    <option value="most_liked" {{ request('sort') === 'most_liked' ? 'selected' : '' }}>Most Liked</option>
                    <option value="featured" {{ request('sort') === 'featured' ? 'selected' : '' }}>Featured</option>
                </select>

                <button type="submit" class="px-4 py-2.5 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                    <i data-lucide="filter" class="h-4 w-4"></i>
                </button>
            </div>
        </div>
    </div>

    {{-- View Toggle --}}
    <div class="flex items-center justify-between mb-3 sm:mb-4">
        <p class="text-sm text-muted">{{ $projects->total() }} projects found</p>
        <div class="flex items-center gap-1.5 sm:gap-2">
            <button @click="viewMode = 'grid'"
                    :class="viewMode === 'grid' ? 'bg-primary/20 text-primary' : 'text-muted hover:text-text'"
                    class="p-2 rounded-lg transition-colors">
                <i data-lucide="grid" class="h-5 w-5"></i>
            </button>
            <button @click="viewMode = 'list'"
                    :class="viewMode === 'list' ? 'bg-primary/20 text-primary' : 'text-muted hover:text-text'"
                    class="p-2 rounded-lg transition-colors">
                <i data-lucide="list" class="h-5 w-5"></i>
            </button>
        </div>
    </div>

    {{-- Projects Grid/List --}}
    @if($projects->count() > 0)
        <div x-show="viewMode === 'grid'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @foreach($projects as $project)
                <x-portfolio.project-card :project="$project" />
            @endforeach
        </div>

        <div x-show="viewMode === 'list'" class="space-y-4">
            @foreach($projects as $project)
                <x-portfolio.project-list-item :project="$project" />
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $projects->links() }}
        </div>
    @else
        <x-dashboard.empty-state
            title="No projects found"
            description="Get started by creating your first project."
            icon="rocket"
            action="Create Project"
            actionUrl="{{ route('dashboard.projects.create') }}"
        />
    @endif
</div>

<script>
    function projectsPage() {
        return {
            viewMode: 'grid',
            initPage() {
                // Initialize view mode from localStorage
                const savedView = localStorage.getItem('projectsViewMode');
                if (savedView) {
                    this.viewMode = savedView;
                }
            },
            saveViewMode() {
                localStorage.setItem('projectsViewMode', this.viewMode);
            }
        }
    }

    // Watch for view mode changes
    document.addEventListener('alpine:init', () => {
        Alpine.effect(() => {
            if (window.projectsPage && window.projectsPage().viewMode) {
                localStorage.setItem('projectsViewMode', window.projectsPage().viewMode);
            }
        });
    });
</script>
@endsection
