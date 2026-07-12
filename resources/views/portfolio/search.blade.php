<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Projects - DevLaunch AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-text antialiased">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        {{-- Header --}}
        <div class="gradient-border rounded-2xl p-6 lg:p-8 mb-8 bg-surface/50 backdrop-blur-sm">
            <h1 class="text-3xl font-bold text-text mb-2">Search Projects</h1>
            <p class="text-muted">Discover amazing projects from the community</p>
        </div>

        {{-- Search & Filters --}}
        <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6 mb-8">
            <form action="{{ route('portfolio.search') }}" method="GET" class="space-y-4">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-muted"></i>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search projects by title, description, or author..." 
                           class="w-full pl-12 pr-4 py-3 bg-background border border-border/30 rounded-lg text-text placeholder:text-muted focus:outline-none focus:border-primary/50 transition-colors">
                </div>

                <div class="flex flex-wrap gap-4">
                    <select name="sort" class="px-4 py-2.5 bg-background border border-border/30 rounded-lg text-text focus:outline-none focus:border-primary/50 transition-colors">
                        <option value="">Sort by</option>
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="most_viewed" {{ request('sort') === 'most_viewed' ? 'selected' : '' }}>Most Viewed</option>
                        <option value="most_liked" {{ request('sort') === 'most_liked' ? 'selected' : '' }}>Most Liked</option>
                        <option value="featured" {{ request('sort') === 'featured' ? 'selected' : '' }}>Featured</option>
                    </select>

                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-lg hover:shadow-lg transition-all">
                        Search
                    </button>
                    <a href="{{ route('portfolio.search') }}" class="px-6 py-2.5 bg-surface/30 border border-border/30 text-text text-sm font-medium rounded-lg hover:bg-surface/50 transition-colors">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        {{-- Results --}}
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($projects as $project)
                    <div class="bg-surface/50 backdrop-blur-sm rounded-2xl border border-border/30 overflow-hidden hover:border-primary/50 transition-all duration-300 hover:shadow-xl hover:shadow-primary/10 group">
                        {{-- Thumbnail --}}
                        <a href="{{ route('dashboard.projects.show', $project->id) }}" class="block aspect-video overflow-hidden">
                            @if($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}" 
                                     alt="{{ $project->title }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                                    <i data-lucide="rocket" class="h-12 w-12 text-primary/60"></i>
                                </div>
                            @endif
                        </a>

                        {{-- Content --}}
                        <div class="p-4">
                            <div class="flex items-center gap-2 mb-2">
                                @if($project->is_featured)
                                    <span class="px-2 py-0.5 text-xs font-medium bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-full">
                                        <i data-lucide="star" class="h-3 w-3 inline mr-1"></i> Featured
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('dashboard.projects.show', $project->id) }}">
                                <h3 class="text-lg font-semibold text-text group-hover:text-primary transition-colors mb-2 line-clamp-1">
                                    {{ $project->title }}
                                </h3>
                            </a>
                            <p class="text-sm text-muted line-clamp-2 mb-3">{{ $project->short_description }}</p>

                            <div class="flex items-center gap-2 mb-3">
                                @if($project->user->avatar)
                                    <img src="{{ asset('storage/' . $project->user->avatar) }}" 
                                         alt="{{ $project->user->name }}" 
                                         class="w-6 h-6 rounded-full object-cover">
                                @else
                                    <div class="w-6 h-6 rounded-full bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-xs font-bold">
                                        {{ substr($project->user->name, 0, 1) }}
                                    </div>
                                @endif
                                <span class="text-xs text-muted">{{ $project->user->name }}</span>
                            </div>

                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach($project->technologies->take(3) as $technology)
                                    <x-portfolio.technology-badge :technology="$technology" :clickable="false" />
                                @endforeach
                            </div>

                            <div class="flex items-center gap-3 text-xs text-muted">
                                <span class="flex items-center gap-1">
                                    <i data-lucide="eye" class="h-3 w-3"></i>
                                    {{ number_format($project->views_count) }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <i data-lucide="heart" class="h-3 w-3"></i>
                                    {{ number_format($project->likes_count) }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($projects->hasPages())
                <div class="flex justify-center">
                    {{ $projects->links() }}
                </div>
            @endif
        @else
            <div class="bg-surface/50 backdrop-blur-sm rounded-2xl border border-border/30 p-12 text-center">
                <i data-lucide="search" class="h-16 w-16 text-muted mx-auto mb-4"></i>
                <h3 class="text-xl font-semibold text-text mb-2">No projects found</h3>
                <p class="text-muted">Try adjusting your search terms or filters.</p>
            </div>
        @endif
    </div>
</body>
</html>
