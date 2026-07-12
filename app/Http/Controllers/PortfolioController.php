<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function show($username)
    {
        $user = User::where('username', $username)
            ->orWhere('id', $username)
            ->firstOrFail();

        $projects = $user->publishedProjects()
            ->with(['category', 'technologies'])
            ->latest()
            ->paginate(12);

        $featuredProject = $user->publishedProjects()
            ->featured()
            ->first();

        $stats = [
            'total_projects' => $user->publishedProjects()->count(),
            'total_views' => $user->publishedProjects()->sum('views_count'),
            'total_likes' => $user->publishedProjects()->sum('likes_count'),
        ];

        return view('portfolio.show', compact('user', 'projects', 'featuredProject', 'stats'));
    }

    public function like(Project $project)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $like = $project->likes()->where('user_id', auth()->id())->first();

        if ($like) {
            $like->delete();
            $project->decrementLikes();
            $liked = false;
        } else {
            $project->likes()->create(['user_id' => auth()->id()]);
            $project->incrementLikes();
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $project->likes_count,
        ]);
    }

    public function bookmark(Project $project)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Authentication required'], 401);
        }

        $bookmark = $project->bookmarks()->where('user_id', auth()->id())->first();

        if ($bookmark) {
            $bookmark->delete();
            $project->decrementBookmarks();
            $bookmarked = false;
        } else {
            $project->bookmarks()->create(['user_id' => auth()->id()]);
            $project->incrementBookmarks();
            $bookmarked = true;
        }

        return response()->json([
            'bookmarked' => $bookmarked,
            'bookmarks_count' => $project->bookmarks_count,
        ]);
    }

    public function search(Request $request)
    {
        $query = Project::published();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('short_description', 'like', '%' . $request->search . '%')
                    ->orWhere('full_description', 'like', '%' . $request->search . '%')
                    ->orWhereHas('user', function ($q) use ($request) {
                        $q->where('name', 'like', '%' . $request->search . '%');
                    });
            });
        }

        if ($request->technology) {
            $query->whereHas('technologies', function ($q) use ($request) {
                $q->where('technologies.slug', $request->technology);
            });
        }

        if ($request->category) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('categories.slug', $request->category);
            });
        }

        // Sort
        switch ($request->sort) {
            case 'oldest':
                $query->oldest('published_at');
                break;
            case 'most_viewed':
                $query->mostViewed();
                break;
            case 'most_liked':
                $query->mostLiked();
                break;
            case 'featured':
                $query->featured();
                break;
            default:
                $query->latest('published_at');
        }

        $projects = $query->with(['user', 'category', 'technologies'])->paginate(12);

        return view('portfolio.search', compact('projects'));
    }
}
