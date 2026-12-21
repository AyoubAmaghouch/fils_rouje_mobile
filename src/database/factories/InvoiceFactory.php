<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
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
            'quote_id' => Quote::factory(),
            'number' => 'FAC-'.fake()->unique()->numerify('######'),
            'status' => 'draft',
            'issued_at' => fake()->date(),
            'due_at' => fake()->dateTimeBetween('+1 day', '+2 months')->format('Y-m-d'),
            'currency' => 'MAD',
            'subtotal' => '1000.00',
            'tax_amount' => '0.00',
            'total_amount' => '1000.00',
            'line_items' => [['description' => 'Prestation', 'quantity' => 1, 'unit_price' => '1000.00']],
        ];
    }
}
