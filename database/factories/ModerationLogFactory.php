<?php

namespace Database\Factories;

use App\Models\Place;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModerationLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'moderator_id' => User::factory(),
            'place_id' => Place::factory(),
            'action' => fake()->randomElement([
                'approved',
                'rejected',
                'edited',
                'blocked',
            ]),
            'comment' => fake()->optional()->sentence(),
        ];
    }
}