<?php

namespace App\Support;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\DepartmentEvent;
use App\Models\Download;
use App\Models\FacultyMember;
use App\Models\FeaturedEvent;
use App\Models\FestEvent;
use App\Models\GalleryPhoto;
use App\Models\LearningResource;
use App\Models\ManagementMember;
use App\Models\Newsletter;
use App\Models\Programme;
use App\Models\RankingItem;
use App\Models\Recruiter;
use App\Models\ResearchProfile;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * The website's content, stored in the database (module M2).
 *
 * The page templates read content with config('department.name'),
 * config('news.announcements') and so on. On every request, apply() loads the
 * content from the database and puts it in place of the config/*.php values, in
 * exactly the same shape, so the templates did not have to change.
 *
 * - Single values and nested structures live in site_settings (group + key).
 * - Lists live in their own tables (TABLE_KEYS below), managed in the admin panel.
 * - The built content is cached; any change to a content model clears the cache.
 * - If the database is unreachable or has not been filled yet (php artisan db:seed),
 *   the website keeps showing the config/*.php files instead of failing.
 */
class SiteContent
{
    public const CACHE_KEY = 'site-content';

    /**
     * Every content group (= former config file) with its top-level keys in their
     * original order. A test checks this matches the config files exactly.
     */
    public const LAYOUT = [
        'department' => [
            'name', 'short_name', 'programme', 'programme_short', 'college', 'city', 'college_founded',
            'trust_founded', 'department_founded', 'graduates_per_year', 'pg_programme', 'source_url',
            'programme_facts', 'vision', 'mission', 'hod', 'faculty', 'faculty_achievements', 'labs',
            'association', 'events', 'featured_events', 'contact', 'placement_stats', 'recruiters', 'links',
        ],
        'faculty_research' => ['checked', 'profiles'],
        'achievements' => ['source_url', 'categories', 'items'],
        'gallery' => ['source_url', 'categories', 'achievement_map', 'photos', 'hilaricas', 'spyder'],
        'news' => ['announcements', 'newsletters', 'downloads', 'resources'],
        'management' => ['trust', 'trust_founded', 'source', 'members'],
        'rankings' => ['title', 'group', 'source', 'items'],
        'spyder' => [
            'name', 'edition', 'tagline', 'organiser', 'about', 'date', 'venue', 'registration_deadline',
            'registration_url', 'certificate_url', 'website', 'email', 'submission_email', 'categories',
            'paper_tracks', 'events', 'schedule', 'prizes', 'results', 'faculty_coordinators', 'organisers', 'web_team',
        ],
        'hilaricas' => [
            'name', 'edition', 'tagline', 'type', 'college', 'date', 'start_time', 'registration_time', 'venue',
            'legacy_years', 'audience', 'intro', 'intro_photo', 'welcome', 'about', 'includes', 'registration',
            'links', 'email', 'logo', 'media', 'categories', 'events', 'general_rules', 'organisers', 'teams',
        ],
        // page text, banners and page photos (module M3, App\Support\PageContent)
        'pages' => [
            'home', 'about', 'faq', 'programme', 'faculty', 'facilities', 'events', 'spyder', 'hilaricas',
            'gallery', 'achievements', 'student-life', 'careers', 'news', 'contact', 'site',
        ],
    ];

    /** Keys whose value comes from a table instead of site_settings. */
    public const TABLE_KEYS = [
        'department.programme', 'department.programme_short', 'department.pg_programme', 'department.programme_facts',
        'department.faculty', 'department.events', 'department.featured_events', 'department.recruiters',
        'faculty_research.profiles', 'achievements.items',
        'gallery.photos', 'gallery.hilaricas', 'gallery.spyder',
        'news.announcements', 'news.newsletters', 'news.downloads', 'news.resources',
        'management.members', 'rankings.items', 'spyder.events', 'hilaricas.events',
    ];

