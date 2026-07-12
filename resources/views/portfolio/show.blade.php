<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $user->name }}'s Portfolio - DevLaunch AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-text antialiased">
    {{-- Banner --}}
    @if($user->banner)
        <div class="h-48 lg:h-64 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $user->banner) }}')"></div>
    @else
        <div class="h-48 lg:h-64 bg-gradient-to-r from-primary/20 to-secondary/20"></div>
    @endif

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 -mt-16 lg:-mt-20">
        {{-- Profile Header --}}
        <div class="bg-surface/50 backdrop-blur-sm rounded-2xl border border-border/30 p-6 lg:p-8 mb-8">
            <div class="flex flex-col lg:flex-row gap-6">
                {{-- Avatar --}}
                <div class="flex-shrink-0">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" 
                             alt="{{ $user->name }}" 
                             class="w-24 h-24 lg:w-32 lg:h-32 rounded-2xl object-cover border-4 border-background shadow-lg">
                    @else
                        <div class="w-24 h-24 lg:w-32 lg:h-32 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white text-2xl lg:text-3xl font-bold border-4 border-background shadow-lg">
                            {{ substr($user->name, 0, 2) }}
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-text mb-2">{{ $user->name }}</h1>
                            <p class="text-muted mb-4">{{ $user->bio ?? 'Developer & Creator' }}</p>
                            
                            {{-- Social Links --}}
                            <div class="flex items-center gap-3">
                                @if($user->github_url)
                                    <a href="{{ $user->github_url }}" target="_blank" class="p-2 bg-surface/30 rounded-lg hover:bg-primary/20 hover:text-primary transition-colors">
                                        <i data-lucide="github" class="h-5 w-5"></i>
                                    </a>
                                @endif
                                @if($user->linkedin_url)
                                    <a href="{{ $user->linkedin_url }}" target="_blank" class="p-2 bg-surface/30 rounded-lg hover:bg-primary/20 hover:text-primary transition-colors">
                                        <i data-lucide="linkedin" class="h-5 w-5"></i>
                                    </a>
                                @endif
                                @if($user->twitter_url)
                                    <a href="{{ $user->twitter_url }}" target="_blank" class="p-2 bg-surface/30 rounded-lg hover:bg-primary/20 hover:text-primary transition-colors">
                                        <i data-lucide="twitter" class="h-5 w-5"></i>
                                    </a>
                                @endif
                                @if($user->website_url)
                                    <a href="{{ $user->website_url }}" target="_blank" class="p-2 bg-surface/30 rounded-lg hover:bg-primary/20 hover:text-primary transition-colors">
                                        <i data-lucide="globe" class="h-5 w-5"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Stats --}}
                        <div class="flex gap-4 lg:gap-6">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-text">{{ $stats['total_projects'] }}</p>
                                <p class="text-xs text-muted">Projects</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-text">{{ number_format($stats['total_views']) }}</p>
                                <p class="text-xs text-muted">Views</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-text">{{ number_format($stats['total_likes']) }}</p>
                                <p class="text-xs text-muted">Likes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Featured Project --}}
        @if($featuredProject)
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-text mb-4">Featured Project</h2>
                <div class="bg-surface/50 backdrop-blur-sm rounded-2xl border border-border/30 overflow-hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2">
                        <div class="aspect-video lg:aspect-auto">
                            @if($featuredProject->thumbnail)
                                <img src="{{ asset('storage/' . $featuredProject->thumbnail) }}" 
                                     alt="{{ $featuredProject->title }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                                    <i data-lucide="rocket" class="h-16 w-16 text-primary/60"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-6 lg:p-8 flex flex-col justify-center">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="px-2 py-1 text-xs font-medium bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-full">
                                    <i data-lucide="star" class="h-3 w-3 inline mr-1"></i> Featured
                                </span>
                            </div>
                            <h3 class="text-2xl font-bold text-text mb-3">{{ $featuredProject->title }}</h3>
                            <p class="text-muted mb-4 line-clamp-3">{{ $featuredProject->short_description }}</p>
                            
                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach($featuredProject->technologies->take(4) as $technology)
                                    <x-portfolio.technology-badge :technology="$technology" :clickable="false" />
                                @endforeach
                            </div>

                            <div class="flex gap-3">
                                @if($featuredProject->live_demo_url)
                                    <a href="{{ $featuredProject->live_demo_url }}" target="_blank" 
                                       class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-lg hover:shadow-lg transition-all">
                                        <i data-lucide="external-link" class="h-4 w-4"></i>
                                        Live Demo
                                    </a>
                                @endif
                                @if($featuredProject->github_url)
                                    <a href="{{ $featuredProject->github_url }}" target="_blank" 
                                       class="inline-flex items-center gap-2 px-4 py-2 bg-surface/30 border border-border/30 text-text text-sm font-medium rounded-lg hover:bg-surface/50 transition-colors">
                                        <i data-lucide="github" class="h-4 w-4"></i>
                                        GitHub
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Projects Grid --}}
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-text">All Projects</h2>
                @if($projects->hasPages())
                    <div class="flex items-center gap-2">
                        @if($projects->previousPageUrl())
                            <a href="{{ $projects->previousPageUrl() }}" class="p-2 bg-surface/30 rounded-lg hover:bg-surface/50 transition-colors">
                                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                            </a>
                        @endif
                        <span class="text-sm text-muted">Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}</span>
                        @if($projects->nextPageUrl())
                            <a href="{{ $projects->nextPageUrl() }}" class="p-2 bg-surface/30 rounded-lg hover:bg-surface/50 transition-colors">
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            @if($projects->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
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
                                <a href="{{ route('dashboard.projects.show', $project->id) }}">
                                    <h3 class="text-lg font-semibold text-text group-hover:text-primary transition-colors mb-2 line-clamp-1">
                                        {{ $project->title }}
                                    </h3>
                                </a>
                                <p class="text-sm text-muted line-clamp-2 mb-3">{{ $project->short_description }}</p>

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
                    <div class="mt-6 flex justify-center">
                        {{ $projects->links() }}
                    </div>
                @endif
            @else
                <div class="bg-surface/50 backdrop-blur-sm rounded-2xl border border-border/30 p-12 text-center">
                    <i data-lucide="rocket" class="h-16 w-16 text-muted mx-auto mb-4"></i>
                    <h3 class="text-xl font-semibold text-text mb-2">No projects yet</h3>
                    <p class="text-muted">This developer hasn't published any projects yet.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Footer --}}
    <footer class="mt-16 py-8 border-t border-border/30">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm text-muted">
                Powered by <a href="{{ url('/') }}" class="text-primary hover:text-primary/80">DevLaunch AI</a>
            </p>
        </div>
    </footer>
</body>
</html>
