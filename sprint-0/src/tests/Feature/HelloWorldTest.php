<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_route_renders_hello_world_page(): void
    {
        $response = $this->get('/hello');

        $response->assertOk();
        $response->assertSeeText('Hello, World!');
    }
}
