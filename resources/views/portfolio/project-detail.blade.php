<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $project->title }} - DevLaunch AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-text antialiased">
    {{-- Hero Section --}}
    <div class="relative">
        @if($project->thumbnail)
            <div class="h-64 lg:h-96 bg-cover bg-center" style="background-image: url('{{ asset('storage/' . $project->thumbnail) }}')"></div>
        @else
            <div class="h-64 lg:h-96 bg-gradient-to-br from-primary/20 to-secondary/20"></div>
        @endif
        
        <div class="absolute inset-0 bg-gradient-to-t from-background via-background/50 to-transparent"></div>
    </div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 -mt-32 lg:-mt-48">
        <div class="bg-surface/50 backdrop-blur-sm rounded-2xl border border-border/30 p-6 lg:p-8 mb-8">
            {{-- Header --}}
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        @if($project->is_featured)
                            <span class="px-2 py-1 text-xs font-medium bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-full">
                                <i data-lucide="star" class="h-3 w-3 inline mr-1"></i> Featured
                            </span>
                        @endif
                        @if($project->category)
                            <span class="px-2 py-1 text-xs font-medium bg-primary/20 text-primary rounded-full">
                                {{ $project->category->name }}
                            </span>
                        @endif
                    </div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-text mb-2">{{ $project->title }}</h1>
                    <p class="text-muted">{{ $project->short_description }}</p>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-3">
                    @if(auth()->check())
                        <button onclick="toggleLike({{ $project->id }})" 
                                class="p-3 bg-surface/30 border border-border/30 rounded-xl hover:bg-red-500/10 hover:text-red-500 transition-colors"
                                id="like-btn">
                            <i data-lucide="heart" class="h-5 w-5 {{ $project->isLikedBy(auth()->id()) ? 'fill-red-500 text-red-500' : '' }}"></i>
                        </button>
                        <button onclick="toggleBookmark({{ $project->id }})" 
                                class="p-3 bg-surface/30 border border-border/30 rounded-xl hover:bg-primary/10 hover:text-primary transition-colors"
                                id="bookmark-btn">
                            <i data-lucide="bookmark" class="h-5 w-5 {{ $project->isBookmarkedBy(auth()->id()) ? 'fill-primary text-primary' : '' }}"></i>
                        </button>
                    @endif
                    <button onclick="shareProject()" class="p-3 bg-surface/30 border border-border/30 rounded-xl hover:bg-surface/50 transition-colors">
                        <i data-lucide="share-2" class="h-5 w-5"></i>
                    </button>
                </div>
            </div>

            {{-- Author --}}
            <div class="flex items-center gap-4 pb-6 border-b border-border/30 mb-6">
                @if($project->user->avatar)
                    <img src="{{ asset('storage/' . $project->user->avatar) }}" 
                         alt="{{ $project->user->name }}" 
                         class="w-12 h-12 rounded-xl object-cover">
                @else
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-bold">
                        {{ substr($project->user->name, 0, 2) }}
                    </div>
                @endif
                <div>
                    <p class="text-sm font-medium text-text">{{ $project->user->name }}</p>
                    <p class="text-xs text-muted">Published {{ $project->published_at ? $project->published_at->diffForHumans() : 'Recently' }}</p>
                </div>
            </div>

            {{-- Links --}}
            <div class="flex flex-wrap gap-3">
                @if($project->live_demo_url)
                    <a href="{{ $project->live_demo_url }}" target="_blank" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-primary to-secondary text-white text-sm font-medium rounded-xl shadow-lg shadow-primary/25 hover:shadow-primary/40 transition-all">
                        <i data-lucide="external-link" class="h-4 w-4"></i>
                        Live Demo
                    </a>
                @endif
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" target="_blank" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-surface/30 border border-border/30 text-text text-sm font-medium rounded-xl hover:bg-surface/50 transition-colors">
                        <i data-lucide="github" class="h-4 w-4"></i>
                        GitHub
                    </a>
                @endif
                @if($project->video_url)
                    <a href="{{ $project->video_url }}" target="_blank" 
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-surface/30 border border-border/30 text-text text-sm font-medium rounded-xl hover:bg-surface/50 transition-colors">
                        <i data-lucide="video" class="h-4 w-4"></i>
                        Watch Video
                    </a>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Description --}}
                <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                    <h2 class="text-xl font-semibold text-text mb-4">About This Project</h2>
                    <div class="prose prose-invert max-w-none text-muted">
                        {!! nl2br($project->full_description) !!}
                    </div>
                </div>

                {{-- Gallery --}}
                @if($project->images->count() > 0)
                    <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                        <h2 class="text-xl font-semibold text-text mb-4">Gallery</h2>
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($project->images as $image)
                                <div class="aspect-square rounded-lg overflow-hidden">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" 
                                         alt="{{ $image->alt_text ?? $project->title }}" 
                                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 cursor-pointer"
                                         onclick="openLightbox('{{ asset('storage/' . $image->image_path) }}')">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Related Projects --}}
                @if($relatedProjects->count() > 0)
                    <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                        <h2 class="text-xl font-semibold text-text mb-4">Related Projects</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($relatedProjects as $relatedProject)
                                <a href="{{ route('dashboard.projects.show', $relatedProject->id) }}" class="flex items-center gap-4 p-3 rounded-lg hover:bg-surface/30 transition-colors">
                                    @if($relatedProject->thumbnail)
                                        <img src="{{ asset('storage/' . $relatedProject->thumbnail) }}" 
                                             alt="{{ $relatedProject->title }}" 
                                             class="w-16 h-16 rounded-lg object-cover">
                                    @else
                                        <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                                            <i data-lucide="rocket" class="h-6 w-6 text-primary/60"></i>
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-text truncate">{{ $relatedProject->title }}</p>
                                        <p class="text-xs text-muted truncate">{{ $relatedProject->short_description }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Statistics --}}
                <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                    <h2 class="text-lg font-semibold text-text mb-4">Statistics</h2>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-muted">Views</span>
                            <span class="text-sm font-medium text-text">{{ number_format($project->views_count) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-muted">Likes</span>
                            <span class="text-sm font-medium text-text">{{ number_format($project->likes_count) }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-muted">Bookmarks</span>
                            <span class="text-sm font-medium text-text">{{ number_format($project->bookmarks_count) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Technologies --}}
                @if($project->technologies->count() > 0)
                    <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                        <h2 class="text-lg font-semibold text-text mb-4">Technologies</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->technologies as $technology)
                                <x-portfolio.technology-badge :technology="$technology" :clickable="true" />
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tags --}}
                @if($project->tags->count() > 0)
                    <div class="bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 p-6">
                        <h2 class="text-lg font-semibold text-text mb-4">Tags</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->tags as $tag)
                                <span class="px-3 py-1 bg-muted text-muted rounded-full text-sm">
                                    {{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Lightbox --}}
    <div id="lightbox" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4" onclick="closeLightbox()">
        <img id="lightbox-image" src="" alt="Lightbox" class="max-w-full max-h-full object-contain">
    </div>

    <script>
        function toggleLike(projectId) {
            fetch('{{ route('projects.like', ':id') }}'.replace(':id', projectId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                const btn = document.getElementById('like-btn');
                const icon = btn.querySelector('i');
                if (data.liked) {
                    icon.classList.add('fill-red-500', 'text-red-500');
                } else {
                    icon.classList.remove('fill-red-500', 'text-red-500');
                }
            });
        }

        function toggleBookmark(projectId) {
            fetch('{{ route('projects.bookmark', ':id') }}'.replace(':id', projectId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                const btn = document.getElementById('bookmark-btn');
                const icon = btn.querySelector('i');
                if (data.bookmarked) {
                    icon.classList.add('fill-primary', 'text-primary');
                } else {
                    icon.classList.remove('fill-primary', 'text-primary');
                }
            });
        }

        function shareProject() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ $project->title }}',
                    text: '{{ $project->short_description }}',
                    url: window.location.href
                });
            } else {
                navigator.clipboard.writeText(window.location.href);
                alert('Link copied to clipboard!');
            }
        }

        function openLightbox(imageUrl) {
            const lightbox = document.getElementById('lightbox');
            const image = document.getElementById('lightbox-image');
            image.src = imageUrl;
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
        }
    </script>
</body>
</html>
