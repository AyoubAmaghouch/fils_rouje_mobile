<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_the_authenticated_users_projects(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownerClient = Client::factory()->for($owner)->create(['name' => 'Client A']);
        $otherClient = Client::factory()->for($otherUser)->create(['name' => 'Client B']);

        Project::factory()->for($owner)->for($ownerClient)->create([
            'name' => 'Site vitrine',
            'status' => 'in_progress',
        ]);
        Project::factory()->for($otherUser)->for($otherClient)->create([
            'name' => 'Projet privé',
            'status' => 'in_progress',
        ]);

        $response = $this->actingAs($owner)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Bonjour, '.$owner->name)
            ->assertSee('Projets actifs')
            ->assertViewHas('summary', [
                'active_projects' => 1,
                'upcoming_tasks' => 0,
                'pending_quotes' => 0,
                'overdue_invoices' => 0,
            ]);
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
