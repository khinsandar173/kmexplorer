<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTourRequest;
use App\Http\Requests\Admin\UpdateTourRequest;
use App\Models\Place;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TourController extends Controller
{
    public function index(): View
    {
        $tours = Tour::query()
            ->with(['place.city', 'stops.place'])
            ->withCount('bookings')
            ->latest()
            ->paginate(6);

        return view('admin.tours.index', compact('tours'));
    }

    public function create(): View
    {
        $places = Place::query()->with('city')->orderBy('place_name')->get();

        return view('admin.tours.create', compact('places'));
    }

    public function store(StoreTourRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $stops = $data['stops'];
        $translations = $data['translations'] ?? [];
        unset($data['stops'], $data['translations']);
        $data['place_id'] = (int) $stops[0]['place_id'];
        $data['slug'] = $this->resolveSlug($request->input('slug'), $request->input('title'));

        $tour = Tour::query()->create($data);
        $tour->syncStops($stops);

        if (! empty($translations)) {
            $tour->syncTranslations($translations);
        }

        return redirect()
            ->route('admin.tours.index')
            ->with('success', 'Tour package created successfully.');
    }

    public function edit(Tour $tour): View
    {
        $tour->load(['place', 'stops.place', 'contentTranslations']);
        $places = Place::query()->with('city')->orderBy('place_name')->get();

        return view('admin.tours.edit', compact('tour', 'places'));
    }

    public function update(UpdateTourRequest $request, Tour $tour): RedirectResponse
    {
        $data = $request->validated();
        $stops = $data['stops'];
        $translations = $data['translations'] ?? [];
        unset($data['stops'], $data['translations']);
        $data['place_id'] = (int) $stops[0]['place_id'];
        $data['slug'] = $this->resolveSlug($request->input('slug'), $request->input('title'), $tour->id);

        $tour->update($data);
        $tour->syncStops($stops);

        if ($request->has('translations')) {
            $tour->syncTranslations($translations);
        }

        return redirect()
            ->route('admin.tours.index')
            ->with('success', 'Tour package updated successfully.');
    }

    public function destroy(Tour $tour): RedirectResponse
    {
        if ($tour->bookings()->exists()) {
            return back()->with('error', 'Cannot delete a tour that already has bookings.');
        }

        $tour->delete();

        return redirect()
            ->route('admin.tours.index')
            ->with('success', 'Tour package deleted successfully.');
    }

    protected function resolveSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $title) ?: 'tour';
        $candidate = $base;
        $counter = 1;

        while (
            Tour::query()
                ->where('slug', $candidate)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }
}
