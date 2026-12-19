<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlaceRequest;
use App\Http\Requests\Admin\UpdatePlaceRequest;
use App\Models\City;
use App\Models\Place;
use App\Models\PlaceImage;
use App\Services\PlaceImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlaceController extends Controller
{
    public function __construct(
        protected PlaceImageService $imageService
    ) {}

    public function index(): View
    {
        $places = Place::query()
            ->with('city')
            ->latest()
            ->paginate(8);

        return view('admin.places.index', compact('places'));
    }

    public function create(): View
    {
        $cities = City::query()->orderBy('city_name')->get();

        return view('admin.places.create', compact('cities'));
    }

    public function store(StorePlaceRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $translations = $data['translations'] ?? [];
        unset($data['thumbnail'], $data['gallery'], $data['remove_gallery'], $data['translations']);

        $data['slug'] = $this->resolveSlug(
            $request->input('slug'),
            $request->input('place_name')
        );

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->imageService->storeThumbnail($request->file('thumbnail'));
        }

        $place = Place::query()->create($data);

        if ($request->hasFile('gallery')) {
            $this->imageService->storeGalleryImages($place, $request->file('gallery'));
        }

        if (! empty($translations)) {
            $place->syncTranslations($translations);
        }

        return redirect()
            ->route('admin.places.index')
            ->with('success', 'Place created successfully.');
    }

    public function edit(Place $place): View
    {
        $place->load(['city', 'images', 'contentTranslations']);
        $cities = City::query()->orderBy('city_name')->get();

        return view('admin.places.edit', compact('place', 'cities'));
    }

    public function update(UpdatePlaceRequest $request, Place $place): RedirectResponse
    {
        $data = $request->validated();
        $translations = $data['translations'] ?? [];
        unset($data['thumbnail'], $data['gallery'], $data['remove_gallery'], $data['translations']);

        $data['slug'] = $this->resolveSlug(
            $request->input('slug'),
            $request->input('place_name'),
            $place->id
        );

        if ($request->hasFile('thumbnail')) {
            $this->imageService->deleteFile($place->thumbnail);
            $data['thumbnail'] = $this->imageService->storeThumbnail($request->file('thumbnail'));
        }

        $place->update($data);

        if ($request->has('translations')) {
            $place->syncTranslations($translations);
        }

        if ($request->filled('remove_gallery')) {
            PlaceImage::query()
                ->where('place_id', $place->id)
                ->whereIn('id', $request->input('remove_gallery'))
                ->get()
                ->each(fn (PlaceImage $image) => $this->imageService->deleteGalleryImage($image));
        }

        if ($request->hasFile('gallery')) {
            $this->imageService->storeGalleryImages($place, $request->file('gallery'));
        }

        return redirect()
            ->route('admin.places.index')
            ->with('success', 'Place updated successfully.');
    }

    public function destroy(Place $place): RedirectResponse
    {
        if ($place->tours()->exists() || $place->itineraryTours()->exists()) {
            return back()->with('error', 'Cannot delete a place that has tour packages.');
        }

        $this->imageService->deletePlaceAssets($place);
        $place->delete();

        return redirect()
            ->route('admin.places.index')
            ->with('success', 'Place deleted successfully.');
    }

    protected function resolveSlug(?string $slug, string $placeName, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug ?: $placeName) ?: 'place';
        $candidate = $base;
        $counter = 1;

        while (
            Place::query()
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
