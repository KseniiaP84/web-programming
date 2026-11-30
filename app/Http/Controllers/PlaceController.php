<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Place;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
    public function store(Request $request): JsonResponse
    {
        $owner = User::find($request->header('X-Place-Owner-ID'));

        if (! $owner) {
            return response()->json([
                'status' => 'error',
                'message' => 'Користувача не знайдено.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'accessibility_description' => ['required', 'string', 'max:1000'],
            'accessibility_feature_ids' => ['sometimes', 'array'],
            'accessibility_feature_ids.*' => [
                'integer',
                'exists:accessibility_features,id',
            ],
        ]);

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

            $place->accessibilityFeatures()->sync($featureIds);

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
    public function update(Request $request, string $id): JsonResponse
    {
        $place = Place::find($id);

        if (! $place) {
            return response()->json([
                'status' => 'error',
                'message' => 'Заклад не знайдено.',
            ], 404);
        }

        if ((int) $request->header('X-Place-Owner-ID') !== $place->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Недостатньо прав для редагування закладу.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:255'],
            'category_id' => ['sometimes', 'required', 'exists:categories,id'],
            'address' => ['sometimes', 'required', 'string', 'max:255'],
            'city' => ['sometimes', 'required', 'string', 'max:100'],
            'accessibility_description' => [
                'sometimes',
                'required',
                'string',
                'max:1000',
            ],
            'accessibility_feature_ids' => ['sometimes', 'array'],
            'accessibility_feature_ids.*' => [
                'integer',
                'exists:accessibility_features,id',
            ],
        ]);

        $featureIds = $validated['accessibility_feature_ids'] ?? null;

        unset($validated['accessibility_feature_ids']);

        DB::transaction(function () use ($place, $validated, $featureIds) {
            $place->update($validated);

            if ($featureIds !== null) {
                $place->accessibilityFeatures()->sync($featureIds);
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

        if ((int) request()->header('X-Place-Owner-ID') !== $place->user_id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Недостатньо прав для видалення закладу.',
            ], 403);
        }

        $place->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Заклад успішно видалено.',
        ], 200);
    }
}
