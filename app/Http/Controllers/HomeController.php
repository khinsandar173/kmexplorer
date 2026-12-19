<?php

namespace App\Http\Controllers;

use App\Enums\Country;
use App\Models\Category;
use App\Models\City;
use App\Models\Place;
use App\Models\PlaceComparison;
use App\Models\Tour;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $withVisuals = Place::query()
            ->with(['city', 'images'])
            ->where(function ($builder) {
                $builder->whereNotNull('thumbnail')->orWhereHas('images');
            })
            ->latest('id')
            ->get();

        // Alternate countries so the homepage always shows both sides of the comparison.
        $myanmar = $withVisuals->where('country', Country::MYANMAR)->values();
        $korea = $withVisuals->where('country', Country::KOREA)->values();

        $featuredPlaces = collect([
            $myanmar->get(0),
            $korea->get(0),
            $myanmar->get(1) ?? $korea->get(1),
        ])->filter()->values();

        $editorialPlace = Place::query()
            ->with('images')
            ->where('country', Country::MYANMAR)
            ->whereNotNull('thumbnail')
            ->first();

        $culturePlace = Place::query()
            ->with('images')
            ->where('country', Country::KOREA)
            ->whereNotNull('thumbnail')
            ->first();

        $publishedTours = Tour::query()
            ->published()
            ->with(['place.city', 'place.images', 'stops.place'])
            ->latest('id')
            ->get();

        $myanmarTours = $publishedTours->filter(
            fn (Tour $tour) => $tour->place?->country === Country::MYANMAR
        )->values();
        $koreaTours = $publishedTours->filter(
            fn (Tour $tour) => $tour->place?->country === Country::KOREA
        )->values();

        $featuredTours = collect([
            $myanmarTours->get(0),
            $koreaTours->get(0),
            $myanmarTours->get(1) ?? $koreaTours->get(1),
        ])->filter()->values();

        return view('welcome', [
            'featuredPlaces' => $featuredPlaces,
            'featuredTours' => $featuredTours,
            'editorialPlace' => $editorialPlace,
            'culturePlace' => $culturePlace,
            'featuredComparison' => PlaceComparison::query()
                ->with(['placeA', 'placeB', 'category'])
                ->where('is_featured', true)
                ->latest('id')
                ->first(),
            'stats' => [
                'places' => Place::query()->count(),
                'cities' => City::query()->count(),
                'comparisons' => PlaceComparison::query()->count(),
                'categories' => Category::query()->count(),
                'tours' => Tour::query()->published()->count(),
            ],
        ]);
    }
}
