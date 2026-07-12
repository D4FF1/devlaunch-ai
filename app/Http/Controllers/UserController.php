<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'availability_status' => 'nullable|in:available,open_to_opportunities,unavailable,freelance',
            'website_url' => 'nullable|url|max:255',
            'github_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'skills' => 'nullable|string',
            'tech_stack' => 'nullable|string',
            'language' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:255',
            'theme_preference' => 'nullable|in:dark,light',
            'accent_color' => 'nullable|string|max:50',
        ]);

        // Convert JSON strings to arrays
        if (isset($validated['skills'])) {
            $validated['skills'] = json_decode($validated['skills'], true) ?? [];
        }
        if (isset($validated['tech_stack'])) {
            $validated['tech_stack'] = json_decode($validated['tech_stack'], true) ?? [];
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $user,
        ]);
    }

    /**
     * Upload user avatar
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:5120', // 5MB
        ]);

        $user = auth()->user();

        // Delete old avatar if exists
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Store new avatar
        $path = $request->file('avatar')->store('avatars', 'public');

        $user->update(['avatar' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Avatar uploaded successfully',
            'avatar_url' => Storage::url($path),
        ]);
    }

    /**
     * Upload user banner
     */
    public function uploadBanner(Request $request)
    {
        $request->validate([
            'banner' => 'required|image|max:10240', // 10MB
        ]);

        $user = auth()->user();

        // Delete old banner if exists
        if ($user->banner && Storage::disk('public')->exists($user->banner)) {
            Storage::disk('public')->delete($user->banner);
        }

        // Store new banner
        $path = $request->file('banner')->store('banners', 'public');

        $user->update(['banner' => $path]);

        return response()->json([
            'success' => true,
            'message' => 'Banner uploaded successfully',
            'banner_url' => Storage::url($path),
        ]);
    }
}