    /** Loads the content (cached) and makes config('department...') etc. return it. */
    public function apply(): void
    {
        try {
            $content = Cache::rememberForever(self::CACHE_KEY, fn () => $this->build());
        } catch (Throwable $e) {
            report($e);   // logged; visitors keep seeing the config/*.php content

            return;
        }

        if ($content === []) {
            return;       // database not filled yet: keep the config/*.php content
        }

        config($content);
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Builds every content group from the database, in the original config shape.
     * Returns [] when the content has not been copied into the database yet.
     *
     * @return array<string, array<string, mixed>>
     */
    public function build(): array
    {
        if (! SiteSetting::query()->exists()) {
            return [];
        }

        $settings = [];
        foreach (SiteSetting::query()->get() as $setting) {
            $settings[$setting->group][$setting->key] = $setting->value;
        }

        $programmes = Programme::query()->get()->keyBy('type');

        $content = [];
        foreach (self::LAYOUT as $group => $keys) {
            foreach ($keys as $key) {
                $content[$group][$key] = in_array("{$group}.{$key}", self::TABLE_KEYS, true)
                    ? $this->fromTable($group, $key, $programmes)
                    // a setting missing from the database falls back to the config file value
                    : (array_key_exists($key, $settings[$group] ?? [])
                        ? ($group === 'pages' ? self::withMissingKeys($settings[$group][$key], $this->fileValue($group, $key)) : $settings[$group][$key])
                        : $this->fileValue($group, $key));
            }
        }

        return $content;
    }

    /** @param Collection<string, Programme> $programmes */
    private function fromTable(string $group, string $key, Collection $programmes): mixed
    {
        $ug = $programmes->get(Programme::UG);
        $list = fn (string $model) => $model::query()->ordered()->get()->map->toContent()->all();

        return match ("{$group}.{$key}") {
            'department.programme' => $ug?->name,
            'department.programme_short' => $ug?->short_name,
            'department.programme_facts' => $ug?->facts(),
            'department.pg_programme' => $programmes->get(Programme::PG)?->name,
            'department.faculty' => $list(FacultyMember::class),
            'department.events' => $list(DepartmentEvent::class),
            'department.featured_events' => $list(FeaturedEvent::class),
            'department.recruiters' => $list(Recruiter::class),
            'faculty_research.profiles' => ResearchProfile::query()->ordered()->get()
                ->mapWithKeys(fn (ResearchProfile $p) => [$p->vidwan_id => $p->toContent()])->all(),
            'achievements.items' => $list(Achievement::class),
            'gallery.photos', 'gallery.hilaricas', 'gallery.spyder' => GalleryPhoto::query()
                ->where('collection', $key)->ordered()->get()->map->toContent()->all(),
            'news.announcements' => $list(Announcement::class),
            'news.newsletters' => $list(Newsletter::class),
            'news.downloads' => $list(Download::class),
            'news.resources' => $list(LearningResource::class),
            'management.members' => $list(ManagementMember::class),
            'rankings.items' => $list(RankingItem::class),
            'spyder.events', 'hilaricas.events' => FestEvent::query()
                ->where('festival', $group)->ordered()->get()->map->toContent()->all(),
        };
    }

    // ---- copying the config files into the database (ContentSeeder) ---------------

    /**
     * Copies the content of the config/*.php files into the database.
     * Never overwrites: a setting is only added when it is missing, and a list
     * table is only filled when it is still empty. Safe to run more than once.
     *
     * @return array<string, int> what was added, e.g. ['site_settings' => 70, 'faculty_members' => 14]
     */
    public function seedFromFiles(): array
    {
        $added = [];

        DB::transaction(function () use (&$added) {
            foreach (self::LAYOUT as $group => $keys) {
                $file = $this->file($group);

                foreach ($keys as $key) {
                    if (in_array("{$group}.{$key}", self::TABLE_KEYS, true)) {
                        continue;
                    }
                    $setting = SiteSetting::query()->firstOrCreate(['group' => $group, 'key' => $key], ['value' => $file[$key]]);
                    if ($setting->wasRecentlyCreated) {
                        $added['site_settings'] = ($added['site_settings'] ?? 0) + 1;
                    } elseif ($group === 'pages') {
                        // page text gained new sections: add only the missing parts, keep every stored value
                        $merged = self::withMissingKeys($setting->value, $file[$key]);
                        if ($merged !== $setting->value) {
                            $setting->value = $merged;
                            $setting->save();
                            $added['page text sections'] = ($added['page text sections'] ?? 0) + 1;
                        }
                    }
                }
            }

            $department = $this->file('department');
            $this->fillTable($added, Programme::class, [
                ['type' => Programme::UG, 'name' => $department['programme'], 'short_name' => $department['programme_short'], 'sort_order' => 1]
                + $department['programme_facts'],
                // the config only names the PG programme; no other details are published yet
                ['type' => Programme::PG, 'name' => $department['pg_programme'], 'sort_order' => 2],
            ]);

            $this->fillTable($added, FacultyMember::class, $this->rows($department['faculty'], FacultyMember::fromContent(...)));
            $this->fillTable($added, DepartmentEvent::class, $this->rows($department['events'], DepartmentEvent::fromContent(...)));
            $this->fillTable($added, FeaturedEvent::class, $this->rows($department['featured_events'], FeaturedEvent::fromContent(...)));
            $this->fillTable($added, Recruiter::class, $this->rows($department['recruiters'], Recruiter::fromContent(...)));

            $profiles = $this->file('faculty_research')['profiles'];
            $ids = array_keys($profiles);
            $this->fillTable($added, ResearchProfile::class, $this->rows(
                array_values($profiles),
                fn (array $profile, int $i) => ResearchProfile::fromContent($ids[$i - 1], $profile, $i),
            ));

            $this->fillTable($added, Achievement::class, $this->rows($this->file('achievements')['items'], Achievement::fromContent(...)));

            $gallery = $this->file('gallery');
            $this->fillTable($added, GalleryPhoto::class, array_merge(...array_map(
                fn (string $collection) => $this->rows($gallery[$collection], fn ($item, $i) => GalleryPhoto::fromContent($collection, $item, $i)),
                GalleryPhoto::COLLECTIONS,
            )));

            $news = $this->file('news');
            $this->fillTable($added, Announcement::class, $this->rows($news['announcements'], Announcement::fromContent(...)));
            $this->fillTable($added, Newsletter::class, $this->rows($news['newsletters'], Newsletter::fromContent(...)));
            $this->fillTable($added, Download::class, $this->rows($news['downloads'], Download::fromContent(...)));
            $this->fillTable($added, LearningResource::class, $this->rows($news['resources'], LearningResource::fromContent(...)));

            $this->fillTable($added, ManagementMember::class, $this->rows($this->file('management')['members'], ManagementMember::fromContent(...)));
            $this->fillTable($added, RankingItem::class, $this->rows($this->file('rankings')['items'], RankingItem::fromContent(...)));

            $this->fillTable($added, FestEvent::class, array_merge(...array_map(
                fn (string $festival) => $this->rows($this->file($festival)['events'], fn ($item, $i) => FestEvent::fromContent($festival, $item, $i)),
                FestEvent::FESTIVALS,
            )));
        });

        self::flush();

        return $added;
    }

    /**
     * $stored with every key of $defaults that it does not have yet (recursively, for
     * named keys only). Stored values, including edited lists, are never changed.
     */
    public static function withMissingKeys(mixed $stored, mixed $defaults): mixed
    {
        if (! is_array($stored) || ! is_array($defaults) || array_is_list($defaults)) {
            return $stored;
        }

        $result = [];
        foreach ($defaults as $k => $default) {      // the file's order, so new sections sit where they belong
            $result[$k] = array_key_exists($k, $stored) ? self::withMissingKeys($stored[$k], $default) : $default;
        }

        return $result + $stored;                     // keys only in the database are kept too
    }

    /** Maps a list to table rows with sort_order 1, 2, 3 ... in the original order. */
    private function rows(array $items, callable $map): array
    {
        $rows = [];
        foreach (array_values($items) as $i => $item) {
            $rows[] = $map($item, $i + 1);
        }

        return $rows;
    }

    /** @param class-string<Model> $model */
    private function fillTable(array &$added, string $model, array $rows): void
    {
        if ($rows === [] || $model::query()->exists()) {
            return;   // already filled (maybe edited in the admin panel): never overwrite
        }

        foreach ($rows as $row) {
            $model::query()->create($row);
        }

        $table = (new $model)->getTable();
        $added[$table] = ($added[$table] ?? 0) + count($rows);
    }

    /** The original content file, read directly (not through the database overlay). */
    public function file(string $group): array
    {
        return require config_path("{$group}.php");
    }

    private function fileValue(string $group, string $key): mixed
    {
        return $this->file($group)[$key] ?? null;
    }
}
