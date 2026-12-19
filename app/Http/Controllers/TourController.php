<?php

namespace App\Http\Controllers;

use App\Enums\Country;
use App\Models\Place;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(Request $request): View
    {
        $query = Tour::query()
            ->published()
            ->with(['place.city.contentTranslations', 'place.images', 'place.contentTranslations', 'stops.place.city', 'contentTranslations'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        if ($request->filled('place')) {
            $placeSlug = $request->string('place')->toString();
            $query->where(function ($builder) use ($placeSlug) {
                $builder->whereHas('place', fn ($place) => $place->where('slug', $placeSlug))
                    ->orWhereHas('stops.place', fn ($place) => $place->where('slug', $placeSlug));
            });
        }

        if ($request->filled('country') && in_array($request->input('country'), ['Myanmar', 'Korea'], true)) {
            $country = $request->input('country');
            $query->where(function ($builder) use ($country) {
                $builder->whereHas('place', fn ($place) => $place->where('country', $country))
                    ->orWhereHas('stops.place', fn ($place) => $place->where('country', $country));
            });
        }

        $tours = $query->latest()->paginate(9)->withQueryString();
        $filterPlace = null;

        if ($request->filled('place')) {
            $filterPlace = Place::query()->where('slug', $request->string('place')->toString())->first();
        }

        return view('tours.index', [
            'tours' => $tours,
            'countries' => Country::cases(),
            'filters' => $request->only(['place', 'country']),
            'filterPlace' => $filterPlace,
        ]);
    }

    public function show(Request $request, Tour $tour): View
    {
        abort_unless($tour->is_published, 404);

        $tour->load(['place.city', 'place.images', 'stops.place.city', 'contentTranslations']);

        $reviews = $tour->reviews()
            ->with('user')
            ->latest()
            ->paginate(5, ['*'], 'reviews_page')
            ->fragment('reviews');

        $reviewsCount = $tour->reviewsCount();
        $averageRating = $tour->averageRating();
        $ratingBreakdown = $tour->ratingBreakdown();
        $userReview = $request->user()
            ? $tour->reviews()->where('user_id', $request->user()->id)->first()
            : null;

        return view('tours.show', compact(
            'tour',
            'reviews',
            'reviewsCount',
            'averageRating',
            'ratingBreakdown',
            'userReview'
        ));
    }
}
