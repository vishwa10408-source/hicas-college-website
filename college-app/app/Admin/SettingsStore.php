<?php

namespace App\Admin;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Reads and writes values inside site_settings by path:
 * 'department.hod.name' = group 'department', key 'hod', then ['name'] inside it.
 * Only the given paths change; everything else in a setting is kept as it was.
 */
class SettingsStore
{
    /**
     * @param  list<string>  $paths
     * @return array<string, mixed> path => value
     */
    public function get(array $paths): array
    {
        $data = $this->load($paths);

        return collect($paths)->mapWithKeys(fn ($path) => [$path => data_get($data, $path)])->all();
    }

    /**
     * @param  array<string, mixed>  $values  path => new value
     * @return array{0: array, 1: array} the affected settings before and after (to clean up uploads)
     */
    public function put(array $values): array
    {
        $before = $this->load(array_keys($values));
        $after = $before;
        foreach ($values as $path => $value) {
            $this->set($after, $path, $value);
        }

        DB::transaction(function () use ($before, $after) {
            foreach ($after as $group => $keys) {
                foreach ($keys as $key => $value) {
                    if (($before[$group][$key] ?? null) === $value) {
                        continue;
                    }
                    $setting = SiteSetting::query()->firstOrNew(['group' => $group, 'key' => $key]);
                    $setting->value = $value;
                    $setting->save();
                }
            }
        });

        return [$before, $after];
    }

    /** @return array<string, array<string, mixed>> group => key => value */
    private function load(array $paths): array
    {
        $pairs = collect($paths)->map(fn ($p) => array_slice(explode('.', $p), 0, 2))->unique(fn ($p) => implode('.', $p));

        $data = [];
        foreach ($pairs as [$group, $key]) {
            $setting = SiteSetting::query()->where(['group' => $group, 'key' => $key])->first();
            if (! $setting) {
                throw new RuntimeException("The website content is not in the database yet ({$group}.{$key}). Run: php artisan db:seed --class=ContentSeeder");
            }
            $data[$group][$key] = $setting->value;
        }

        return $data;
    }

    /** data_set that also works for keys containing dashes, without creating wildcards. */
    private function set(array &$data, string $path, mixed $value): void
    {
        $ref = &$data;
        foreach (explode('.', $path) as $segment) {
            if (! is_array($ref)) {
                $ref = [];
            }
            $ref = &$ref[$segment];
        }
        $ref = $value;
    }
}
