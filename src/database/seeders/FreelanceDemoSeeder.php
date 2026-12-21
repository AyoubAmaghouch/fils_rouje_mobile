<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Quote;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class FreelanceDemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->firstOrFail();
        $client = Client::factory()->for($user)->create();
        $project = Project::factory()->for($user)->for($client)->create();
        $quote = Quote::factory()->for($user)->for($client)->for($project)->create();
        $invoice = Invoice::factory()
            ->for($user)
            ->for($client)
            ->for($project)
            ->for($quote)
            ->create(['status' => 'sent']);

        Task::factory()->for($user)->for($project)->count(3)->create();
        Payment::factory()->for($user)->for($invoice)->create();
    }
}
