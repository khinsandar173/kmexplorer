<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Place;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $query = Review::query()
            ->with(['user', 'reviewable'])
            ->latest();

        $type = $request->input('type');
        if ($type === 'place') {
            $query->where('reviewable_type', Place::class);
        } elseif ($type === 'tour') {
            $query->where('reviewable_type', Tour::class);
        }

        $rating = $request->integer('rating');
        if ($rating >= 1 && $rating <= 5) {
            $query->where('rating', $rating);
        }

        $reviews = $query->paginate(10)->withQueryString();
        $totalReviews = Review::query()->count();
        $avgRating = $totalReviews > 0 ? round((float) Review::query()->avg('rating'), 1) : null;

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'totalReviews' => $totalReviews,
            'avgRating' => $avgRating,
            'filters' => [
                'type' => in_array($type, ['place', 'tour'], true) ? $type : '',
                'rating' => ($rating >= 1 && $rating <= 5) ? $rating : '',
            ],
        ]);
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', __('messages.review_deleted'));
    }
}
