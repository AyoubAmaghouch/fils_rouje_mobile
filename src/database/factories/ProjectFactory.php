<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'client_id' => Client::factory(),
            'name' => fake()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'status' => 'planned',
            'starts_at' => fake()->date(),
            'due_at' => fake()->dateTimeBetween('+1 day', '+3 months')->format('Y-m-d'),
            'budget' => fake()->randomFloat(2, 100, 100000),
            'currency' => 'MAD',
        ];
    }
}
