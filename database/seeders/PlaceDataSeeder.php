<?php

namespace Database\Seeders;

use App\Models\AccessibilityFeature;
use App\Models\Category;
use App\Models\ModerationLog;
use App\Models\Place;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlaceDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Створення користувачів
            $users = User::factory()->count(5)->create();

            // Створення категорій
            $categories = Category::factory()->count(5)->create();

            // Створення характеристик доступності
            $features = AccessibilityFeature::factory()
                ->count(8)
                ->create();

            // Створення закладів
            $places = collect();

            for ($i = 0; $i < 15; $i++) {
                $place = Place::factory()->create([
                    'user_id' => $users->random()->id,
                    'category_id' => $categories->random()->id,
                ]);

                $places->push($place);

                // Прив'язування характеристик доступності
                $selectedFeatures = $features->random(3);

                $pivotData = [];

                foreach ($selectedFeatures as $feature) {
                    $pivotData[$feature->id] = [
                        'is_available' => fake()->boolean(),
                        'details' => fake()->optional()->sentence(),
                    ];
                }

                $place->accessibilityFeatures()->attach($pivotData);

                // Створення двох відгуків для закладу
                Review::factory()->count(2)->create([
                    'user_id' => $users->random()->id,
                    'place_id' => $place->id,
                ]);
            }

            // Створення повідомлень про неточності
            Report::factory()->count(5)->create([
                'user_id' => $users->random()->id,
                'place_id' => $places->random()->id,
            ]);

            // Створення записів модерації
            ModerationLog::factory()->count(10)->create([
                'moderator_id' => $users->random()->id,
                'place_id' => $places->random()->id,
            ]);
        });
    }
}
