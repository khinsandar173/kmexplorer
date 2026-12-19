<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $credits = Place::query()
            ->with('images')
            ->orderBy('place_name')
            ->get()
            ->map(function (Place $place) {
                $lines = collect([$place->photo_credit])
                    ->merge($place->images->pluck('photo_credit'))
                    ->filter(fn (?string $credit) => filled($credit))
                    ->unique()
                    ->values();

                return [
                    'name' => $place->place_name,
                    'country' => $place->country->label(),
                    'lines' => $lines,
                ];
            })
            ->filter(fn (array $row) => $row['lines']->isNotEmpty())
            ->values();

        return view('pages.about', [
            'credits' => $credits,
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }
}
