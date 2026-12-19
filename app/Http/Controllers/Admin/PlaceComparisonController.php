<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlaceComparisonRequest;
use App\Models\Category;
use App\Models\Place;
use App\Models\PlaceComparison;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlaceComparisonController extends Controller
{
    public function index(): View
    {
        $comparisons = PlaceComparison::query()
            ->with(['category', 'placeA', 'placeB'])
            ->latest()
            ->paginate(6);

        return view('admin.comparisons.index', compact('comparisons'));
    }

    public function create(): View
    {
        return view('admin.comparisons.create', $this->formData());
    }

    public function store(StorePlaceComparisonRequest $request): RedirectResponse
    {
        $comparison = PlaceComparison::query()->create($request->comparisonAttributes());

        if ($request->has('translations')) {
            $comparison->syncTranslations($request->input('translations', []));
        }

        return redirect()
            ->route('admin.comparisons.index')
            ->with('success', 'Comparison pairing created successfully.');
    }

    public function edit(PlaceComparison $comparison): View
    {
        $comparison->load(['category', 'placeA', 'placeB', 'contentTranslations']);

        return view('admin.comparisons.edit', array_merge(
            $this->formData(),
            compact('comparison')
        ));
    }

    public function update(StorePlaceComparisonRequest $request, PlaceComparison $comparison): RedirectResponse
    {
        $comparison->update($request->comparisonAttributes());

        if ($request->has('translations')) {
            $comparison->syncTranslations($request->input('translations', []));
        }

        return redirect()
            ->route('admin.comparisons.index')
            ->with('success', 'Comparison pairing updated successfully.');
    }

    public function destroy(PlaceComparison $comparison): RedirectResponse
    {
        $comparison->delete();

        return redirect()
            ->route('admin.comparisons.index')
            ->with('success', 'Comparison pairing deleted successfully.');
    }

    protected function formData(): array
    {
        return [
            'categories' => Category::query()->orderBy('category_name')->get(),
            'places' => Place::query()
                ->with('city')
                ->orderBy('country')
                ->orderBy('place_name')
                ->get(),
        ];
    }
}
