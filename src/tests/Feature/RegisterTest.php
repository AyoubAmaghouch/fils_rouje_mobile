<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_registration_creates_and_authenticates_the_freelance(): void
    {
        $response = $this->post('/register', [
            'name' => 'Lina Freelance',
            'email' => 'lina@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Lina Freelance',
            'email' => 'lina@example.test',
        ]);
    }

    public function test_registration_rejects_a_short_password(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Lina Freelance',
            'email' => 'lina@example.test',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertRedirect('/register')
            ->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}
