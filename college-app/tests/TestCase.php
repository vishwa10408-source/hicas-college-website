<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Safety guard: tests may only ever run against the throw-away in-memory
     * SQLite database from phpunit.xml, never the real MySQL database.
     *
     * This runs right after the app is created and before RefreshDatabase can
     * wipe anything. If the config is cached (php artisan config:cache /
     * optimize), the cached MySQL settings could otherwise be used instead,
     * so the run stops here with a clear message.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $default = $app['config']->get('database.default');
        $database = $app['config']->get("database.connections.{$default}.database");

        if ($default !== 'sqlite' || $database !== ':memory:') {
            throw new RuntimeException(
                "Tests stopped: they would use the '{$default}' database '{$database}' instead of the in-memory test database. "
                .'Run "php artisan config:clear" and try again.'
            );
        }

        return $app;
    }
}
