<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Place\StorePlaceRequest;
use App\Http\Requests\Place\UpdatePlaceRequest;
use App\Models\Place;
use App\Services\PlaceService;
// use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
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
    public function store(
        StorePlaceRequest $request,
        PlaceService $placeService
    ): JsonResponse {
        Gate::authorize('create', Place::class);

        $place = $placeService->create(
            $request->validated(),
            (int) $request->user()->id
        );

        return response()->json([
            'status' => 'success',
            'data' => $place,
        ], 201);
    }

    // Отримання одного закладу
    public function show(Place $place): JsonResponse
    {
        $place->load([
            'user',
            'category',
            'reviews',
            'accessibilityFeatures',
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $place,
        ], 200);
    }

    // Оновлення закладу
    public function update(
        UpdatePlaceRequest $request,
        Place $place,
        PlaceService $placeService
    ): JsonResponse {
        Gate::authorize('update', $place);

        $place = $placeService->update(
            $place,
            $request->validated()
        );

        return response()->json($place);
    }

    // Видалення закладу
    public function destroy(
        Place $place,
        PlaceService $placeService
    ): JsonResponse {
        Gate::authorize('delete', $place);

        $placeService->delete($place);

        return response()->json([
            'message' => 'Заклад успішно видалено.',
        ]);
    }
}
