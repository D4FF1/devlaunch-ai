@props([
    'project' => null,
    'showActions' => true,
])

@php
    $isLiked = auth()->check() && $project->isLikedBy(auth()->id());
    $isBookmarked = auth()->check() && $project->isBookmarkedBy(auth()->id());
@endphp

<div class="group bg-surface/50 backdrop-blur-sm rounded-xl border border-border/30 overflow-hidden hover:border-primary/50 transition-all duration-300">
    <div class="flex items-center gap-4 p-4">
        {{-- Thumbnail --}}
        <a href="{{ route('dashboard.projects.show', $project->id) }}" class="flex-shrink-0 w-24 h-24 rounded-lg overflow-hidden">
            @if($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" 
                     alt="{{ $project->title }}" 
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
                <div class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                    <i data-lucide="rocket" class="h-8 w-8 text-primary/60"></i>
                </div>
            @endif
        </a>

        {{-- Content --}}
        <div class="flex-1 min-w-0">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1">
                        <a href="{{ route('dashboard.projects.show', $project->id) }}" class="text-lg font-semibold text-text group-hover:text-primary transition-colors truncate">
                            {{ $project->title }}
                        </a>
                        @if($project->is_featured)
                            <i data-lucide="star" class="h-4 w-4 text-yellow-500 fill-yellow-500 flex-shrink-0"></i>
                        @endif
                    </div>
                    <p class="text-sm text-muted line-clamp-1 mb-2">
                        {{ $project->short_description }}
                    </p>
                    <div class="flex items-center gap-3 text-xs text-muted">
                        @if($project->category)
                            <span class="flex items-center gap-1">
                                <i data-lucide="folder" class="h-3 w-3"></i>
                                {{ $project->category->name }}
                            </span>
                        @endif
                        <span class="flex items-center gap-1">
                            <i data-lucide="eye" class="h-3 w-3"></i>
                            {{ number_format($project->views_count) }}
                        </span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="heart" class="h-3 w-3"></i>
                            {{ number_format($project->likes_count) }}
                        </span>
                        <span class="flex items-center gap-1">
                            <i data-lucide="bookmark" class="h-3 w-3"></i>
                            {{ number_format($project->bookmarks_count) }}
                        </span>
                    </div>
                </div>

                {{-- Status Badge --}}
                <div class="flex-shrink-0">
                    @if($project->status === 'draft')
                        <span class="px-2 py-1 text-xs font-medium bg-muted text-text rounded-full">Draft</span>
                    @elseif($project->status === 'published')
                        <span class="px-2 py-1 text-xs font-medium bg-success/20 text-success rounded-full">Published</span>
                    @else
                        <span class="px-2 py-1 text-xs font-medium bg-muted text-muted rounded-full">Archived</span>
                    @endif
                </div>
            </div>

            {{-- Technologies --}}
            @if($project->technologies->count() > 0)
                <div class="flex flex-wrap gap-2 mt-2">
                    @foreach($project->technologies->take(4) as $technology)
                        <span class="px-2 py-1 text-xs font-medium rounded-full" 
                              style="background-color: {{ $technology->badge_color ?? 'bg-primary/20' }}; color: {{ $technology->color ?? 'text-primary' }}">
                            {{ $technology->name }}
                        </span>
                    @endforeach
                    @if($project->technologies->count() > 4)
                        <span class="px-2 py-1 text-xs font-medium bg-muted text-muted rounded-full">
                            +{{ $project->technologies->count() - 4 }}
                        </span>
                    @endif
                </div>
            @endif
        </div>

        {{-- Actions --}}
        @if($showActions)
            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ route('dashboard.projects.edit', $project->id) }}" 
                   class="p-2 text-text hover:text-primary hover:bg-primary/10 rounded-lg transition-colors">
                    <i data-lucide="edit-2" class="h-4 w-4"></i>
                </a>
                <form action="{{ route('dashboard.projects.toggle-featured', $project->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="p-2 text-text hover:text-yellow-500 hover:bg-yellow-500/10 rounded-lg transition-colors">
                        <i data-lucide="star" class="h-4 w-4 {{ $project->is_featured ? 'fill-yellow-500 text-yellow-500' : '' }}"></i>
                    </button>
                </form>
                <button onclick="duplicateProject({{ $project->id }})" class="p-2 text-text hover:text-primary hover:bg-primary/10 rounded-lg transition-colors">
                    <i data-lucide="copy" class="h-4 w-4"></i>
                </button>
                <button onclick="deleteProject({{ $project->id }})" class="p-2 text-red-500 hover:bg-red-500/10 rounded-lg transition-colors">
                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                </button>
            </div>
        @endif
    </div>
</div>

<script>
    function duplicateProject(projectId) {
        if (confirm('Are you sure you want to duplicate this project?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('dashboard.projects.duplicate', ':id') }}".replace(':id', projectId);
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);
            document.body.appendChild(form);
            form.submit();
        }
    }

    function deleteProject(projectId) {
        if (confirm('Are you sure you want to delete this project? This action cannot be undone.')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('dashboard.projects.destroy', ':id') }}".replace(':id', projectId);
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            const method = document.createElement('input');
            method.type = 'hidden';
            method.name = '_method';
            method.value = 'DELETE';
            form.appendChild(csrf);
            form.appendChild(method);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
