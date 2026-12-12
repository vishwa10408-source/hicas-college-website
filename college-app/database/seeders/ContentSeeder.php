<?php

namespace Database\Seeders;

use App\Support\SiteContent;
use Illuminate\Database\Seeder;

/**
 * Copies the website content from config/*.php into the database (module M2):
 *
 *     php artisan db:seed --class=ContentSeeder
 *
 * Non-destructive and safe to run again: it only adds settings that are missing
 * and only fills list tables that are still empty, so content edited in the
 * admin panel is never overwritten.
 */
class ContentSeeder extends Seeder
{
    public function run(SiteContent $content): void
    {
        $added = $content->seedFromFiles();

        if (! $this->command) {
            return;
        }

        if ($added === []) {
            $this->command->info('Content already in the database: nothing added, nothing changed.');

            return;
        }

        foreach ($added as $table => $count) {
            $this->command->line(sprintf('  %-20s %3d added', $table, $count));
        }
    }
}
