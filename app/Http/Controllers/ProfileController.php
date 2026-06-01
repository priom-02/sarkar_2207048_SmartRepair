<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function show()
    {
        $user = Auth::user();

        // Get service request metrics
        $totalRequests = $user->serviceRequests()->count();
        $completedRequests = $user->serviceRequests()->where('status', 'completed')->count();
        $inProgressRequests = $user->serviceRequests()->where('status', 'in-progress')->count();

        // Get photos
        $photos = $user->photos()->latest()->get();

        // Get reviews
        $reviews = $user->receivedReviews()->latest()->with('reviewer')->paginate(5);

        // Get average rating
        $avgRating = $user->receivedReviews()->avg('rating') ?? 0;

        return view('profile', [
            'user' => $user,
            'totalRequests' => $totalRequests,
            'completedRequests' => $completedRequests,
            'inProgressRequests' => $inProgressRequests,
            'photos' => $photos,
            'reviews' => $reviews,
            'avgRating' => $avgRating,
        ]);
    }

    /**
     * Show the edit profile form.
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * Update the user's profile.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'bio' => 'nullable|string|max:500',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Store new picture
            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        // Update user
        $user->update($validated);

        return redirect()->route('profile')->with('success', 'Profile updated successfully! 🎉');
    }
}

