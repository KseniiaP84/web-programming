<?php

declare(strict_types=1);

namespace App\Services;

use App\Jobs\SendPlaceCreatedNotificationJob;
use App\Models\Place;
use Illuminate\Support\Facades\DB;

class PlaceService
{
    /**
     * Створення нового закладу.
     */
    public function create(array $data, int $userId): Place
    {
        $place = DB::transaction(function () use ($data, $userId) {
            $featureIds = $data['accessibility_feature_ids'] ?? [];
            unset($data['accessibility_feature_ids']);

            $place = Place::create([
                ...$data,
                'user_id' => $userId,
                'status' => 'pending',
            ]);

            $place->accessibilityFeatures()->sync(
                $this->prepareFeatureSyncData($featureIds)
            );

            return $place->load([
                'user',
                'category',
                'accessibilityFeatures',
            ]);
        });

        SendPlaceCreatedNotificationJob::dispatch($place);

        return $place;
    }

    /**
     * Оновлення закладу.
     */
    public function update(Place $place, array $data): Place
    {
        return DB::transaction(function () use ($place, $data) {
            if (array_key_exists('accessibility_feature_ids', $data)) {
                $featureIds = $data['accessibility_feature_ids'];

                unset($data['accessibility_feature_ids']);

                $place->accessibilityFeatures()->sync(
                    $this->prepareFeatureSyncData($featureIds)
                );
            }

            $place->update($data);

            return $place->fresh([
                'user',
                'category',
                'accessibilityFeatures',
            ]);
        });
    }

    /**
     * Видалення закладу.
     */
    public function delete(Place $place): void
    {
        DB::transaction(function () use ($place) {
            $place->delete();
        });
    }

    /**
     * Підготовка даних для синхронізації характеристик.
     */
    public function prepareFeatureSyncData(array $featureIds): array
    {
        $syncData = [];

        foreach ($featureIds as $featureId) {
            $syncData[$featureId] = [
                'is_available' => true,
            ];
        }

        return $syncData;
    }
}
