<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Project;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Quote>
 */
class QuoteFactory extends Factory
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
            'project_id' => Project::factory(),
            'number' => 'DEV-'.fake()->unique()->numerify('######'),
            'status' => 'draft',
            'issued_at' => fake()->date(),
            'valid_until' => fake()->dateTimeBetween('+1 day', '+1 month')->format('Y-m-d'),
            'currency' => 'MAD',
            'subtotal' => '1000.00',
            'tax_amount' => '0.00',
            'total_amount' => '1000.00',
            'line_items' => [['description' => 'Prestation', 'quantity' => 1, 'unit_price' => '1000.00']],
        ];
    }
}
