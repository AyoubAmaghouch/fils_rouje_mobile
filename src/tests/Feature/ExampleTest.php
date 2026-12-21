<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_root_redirects_guests_to_the_dashboard_route(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
    }
}
