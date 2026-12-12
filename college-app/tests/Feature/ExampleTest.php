<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    // pages are built from the database, filled with the real content (DatabaseSeeder -> ContentSeeder)
    use RefreshDatabase;
    use SeedsSiteContent;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
