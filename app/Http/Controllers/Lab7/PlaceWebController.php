<?php

declare(strict_types=1);

namespace App\Http\Controllers\Lab7;

use App\Http\Controllers\Controller;
use App\Models\AccessibilityFeature;
use App\Models\Category;
use App\Models\Place;
// use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'accessibility_description' => ['required', 'string', 'max:1000'],
            'accessibility_feature_ids' => ['nullable', 'array'],
            'accessibility_feature_ids.*' => [
                'integer',
                'exists:accessibility_features,id',
            ],
        ]);

        $featureIds = $validated['accessibility_feature_ids'] ?? [];
        unset($validated['accessibility_feature_ids']);

        $place = DB::transaction(function () use (
            $validated,
            $featureIds,
            $request
        ): Place {
            $place = Place::create([
                ...$validated,
                'user_id' => $request->user()->id,
                'status' => 'pending',
            ]);

            $syncData = [];

            foreach ($featureIds as $featureId) {
                $syncData[$featureId] = [
                    'is_available' => true,
                ];
            }

            $place->accessibilityFeatures()->sync($syncData);

            return $place;
        });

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

    public function update(Request $request, Place $place): RedirectResponse
    {
        $this->authorize('update', $place);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'accessibility_description' => ['required', 'string', 'max:1000'],
            'accessibility_feature_ids' => ['nullable', 'array'],
            'accessibility_feature_ids.*' => [
                'integer',
                'exists:accessibility_features,id',
            ],
        ]);

        $featureIds = $validated['accessibility_feature_ids'] ?? [];
        unset($validated['accessibility_feature_ids']);

        DB::transaction(function () use (
            $place,
            $validated,
            $featureIds
        ): void {
            $place->update($validated);
            $syncData = [];

            foreach ($featureIds as $featureId) {
                $syncData[$featureId] = [
                    'is_available' => true,
                ];
            }

            $place->accessibilityFeatures()->sync($syncData);
        });

        return redirect()
            ->route('lab7.places.show', $place)
            ->with('success', 'Інформацію про заклад оновлено!');
    }

    public function destroy(Place $place): RedirectResponse
    {
        $this->authorize('delete', $place);
        $place->delete();

        return redirect()
            ->route('lab7.places.index')
            ->with('success', 'Заклад успішно видалено!');
    }
}
