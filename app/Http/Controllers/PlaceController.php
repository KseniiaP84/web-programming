<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StorePlaceRequest;
use App\Http\Requests\UpdatePlaceRequest;
use App\Models\Place;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PlaceController extends Controller
{
    // Отримання всіх закладів
    public function index(): JsonResponse
    {
        $places = Place::with([
            'user',
            'category',
            'reviews',
            'accessibilityFeatures',
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $places,
        ], 200);
    }

    // Створення нового закладу
    public function store(StorePlaceRequest $request): JsonResponse
    {
        Gate::authorize('create', Place::class);

        $owner = $request->user();

        $validated = $request->validated();

        $featureIds = $validated['accessibility_feature_ids'] ?? [];

        unset($validated['accessibility_feature_ids']);

        $place = DB::transaction(function () use (
            $validated,
            $owner,
            $featureIds
        ) {
            $place = Place::create(array_merge($validated, [
                'user_id' => $owner->id,
                'status' => 'pending',
            ]));

            $syncData = [];

            foreach ($featureIds as $featureId) {
                $syncData[$featureId] = [
                    'is_available' => true,
                ];
            }

            $place->accessibilityFeatures()->sync($syncData);

            return $place;
        });

        return response()->json([
            'status' => 'created',
            'message' => 'Заклад додано та передано на модерацію.',
            'data' => $place->load([
                'user',
                'category',
                'accessibilityFeatures',
            ]),
        ], 201);
    }

    // Отримання одного закладу
    public function show(string $id): JsonResponse
    {
        $place = Place::with([
            'user',
            'category',
            'reviews',
            'accessibilityFeatures',
        ])->find($id);

        if (! $place) {
            return response()->json([
                'status' => 'error',
                'message' => 'Заклад не знайдено.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $place,
        ], 200);
    }

    // Оновлення закладу
    public function update(UpdatePlaceRequest $request, string $id): JsonResponse
    {
        $place = Place::find($id);

        if (! $place) {
            return response()->json([
                'status' => 'error',
                'message' => 'Заклад не знайдено.',
            ], 404);
        }

        Gate::authorize('update', $place);

        $validated = $request->validated();

        $featureIds = $validated['accessibility_feature_ids'] ?? null;

        unset($validated['accessibility_feature_ids']);

        DB::transaction(function () use ($place, $validated, $featureIds) {
            $place->update($validated);

            if ($featureIds !== null) {
                $syncData = [];

                foreach ($featureIds as $featureId) {
                    $syncData[$featureId] = [
                        'is_available' => true,
                    ];
                }

                $place->accessibilityFeatures()->sync($syncData);
            }
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Інформацію про заклад оновлено.',
            'data' => $place->fresh()->load([
                'user',
                'category',
                'reviews',
                'accessibilityFeatures',
            ]),
        ], 200);
    }

    // Видалення закладу
    public function destroy(string $id): JsonResponse
    {
        $place = Place::find($id);

        if (! $place) {
            return response()->json([
                'status' => 'error',
                'message' => 'Заклад не знайдено.',
            ], 404);
        }

        Gate::authorize('delete', $place);

        $place->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Заклад успішно видалено.',
        ], 200);
    }
}
