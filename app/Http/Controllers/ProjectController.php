<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Category;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::byUser(auth()->id());

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('short_description', 'like', '%' . $request->search . '%')
                    ->orWhere('full_description', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by technology
        if ($request->technology) {
            $query->whereHas('technologies', function ($q) use ($request) {
                $q->where('technologies.id', $request->technology);
            });
        }

        // Sort
        switch ($request->sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'most_viewed':
                $query->orderBy('views_count', 'desc');
                break;
            case 'most_liked':
                $query->orderBy('likes_count', 'desc');
                break;
            case 'featured':
                $query->where('is_featured', true);
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $projects = $query->paginate(12);
        $categories = Category::active()->ordered()->get();
        $technologies = Technology::active()->ordered()->get();

        return view('dashboard.projects', compact('projects', 'categories', 'technologies'));
    }

    public function create()
    {
        $categories = Category::active()->ordered()->get();
        $technologies = Technology::active()->ordered()->get();

        return view('dashboard.projects-create', compact('categories', 'technologies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'technologies' => 'array',
            'technologies.*' => 'exists:technologies,id',
            'github_url' => 'nullable|url|max:255',
            'live_demo_url' => 'nullable|url|max:255',
            'video_url' => 'nullable|url|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'visibility' => 'required|in:public,private',
            'thumbnail' => 'nullable|image|max:5120',
            'gallery' => 'array',
            'gallery.*' => 'image|max:5120',
            'tags' => 'array',
            'tags.*' => 'string|max:50',
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['title']);
        $slug = $this->generateUniqueSlug($slug);

        $project = Project::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'full_description' => $validated['full_description'],
            'github_url' => $validated['github_url'],
            'live_demo_url' => $validated['live_demo_url'],
            'video_url' => $validated['video_url'],
            'status' => $validated['status'],
            'is_featured' => $validated['is_featured'] ?? false,
            'visibility' => $validated['visibility'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        // Attach technologies
        if (!empty($validated['technologies'])) {
            $project->technologies()->attach($validated['technologies']);
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('projects/' . $project->id, 'public');
            $project->update(['thumbnail' => $path]);
        }

        // Handle gallery images
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $image) {
                $path = $image->store('projects/' . $project->id . '/gallery', 'public');
                $project->images()->create([
                    'image_path' => $path,
                    'order' => $index,
                    'is_thumbnail' => false,
                ]);
            }
        }

        // Handle tags
        if (!empty($validated['tags'])) {
            foreach ($validated['tags'] as $tag) {
                $project->tags()->create([
                    'name' => $tag,
                    'slug' => Str::slug($tag),
                ]);
            }
        }

        return redirect()->route('dashboard.projects')
            ->with('success', 'Project created successfully!');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        // Record view
        $project->views()->create([
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'user_id' => auth()->id(),
        ]);
        $project->incrementViews();

        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->whereHas('technologies', function ($q) use ($project) {
                $q->whereIn('technologies.id', $project->technologies->pluck('id'));
            })
            ->limit(6)
            ->get();

        return view('portfolio.project-detail', compact('project', 'relatedProjects'));
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        $categories = Category::active()->ordered()->get();
        $technologies = Technology::active()->ordered()->get();
        $project->load('technologies', 'images', 'tags');

        return view('dashboard.projects-edit', compact('project', 'categories', 'technologies'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $project->id,
            'short_description' => 'required|string|max:500',
            'full_description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'technologies' => 'array',
            'technologies.*' => 'exists:technologies,id',
            'github_url' => 'nullable|url|max:255',
            'live_demo_url' => 'nullable|url|max:255',
            'video_url' => 'nullable|url|max:255',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'boolean',
            'visibility' => 'required|in:public,private',
            'thumbnail' => 'nullable|image|max:5120',
            'gallery' => 'array',
            'gallery.*' => 'image|max:5120',
            'tags' => 'array',
            'tags.*' => 'string|max:50',
        ]);

        $slug = $validated['slug'] ?? Str::slug($validated['title']);
        if ($slug !== $project->slug) {
            $slug = $this->generateUniqueSlug($slug);
        }

        $project->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'short_description' => $validated['short_description'],
            'full_description' => $validated['full_description'],
            'github_url' => $validated['github_url'],
            'live_demo_url' => $validated['live_demo_url'],
            'video_url' => $validated['video_url'],
            'status' => $validated['status'],
            'is_featured' => $validated['is_featured'] ?? false,
            'visibility' => $validated['visibility'],
            'published_at' => $validated['status'] === 'published' && !$project->published_at ? now() : $project->published_at,
        ]);

        // Sync technologies
        $project->technologies()->sync($validated['technologies'] ?? []);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $path = $request->file('thumbnail')->store('projects/' . $project->id, 'public');
            $project->update(['thumbnail' => $path]);
        }

        // Handle gallery images
        if ($request->hasFile('gallery')) {
            $maxOrder = $project->images()->max('order') ?? 0;
            foreach ($request->file('gallery') as $index => $image) {
                $path = $image->store('projects/' . $project->id . '/gallery', 'public');
                $project->images()->create([
                    'image_path' => $path,
                    'order' => $maxOrder + $index + 1,
                    'is_thumbnail' => false,
                ]);
            }
        }

        // Sync tags
        $project->tags()->delete();
        if (!empty($validated['tags'])) {
            foreach ($validated['tags'] as $tag) {
                $project->tags()->create([
                    'name' => $tag,
                    'slug' => Str::slug($tag),
                ]);
            }
        }

        return redirect()->route('dashboard.projects')
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        // Delete images
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $project->delete();

        return redirect()->route('dashboard.projects')
            ->with('success', 'Project deleted successfully!');
    }

    public function duplicate(Project $project)
    {
        $this->authorize('view', $project);

        $newProject = $project->replicate();
        $newProject->user_id = auth()->id();
        $newProject->title = $project->title . ' (Copy)';
        $newProject->slug = $this->generateUniqueSlug(Str::slug($newProject->title));
        $newProject->status = 'draft';
        $newProject->is_featured = false;
        $newProject->published_at = null;
        $newProject->views_count = 0;
        $newProject->likes_count = 0;
        $newProject->bookmarks_count = 0;
        $newProject->save();

        // Duplicate technologies
        $newProject->technologies()->attach($project->technologies->pluck('id'));

        // Duplicate tags
        foreach ($project->tags as $tag) {
            $newProject->tags()->create([
                'name' => $tag->name,
                'slug' => $tag->slug,
            ]);
        }

        return redirect()->route('dashboard.projects.edit', $newProject)
            ->with('success', 'Project duplicated successfully!');
    }

    public function toggleStatus(Project $project)
    {
        $this->authorize('update', $project);

        $newStatus = $project->status === 'published' ? 'draft' : 'published';
        $project->update([
            'status' => $newStatus,
            'published_at' => $newStatus === 'published' ? now() : null,
        ]);

        return back()->with('success', "Project {$newStatus} successfully!");
    }

    public function toggleFeatured(Project $project)
    {
        $this->authorize('update', $project);

        $project->update([
            'is_featured' => !$project->is_featured,
        ]);

        return back()->with('success', 'Project featured status updated!');
    }

    private function generateUniqueSlug($slug)
    {
        $originalSlug = $slug;
        $counter = 1;

        while (Project::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
