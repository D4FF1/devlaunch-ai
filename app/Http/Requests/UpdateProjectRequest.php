<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $this->project->id,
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
            'thumbnail' => 'nullable|image|max:5120|mimes:jpeg,png,jpg,gif,webp',
            'gallery' => 'array',
            'gallery.*' => 'image|max:5120|mimes:jpeg,png,jpg,gif,webp',
            'tags' => 'array',
            'tags.*' => 'string|max:50',
        ];
    }
}
