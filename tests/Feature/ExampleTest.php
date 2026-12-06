<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        // Route '/' tidak ada di aplikasi ini; halaman publiknya adalah /login.
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}
