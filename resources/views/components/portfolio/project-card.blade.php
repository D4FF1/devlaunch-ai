@props([
    'project' => null,
    'showActions' => true,
])

@php
    $isLiked = auth()->check() && $project->isLikedBy(auth()->id());
    $isBookmarked = auth()->check() && $project->isBookmarkedBy(auth()->id());
@endphp

<div class="group relative bg-surface/50 backdrop-blur-sm rounded-2xl border border-border/30 overflow-hidden hover:border-primary/50 transition-all duration-300 hover:shadow-xl hover:shadow-primary/10 flex flex-col">
    {{-- Thumbnail --}}
    <a href="{{ route('dashboard.projects.show', $project->id) }}" class="block aspect-video overflow-hidden flex-shrink-0">
        @if($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                 alt="{{ $project->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                <i data-lucide="rocket" class="h-10 w-10 sm:h-12 sm:w-12 text-primary/60"></i>
            </div>
        @endif
    </a>

    {{-- Status Badges --}}
    <div class="absolute top-2 sm:top-3 left-2 sm:left-3 flex gap-1.5 sm:gap-2">
        @if($project->is_featured)
            <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 text-xs font-medium bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-full">
                <i data-lucide="star" class="h-3 w-3 inline mr-0.5 sm:mr-1"></i> Featured
            </span>
        @endif
        @if($project->status === 'draft')
            <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 text-xs font-medium bg-muted text-text rounded-full">Draft</span>
        @elseif($project->status === 'published')
            <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 text-xs font-medium bg-success/20 text-success rounded-full">Published</span>
        @endif
    </div>

    {{-- Quick Actions --}}
    @if($showActions)
        <div class="absolute top-2 sm:top-3 right-2 sm:right-3 flex gap-1.5 sm:gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
            <button onclick="event.preventDefault(); window.location.href='{{ route('dashboard.projects.edit', $project->id) }}'
                    class="p-1.5 sm:p-2 bg-surface/80 backdrop-blur-sm rounded-lg text-text hover:text-primary hover:bg-primary/10 transition-colors">
                <i data-lucide="edit-2" class="h-3.5 w-3.5 sm:h-4 sm:w-4"></i>
            </button>
            <form action="{{ route('dashboard.projects.toggle-featured', $project->id) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="p-1.5 sm:p-2 bg-surface/80 backdrop-blur-sm rounded-lg text-text hover:text-yellow-500 hover:bg-yellow-500/10 transition-colors">
                    <i data-lucide="star" class="h-3.5 w-3.5 sm:h-4 sm:w-4 {{ $project->is_featured ? 'fill-yellow-500 text-yellow-500' : '' }}"></i>
                </button>
            </form>
        </div>
    @endif

    {{-- Content --}}
    <div class="p-3 sm:p-4 flex-1 flex flex-col">
        {{-- Title --}}
        <a href="{{ route('dashboard.projects.show', $project->id) }}" class="block">
            <h3 class="text-base sm:text-lg font-semibold text-text group-hover:text-primary transition-colors mb-2 line-clamp-1">
                {{ $project->title }}
            </h3>
        </a>

        {{-- Description --}}
        <p class="text-xs sm:text-sm text-muted line-clamp-2 mb-3 flex-1">
            {{ $project->short_description }}
        </p>

        {{-- Technologies --}}
        @if($project->technologies->count() > 0)
            <div class="flex flex-wrap gap-1.5 sm:gap-2 mb-3">
                @foreach($project->technologies->take(3) as $technology)
                    <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 text-xs font-medium rounded-full"
                          style="background-color: {{ $technology->badge_color ?? 'bg-primary/20' }}; color: {{ $technology->color ?? 'text-primary' }}">
                        {{ $technology->name }}
                    </span>
                @endforeach
                @if($project->technologies->count() > 3)
                    <span class="px-1.5 sm:px-2 py-0.5 sm:py-1 text-xs font-medium bg-muted text-muted rounded-full">
                        +{{ $project->technologies->count() - 3 }}
                    </span>
                @endif
            </div>
        @endif

        {{-- Stats --}}
        <div class="flex items-center gap-3 sm:gap-4 text-xs text-muted">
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

        {{-- Action Buttons --}}
        @if($showActions)
            <div class="flex gap-1.5 sm:gap-2 mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-border/30">
                <form action="{{ route('dashboard.projects.toggle-status', $project->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm font-medium rounded-lg border border-border/30 hover:border-primary/50 hover:bg-primary/10 transition-colors">
                        {{ $project->status === 'published' ? 'Unpublish' : 'Publish' }}
                    </button>
                </form>
                <button onclick="duplicateProject({{ $project->id }})" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm font-medium rounded-lg border border-border/30 hover:border-primary/50 hover:bg-primary/10 transition-colors">
                    <i data-lucide="copy" class="h-3.5 w-3.5 sm:h-4 sm:w-4"></i>
                </button>
                <button onclick="deleteProject({{ $project->id }})" class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm font-medium rounded-lg border border-red-500/30 text-red-500 hover:bg-red-500/10 transition-colors">
                    <i data-lucide="trash-2" class="h-3.5 w-3.5 sm:h-4 sm:w-4"></i>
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
