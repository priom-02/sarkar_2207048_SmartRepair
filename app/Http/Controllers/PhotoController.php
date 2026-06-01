<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    /**
     * Store a newly created photo in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'service_request_id' => 'nullable|exists:service_requests,id',
        ]);

        // Upload the photo
        $path = $request->file('photo')->store('photos', 'public');

        // Create the photo record
        Photo::create([
            'user_id' => Auth::id(),
            'service_request_id' => $validated['service_request_id'] ?? null,
            'photo_path' => $path,
            'title' => $validated['title'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        return back()->with('success', 'Photo uploaded successfully!');
    }

    /**
     * Delete a photo.
     */
    public function destroy(Photo $photo)
    {
        // Only the owner can delete
        if (Auth::id() !== $photo->user_id) {
            return back()->with('error', 'Unauthorized');
        }

        // Delete the file from storage
        Storage::disk('public')->delete($photo->photo_path);

        // Delete the database record
        $photo->delete();

        return back()->with('success', 'Photo deleted successfully!');
    }
}
