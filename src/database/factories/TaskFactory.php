<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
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
            'project_id' => Project::factory(),
            'title' => fake()->sentence(5),
            'description' => fake()->optional()->sentence(),
            'status' => 'todo',
            'priority' => 'normal',
            'due_at' => fake()->dateTimeBetween('today', '+1 month')->format('Y-m-d'),
        ];
    }
}
