<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database: php artisan db:seed
     *
     * Only the real website content is seeded (non-destructive, see ContentSeeder).
     * No demo or test accounts are ever created here; admin accounts are made
     * with: php artisan admin:create
     */
    public function run(): void
    {
        $this->call(ContentSeeder::class);
    }
}
