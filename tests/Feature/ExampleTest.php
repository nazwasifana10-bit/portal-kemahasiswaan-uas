<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        config([
            'portal.admin.email' => 'admin@example.test',
            'portal.admin.password' => 'rahasia-uji-123',
        ]);

        $this->seed();

        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
