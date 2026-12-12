<?php

namespace Tests;

use App\Support\SiteContent;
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

    /** @var array<string, mixed> content values set by setContent() */
    private array $contentOverrides = [];

    /**
     * Gives the page templates a different content value for this test, e.g.
     * setContent('department.programme_facts.intake', null).
     *
     * The website loads its content from the database on every request (M2), which
     * would replace a plain config()->set(). This applies the test value on top of the
     * database content, after it is loaded, the way an admin edit would show. (Saving
     * through the admin panel itself is covered by tests/Feature/Admin.)
     */
    protected function setContent(string $key, mixed $value): void
    {
        $this->contentOverrides[$key] = $value;
        config()->set($key, $value);

        $overrides = $this->contentOverrides;
        $this->app->instance(SiteContent::class, new class($overrides) extends SiteContent
        {
            public function __construct(private readonly array $overrides) {}

            public function apply(): void
            {
                parent::apply();
                foreach ($this->overrides as $key => $value) {
                    config()->set($key, $value);
                }
            }
        });
    }
}
