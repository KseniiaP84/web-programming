<?php

declare(strict_types=1);

namespace App\Http\Controllers\Lab7;

use App\Http\Controllers\Controller;
use App\Http\Requests\Place\StorePlaceRequest;
use App\Http\Requests\Place\UpdatePlaceRequest;
use App\Models\AccessibilityFeature;
use App\Models\Category;
use App\Models\Place;
// use App\Models\User;
use App\Services\PlaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlaceWebController extends Controller
{
    public function index(): View
    {
        $places = Place::with(['category', 'user', 'accessibilityFeatures'])
            ->latest()
            ->paginate(10);

        return view('lab-7.places.index', compact('places'));
    }

    public function show(Place $place): View
    {
        $place->load(['category', 'user', 'accessibilityFeatures']);

        return view('lab-7.places.show', compact('place'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $features = AccessibilityFeature::orderBy('name')->get();

        return view('lab-7.places.create', compact(
            'categories',
            'features'
        ));
    }

    public function store(
        StorePlaceRequest $request,
        PlaceService $placeService
    ): RedirectResponse {
        $place = $placeService->create(
            $request->validated(),
            (int) $request->user()->id
        );

        return redirect()
            ->route('lab7.places.show', $place)
            ->with('success', 'Заклад успішно створено!');
    }

    public function edit(Place $place): View
    {

        $this->authorize('update', $place);

        $categories = Category::orderBy('name')->get();
        $features = AccessibilityFeature::orderBy('name')->get();

        $place->load('accessibilityFeatures');

        return view('lab-7.places.edit', compact(
            'place',
            'categories',
            'features'
        ));
    }

    public function update(
        UpdatePlaceRequest $request,
        Place $place,
        PlaceService $placeService
    ): RedirectResponse {
        $this->authorize('update', $place);

        $placeService->update(
            $place,
            $request->validated()
        );

        return redirect()
            ->route('lab7.places.show', $place)
            ->with('success', 'Інформацію про заклад оновлено!');
    }

    public function destroy(
        Place $place,
        PlaceService $placeService
    ): RedirectResponse {
        $this->authorize('delete', $place);

        $placeService->delete($place);

        return redirect()
            ->route('lab7.places.index')
            ->with('success', 'Заклад успішно видалено!');
    }
}
