<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use Illuminate\Http\Request;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::active()->ordered()->get();
        return view('dashboard.technologies', compact('technologies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:technologies,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'badge_color' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
        ]);

        $validated['slug'] = $validated['slug'] ?? \Illuminate\Support\Str::slug($validated['name']);
        $validated['order'] = $validated['order'] ?? 0;

        Technology::create($validated);

        return back()->with('success', 'Technology created successfully!');
    }

    public function update(Request $request, Technology $technology)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:technologies,slug,' . $technology->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'badge_color' => 'nullable|string|max:50',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $technology->update($validated);

        return back()->with('success', 'Technology updated successfully!');
    }

    public function destroy(Technology $technology)
    {
        $technology->delete();

        return back()->with('success', 'Technology deleted successfully!');
    }
}
