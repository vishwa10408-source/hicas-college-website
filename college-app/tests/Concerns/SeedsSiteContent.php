<?php

namespace Tests\Concerns;

use Database\Seeders\ContentSeeder;

/**
 * Fills the test database with the website content before each test.
 *
 * Laravel's `protected $seed = true` only seeds when the shared in-memory test
 * database is first migrated, so it depends on which test happens to run first.
 * This runs inside each test's transaction instead (after RefreshDatabase), so
 * every test starts from the same content and its changes are rolled back.
 */
trait SeedsSiteContent
{
    protected function setUpSeedsSiteContent(): void
    {
        $this->seed(ContentSeeder::class);
    }
}
