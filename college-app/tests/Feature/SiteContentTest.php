<?php

namespace Tests\Feature;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\FacultyMember;
use App\Models\FestEvent;
use App\Models\GalleryPhoto;
use App\Models\Programme;
use App\Models\ResearchProfile;
use App\Models\SiteSetting;
use App\Support\SiteContent;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/** Module M2: website content stored in the database, identical to config/*.php. */
class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    private function content(): SiteContent
    {
        return app(SiteContent::class);
    }

    public function test_the_layout_lists_every_key_of_every_content_file_in_order(): void
    {
        foreach (SiteContent::LAYOUT as $group => $keys) {
            $this->assertSame(array_keys($this->content()->file($group)), $keys, "Layout of {$group} differs from config/{$group}.php");
        }
        foreach (SiteContent::TABLE_KEYS as $key) {
            [$group, $name] = explode('.', $key);
            $this->assertContains($name, SiteContent::LAYOUT[$group], "{$key} is not in the layout");
        }
    }

    public function test_database_content_is_strictly_identical_to_the_config_files(): void
    {
        $this->seed(ContentSeeder::class);

        $built = $this->content()->build();

        $this->assertSame(array_keys(SiteContent::LAYOUT), array_keys($built));
        foreach (array_keys(SiteContent::LAYOUT) as $group) {
            // assertSame: same values, same types (int vs string, null), same order
            $this->assertSame($this->content()->file($group), $built[$group], "Group {$group} is not identical");
        }
    }

    public function test_every_list_entry_is_stored_once_nothing_missing_or_duplicated(): void
    {
        $this->seed(ContentSeeder::class);
        $file = fn (string $g) => $this->content()->file($g);

        $expected = [
            'faculty_members' => count($file('department')['faculty']),
            'department_events' => count($file('department')['events']),
            'featured_events' => count($file('department')['featured_events']),
            'recruiters' => count($file('department')['recruiters']),
            'research_profiles' => count($file('faculty_research')['profiles']),
            'achievements' => count($file('achievements')['items']),
            'gallery_photos' => count($file('gallery')['photos']) + count($file('gallery')['hilaricas']) + count($file('gallery')['spyder']),
            'announcements' => count($file('news')['announcements']),
            'newsletters' => count($file('news')['newsletters']),
            'downloads' => count($file('news')['downloads']),
            'learning_resources' => count($file('news')['resources']),
            'management_members' => count($file('management')['members']),
            'ranking_items' => count($file('rankings')['items']),
            'fest_events' => count($file('spyder')['events']) + count($file('hilaricas')['events']),
            'programmes' => 2,
            'site_settings' => array_sum(array_map(
                fn ($g) => count(array_filter(SiteContent::LAYOUT[$g], fn ($k) => ! in_array("{$g}.{$k}", SiteContent::TABLE_KEYS, true))),
                array_keys(SiteContent::LAYOUT),
            )),
        ];

        foreach ($expected as $table => $count) {
            $this->assertSame($count, DB::table($table)->count(), "{$table} row count");
        }

        // no duplicates by natural key
        $this->assertSame(FacultyMember::count(), FacultyMember::distinct()->count('name'));
        $this->assertSame(Achievement::count(), Achievement::distinct()->count('slug'));
        $this->assertSame(GalleryPhoto::count(), GalleryPhoto::query()->distinct()->count('image_lg'));
        $this->assertSame(32, Achievement::count());
        $this->assertSame(14, FacultyMember::count());
        $this->assertSame(9, ResearchProfile::count());
    }

    public function test_seeding_again_adds_nothing_and_never_overwrites_edits(): void
    {
        $this->seed(ContentSeeder::class);
        $counts = fn () => collect(['site_settings', 'faculty_members', 'achievements', 'gallery_photos', 'fest_events', 'programmes'])
            ->mapWithKeys(fn ($t) => [$t => DB::table($t)->count()])->all();
        $first = $counts();

        FacultyMember::query()->ordered()->first()->update(['designation' => 'Edited in admin']);
        SiteSetting::where(['group' => 'department', 'key' => 'vision'])->first()->update(['value' => 'Edited vision']);

        $this->assertSame([], $this->content()->seedFromFiles());
        $this->assertSame($first, $counts());
        $this->assertSame('Edited in admin', FacultyMember::query()->ordered()->first()->designation);
        $this->assertSame('Edited vision', SiteSetting::where(['group' => 'department', 'key' => 'vision'])->first()->value);
    }

    public function test_pages_show_content_from_the_database(): void
    {
        $this->seed(ContentSeeder::class);

        $member = FacultyMember::query()->ordered()->first();
        $member->update(['name' => 'Dr. Database Check']);
        SiteSetting::where(['group' => 'department', 'key' => 'vision'])->first()->update(['value' => 'Vision text from the database.']);
        Announcement::query()->ordered()->first()->update(['title' => 'Announcement from the database']);
        Programme::where('type', 'ug')->first()->update(['intake' => '999 seats']);
        FestEvent::where('festival', 'hilaricas')->ordered()->first()->update(['name' => 'Event From DB']);

        $this->get('/faculty')->assertOk()->assertSee('Dr. Database Check')->assertDontSee('Dr. M. Hemalatha');
        $this->get('/about')->assertOk()->assertSee('Vision text from the database.');
        $this->get('/news')->assertOk()->assertSee('Announcement from the database');
        $this->get('/programme')->assertOk()->assertSee('999 seats');
        $this->get('/hilaricas')->assertOk()->assertSee('Event From DB');
    }

    public function test_saving_content_clears_the_cache_so_the_next_visit_is_current(): void
    {
        $this->seed(ContentSeeder::class);

        $this->get('/faculty')->assertOk();
        $this->assertTrue(Cache::has(SiteContent::CACHE_KEY));

        FacultyMember::query()->ordered()->first()->update(['name' => 'Renamed Teacher']);
        $this->assertFalse(Cache::has(SiteContent::CACHE_KEY));

        $this->get('/faculty')->assertSee('Renamed Teacher');
    }

    public function test_deleting_an_entry_removes_it_from_the_website(): void
    {
        $this->seed(ContentSeeder::class);
        $photo = GalleryPhoto::where('collection', 'spyder')->ordered()->first();

        $this->get('/gallery')->assertSee($photo->image_sm);
        $photo->delete();
        $this->get('/gallery')->assertDontSee($photo->image_sm);
    }

    public function test_an_empty_database_falls_back_to_the_config_files(): void
    {
        // tables exist but nothing has been copied in yet
        $this->get('/faculty')->assertOk()->assertSee('Dr. M. Hemalatha');
        $this->get('/')->assertOk();
    }

    public function test_a_database_error_does_not_break_the_website(): void
    {
        $this->seed(ContentSeeder::class);
        Schema::drop('faculty_members');   // simulate a broken database
        SiteContent::flush();

        // the error is logged and the page falls back to the config/*.php content
        $this->get('/faculty')->assertOk()->assertSee('Dr. M. Hemalatha');
    }
}
