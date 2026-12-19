<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Place;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function storeForPlace(StoreReviewRequest $request, Place $place): RedirectResponse
    {
        $data = $request->validated();

        $review = $place->reviews()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'rating' => (int) $data['rating'],
                'title' => $data['title'] ?: null,
                'comment' => $data['comment'],
            ]
        );

        $message = $review->wasRecentlyCreated
            ? __('pages.reviews.created')
            : __('pages.reviews.updated');

        return redirect(route('places.show', $place).'#reviews')
            ->with('success', $message);
    }

    public function storeForTour(StoreReviewRequest $request, Tour $tour): RedirectResponse
    {
        abort_unless($tour->is_published, 404);

        $data = $request->validated();

        $review = $tour->reviews()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'rating' => (int) $data['rating'],
                'title' => $data['title'] ?: null,
                'comment' => $data['comment'],
            ]
        );

        $message = $review->wasRecentlyCreated
            ? __('pages.reviews.created')
            : __('pages.reviews.updated');

        return redirect(route('tours.show', $tour).'#reviews')
            ->with('success', $message);
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        $user = $request->user();

        abort_unless(
            $user && ($review->user_id === $user->id || $user->role === UserRole::ADMIN),
            403
        );

        $reviewable = $review->reviewable;
        $review->delete();

        if ($reviewable instanceof Place) {
            return redirect(route('places.show', $reviewable).'#reviews')
                ->with('success', __('pages.reviews.deleted'));
        }

        if ($reviewable instanceof Tour) {
            return redirect(route('tours.show', $reviewable).'#reviews')
                ->with('success', __('pages.reviews.deleted'));
        }

        return redirect()->back()->with('success', __('pages.reviews.deleted'));
    }
}
