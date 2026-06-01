<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:3',
        ]);

        // Create new review
        $review = Review::create([
            'user_id' => $validated['user_id'],
            'reviewer_id' => auth()->id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()->route('profile')->with('success', 'Review submitted successfully! 🎉');
    }

    /**
     * Delete a review.
     */
    public function destroy(Review $review)
    {
        // Only the reviewer or admin can delete
        if (Auth::id() !== $review->reviewer_id) {
            return back()->with('error', 'Unauthorized');
        }

        $review->delete();

        return back()->with('success', 'Review deleted successfully!');
    }
}
