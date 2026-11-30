<?php

namespace Database\Factories;

use App\Models\Place;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReportFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'place_id' => Place::factory(),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement([
                'pending',
                'reviewed',
                'rejected',
            ]),
            'moderator_comment' => fake()->optional()->sentence(),
        ];
    }
}
