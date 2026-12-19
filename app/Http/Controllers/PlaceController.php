<?php

namespace App\Http\Controllers;

use App\Enums\Country;
use App\Models\City;
use App\Models\Place;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Place::query()
            ->with(['city.contentTranslations', 'images', 'contentTranslations'])
            ->withCount(['images', 'reviews'])
            ->withAvg('reviews', 'rating');

        if ($request->filled('q')) {
            $term = (string) $request->string('q')->trim();
            $matchedSlugs = [];

            foreach (['en', 'my', 'ko'] as $locale) {
                $placesCatalog = trans('catalog.places', [], $locale);
                if (! is_array($placesCatalog)) {
                    continue;
                }

                foreach ($placesCatalog as $slug => $fields) {
                    if (! is_array($fields)) {
                        continue;
                    }

                    foreach ($fields as $fieldValue) {
                        if (is_string($fieldValue) && mb_stripos($fieldValue, $term) !== false) {
                            $matchedSlugs[] = $slug;
                            break;
                        }
                    }
                }
            }

            $matchedSlugs = array_values(array_unique($matchedSlugs));

            $query->where(function ($builder) use ($term, $matchedSlugs) {
                $builder->where('place_name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('featured_food', 'like', "%{$term}%")
                    ->orWhereHas('contentTranslations', fn ($translations) => $translations->where('content', 'like', "%{$term}%"));

                if ($matchedSlugs !== []) {
                    $builder->orWhereIn('slug', $matchedSlugs);
                }
            });
        }

        if ($request->filled('country') && in_array($request->input('country'), ['Myanmar', 'Korea'], true)) {
            $query->where('country', $request->input('country'));
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->integer('city_id'));
        }

        $places = $query->latest()->paginate(12)->withQueryString();

        $cities = City::query()
            ->when(
                $request->filled('country'),
                fn ($builder) => $builder->where('country', $request->input('country'))
            )
            ->orderBy('city_name')
            ->get();

        $comparisonSource = null;
        if ($request->session()->has('compare_source_id')) {
            $comparisonSource = Place::query()
                ->with('city')
                ->find($request->session()->get('compare_source_id'));

            if (! $comparisonSource) {
                $request->session()->forget('compare_source_id');
            }
        }

        $heroPlace = $places->first(fn (Place $place) => filled($place->heroUrl()));

        if (! $heroPlace) {
            $heroPlace = Place::query()
                ->with('images')
                ->when(
                    $request->filled('country') && in_array($request->input('country'), ['Myanmar', 'Korea'], true),
                    fn ($builder) => $builder->where('country', $request->input('country'))
                )
                ->where(function ($builder) {
                    $builder->whereNotNull('thumbnail')
                        ->orWhereHas('images');
                })
                ->latest()
                ->first();
        }

        return view('places.index', [
            'places' => $places,
            'cities' => $cities,
            'countries' => Country::cases(),
            'filters' => $request->only(['q', 'country', 'city_id']),
            'comparisonSource' => $comparisonSource,
            'heroPlace' => $heroPlace,
        ]);
    }

    public function show(Request $request, Place $place): View
    {
        $place->load([
            'city',
            'images',
            'comparisonsAsFirst.category',
            'comparisonsAsFirst.placeB.city',
            'comparisonsAsSecond.category',
            'comparisonsAsSecond.placeA.city',
        ]);

        $comparisonSource = null;
        if ($request->session()->has('compare_source_id')) {
            $comparisonSource = Place::query()
                ->with('city')
                ->find($request->session()->get('compare_source_id'));

            if (! $comparisonSource) {
                $request->session()->forget('compare_source_id');
            }
        }

        $featuredComparisons = $place->allComparisons()
            ->where('is_featured', true)
            ->values();

        $publishedTours = Tour::query()
            ->published()
            ->with('contentTranslations')
            ->where(function ($query) use ($place) {
                $query->where('place_id', $place->id)
                    ->orWhereHas('stops', fn ($stops) => $stops->where('place_id', $place->id));
            })
            ->latest()
            ->get();

        $reviews = $place->reviews()
            ->with('user')
            ->latest()
            ->paginate(5, ['*'], 'reviews_page')
            ->fragment('reviews');

        $reviewsCount = $place->reviewsCount();
        $averageRating = $place->averageRating();
        $ratingBreakdown = $place->ratingBreakdown();
        $userReview = $request->user()
            ? $place->reviews()->where('user_id', $request->user()->id)->first()
            : null;

        return view('places.show', compact(
            'place',
            'comparisonSource',
            'featuredComparisons',
            'publishedTours',
            'reviews',
            'reviewsCount',
            'averageRating',
            'ratingBreakdown',
            'userReview'
        ));
    }
}
