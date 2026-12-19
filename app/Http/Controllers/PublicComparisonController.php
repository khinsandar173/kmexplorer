<?php

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\PlaceComparison;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicComparisonController extends Controller
{
    private function prefersJson(Request $request): bool
    {
        return $request->expectsJson() || $request->ajax() || $request->isXmlHttpRequest();
    }

    public function index(Request $request): View|RedirectResponse
    {
        $firstId = $request->query('place_a_id', $request->query('myanmar_place_id'));
        $secondId = $request->query('place_b_id', $request->query('korea_place_id'));

        if ($firstId && $secondId) {
            $first = Place::query()->find($firstId);
            $second = Place::query()->find($secondId);

            if ($first && $second) {
                if ($first->id === $second->id) {
                    return redirect()
                        ->route('compare.index', ['place_id' => $first->id])
                        ->with('error', __('pages.compare.same_place'));
                }

                return redirect()->route('compare.pair', [$first, $second]);
            }
        }

        $selectedId = $request->query('place_id') ?: $request->session()->get('compare_source_id');
        $selectedPlace = $selectedId
            ? Place::query()->with(['city', 'images'])->find($selectedId)
            : null;

        if ($request->session()->has('compare_source_id') && ! $selectedPlace) {
            $request->session()->forget('compare_source_id');
        }

        $places = $this->selectorPlaces();

        $featuredComparisons = PlaceComparison::query()
            ->with(['category', 'placeA.city', 'placeA.images', 'placeB.city', 'placeB.images'])
            ->orderByDesc('is_featured')
            ->latest()
            ->get()
            ->unique(fn (PlaceComparison $comparison) => min($comparison->place_a_id, $comparison->place_b_id).'-'.max($comparison->place_a_id, $comparison->place_b_id))
            ->take(4)
            ->values();

        return view('comparisons.index', compact(
            'places',
            'selectedPlace',
            'featuredComparisons',
        ));
    }

    public function addToCompare(Request $request, Place $place): JsonResponse|RedirectResponse
    {
        $sourceId = $request->session()->get('compare_source_id');
        $sourcePlace = $sourceId ? Place::query()->with('city')->find($sourceId) : null;

        if (! $sourcePlace) {
            return $this->rememberSource($request, $place);
        }

        if ($sourcePlace->id === $place->id) {
            $message = __('pages.compare.already');

            if ($this->prefersJson($request)) {
                return response()->json([
                    'status' => 'error',
                    'compare_ready' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        $request->session()->forget('compare_source_id');
        $message = __('pages.compare.ready');

        if ($this->prefersJson($request)) {
            return response()->json([
                'status' => 'success',
                'compare_ready' => true,
                'message' => $message,
                'redirect_url' => route('compare.pair', [$sourcePlace, $place]),
            ]);
        }

        return redirect()
            ->route('compare.pair', [$sourcePlace, $place])
            ->with('success', $message);
    }

    public function pair(Place $place, Place $other): View|RedirectResponse
    {
        if ($place->id === $other->id) {
            return redirect()
                ->route('compare.index', ['place_id' => $place->id])
                ->with('error', __('pages.compare.same_place'));
        }

        $place->load(['city', 'images']);
        $other->load(['city', 'images']);

        $comparisons = PlaceComparison::query()
            ->forPair($place->id, $other->id)
            ->with(['category'])
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        return view('comparisons.pair', [
            'left' => $place,
            'right' => $other,
            'comparisons' => $comparisons,
            'places' => $this->selectorPlaces(),
        ]);
    }

    private function selectorPlaces(): Collection
    {
        return Place::query()
            ->orderBy('country')
            ->orderBy('place_name')
            ->get(['id', 'place_name', 'country']);
    }

    public function show(PlaceComparison $comparison): RedirectResponse
    {
        $comparison->load(['placeA', 'placeB']);
        abort_unless($comparison->placeA && $comparison->placeB, 404);

        return redirect()->route('compare.pair', [$comparison->placeA, $comparison->placeB]);
    }

    private function rememberSource(Request $request, Place $place): JsonResponse|RedirectResponse
    {
        $place->loadMissing('city');
        $request->session()->put('compare_source_id', $place->id);
        $message = __('pages.compare.added', ['name' => $place->place_name]);

        if ($this->prefersJson($request)) {
            return response()->json([
                'status' => 'success',
                'compare_ready' => false,
                'message' => $message,
                'source_place' => [
                    'name' => $place->place_name,
                    'country_label' => $place->country->label(),
                    'city_name' => $place->city?->city_name ?? __('pages.places.unknown_city'),
                ],
            ]);
        }

        return back()->with('success', $message);
    }
}
