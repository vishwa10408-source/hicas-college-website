<?php

namespace Tests\Feature;

use App\Support\SiteLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

/**
 * Content taken from the department's SPYDER website (events, achievements, gallery,
 * recruiters) and the pages built on it: Events, Gallery, Achievements, News, Student Corner.
 */
class DepartmentContentTest extends TestCase
{
    // pages are built from the database, filled with the real content (DatabaseSeeder -> ContentSeeder)
    use RefreshDatabase;
    use SeedsSiteContent;

    // ---- Every configured photo exists --------------------------------------------

    public function test_every_photo_in_the_config_files_exists(): void
    {
        $paths = [];
        foreach (config('gallery.spyder') as $photo) {
            $paths[] = $photo['image']['sm'];
            $paths[] = $photo['image']['lg'];
        }
        foreach (config('gallery.photos') as $photo) {
            $paths[] = $photo['image']['sm'];
            $paths[] = $photo['image']['lg'];
        }
        foreach (config('achievements.items') as $item) {
            $paths[] = $item['image']['sm'];
            $paths[] = $item['image']['lg'];
        }
        foreach (config('department.recruiters') as $company) {
            if ($company['logo']) {
                $paths[] = $company['logo'];
            }
        }
        foreach (config('spyder.web_team.members') as $member) {
            if ($member['photo']) {
                $paths[] = $member['photo'];
            }
        }

        $this->assertGreaterThan(100, count($paths));
        foreach ($paths as $path) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_achievements_are_complete_and_use_known_categories(): void
    {
        $categories = config('achievements.categories');
        $slugs = [];

        foreach (config('achievements.items') as $item) {
            foreach (['slug', 'date', 'category', 'title', 'result', 'people', 'event', 'text'] as $key) {
                $this->assertNotEmpty($item[$key], "{$item['slug']} is missing {$key}");
            }
            $this->assertArrayHasKey($item['category'], $categories, $item['slug']);
            $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $item['date']);
            $slugs[] = $item['slug'];
        }
        $this->assertSame(count($slugs), count(array_unique($slugs)), 'Achievement slugs must be unique (they are page anchors).');
    }

    // ---- Events / SPYDER -------------------------------------------------------------

    public function test_events_page_shows_spyder_with_rules_schedule_prizes_and_organisers(): void
    {
        $html = $this->get('/events')->assertOk()->getContent();

        foreach (['Paper Presentation', 'Ideathon', 'Debugging', 'Web Designing', 'Poster Designing', 'Biz Masters'] as $event) {
            $this->assertStringContainsString($event, $html);
        }
        // six cards, each with its rules in a <details> that works without JavaScript
        $this->assertSame(6, substr_count($html, '<li class="event-card"'));
        $this->assertSame(6, substr_count($html, '<ol class="rules">'));

        $this->assertStringContainsString('F Block, Bharathiyar Hall', $html);
        $this->assertStringContainsString('<time datetime="2026-09-09">9 September 2026</time>', $html);
        $this->assertStringContainsString('09:30 - 10:00', $html);
        $this->assertStringContainsString('medal--gold', $html);
        $this->assertStringContainsString('Mr. Cheralathan R.V', $html);
        $this->assertStringContainsString('Generative AI Systems', $html);

        // one card per SPYDER edition in the gallery
        $this->assertSame(7, substr_count($html, 'class="hl-card__title">SPYDER '));
    }

    public function test_spyder_status_and_buttons_follow_the_dates(): void
    {
        $this->travelTo('2026-12-10');
        $this->get('/events')
            ->assertSee('status-pill is-past', false)
            ->assertSee('Get your e-certificate')
            ->assertDontSee('Register now');

        $this->travelTo('2026-08-01');
        $this->get('/events')
            ->assertSee('status-pill is-upcoming', false)
            ->assertSee('Register now')
            ->assertSee('data-countdown="2026-09-09T09:30:00+05:30"', false);
    }

    // ---- Gallery -------------------------------------------------------------------------

    public function test_gallery_shows_every_genuine_photo_with_filters(): void
    {
        $html = $this->get('/gallery')->assertOk()->getContent();

        // the filterable grid holds the department photos; the two event albums are separate
        // sections (a featured event poster already in an album is listed only there)
        $albumFiles = collect(config('gallery.hilaricas'))->merge(config('gallery.spyder'))->pluck('image.lg')->all();
        $features = collect(config('department.featured_events'))->reject(fn ($f) => in_array($f['image'], $albumFiles, true))->count();
        $expected = count(config('achievements.items')) + $features + count(config('gallery.photos'));
        $this->assertSame($expected, substr_count($html, 'data-gx-item data-category='));
        $albums = count(config('gallery.hilaricas')) + count(config('gallery.spyder'));
        $this->assertSame($expected + $albums, substr_count($html, '<a class="gx-tile'));

        // filters hidden until gallery.js shows them, "All" pressed first
        $this->assertMatchesRegularExpression('#<div class="gx-filters" data-gx-filters hidden>#', $html);
        $this->assertStringContainsString('data-gx-filter="all" aria-pressed="true"', $html);
        $this->assertStringNotContainsString('data-gx-filter="spyder"', $html); // SPYDER has its own section now
        $this->assertStringContainsString('<ul class="gx-grid" data-gx-grid>', $html);
        $this->assertStringContainsString('<dialog class="gx-viewer" data-gx-viewer', $html);
        $this->assertStringContainsString('js/gallery.js', $html);
        $this->assertStringContainsString('js/photo-viewer.js', $html);

        // the gallery has its own viewer, so the shared site.js viewer is not attached to it
        $this->assertStringNotContainsString('data-gallery', $html);

        // a filter appears only when it has photos (no workshop photos yet = no empty filter)
        foreach (config('gallery.categories') as $key => $label) {
            $hasPhotos = str_contains($html, 'data-category="'.$key.'"');
            $this->assertSame($hasPhotos, str_contains($html, 'data-gx-filter="'.$key.'"'), $key);
        }
        $this->assertStringNotContainsString('data-gx-filter="workshops"', $html);

        // only real photos: no empty album slots or placeholder labels
        $this->assertStringNotContainsString('photo-slot', $html);
        $this->assertStringNotContainsString('to be added', $html);
    }

    public function test_gallery_shows_a_new_album_once_photos_are_added(): void
    {
        $this->setContent('gallery.photos', array_merge(config('gallery.photos'), [[
            'category' => 'workshops', 'date' => '2026-08-20', 'event' => 'Cloud computing workshop',
            'caption' => 'Students during the hands-on session',
            'image' => ['sm' => 'assets/images/site/seminar-hall.jpg', 'lg' => 'assets/images/site/seminar-hall.jpg', 'w' => 1400, 'h' => 933],
        ]]));

        $html = $this->get('/gallery')->assertOk()->getContent();

        $this->assertStringContainsString('data-gx-filter="workshops" aria-pressed="false">Workshops &amp; Seminars <span>1</span>', $html);
        $this->assertStringContainsString('data-meta="Cloud computing workshop · August 2026"', $html);
    }

    // ---- Achievements ---------------------------------------------------------------------

    public function test_achievements_page_lists_every_item_grouped_by_year(): void
    {
        $html = $this->get('/achievements')->assertOk()->getContent();
        $items = config('achievements.items');

        $this->assertSame(count($items), substr_count($html, '<li class="ach-card"'));
        $this->assertStringContainsString('id="best-department-2020"', $html);
        $this->assertStringContainsString('<h3 id="year-2026">2026</h3>', $html);
        $this->assertStringContainsString('<h3 id="year-2019">2019</h3>', $html);
        $this->assertStringContainsString('data-filter-bar="achievements" hidden', $html);
        $this->assertStringContainsString('Smart India Hackathon 2024 finalists', $html);

        // recruiters shown; no placement numbers until verified figures are added
        $this->assertStringContainsString('alt="Infosys"', $html);
        $this->assertStringNotContainsString('stat-cards--spaced', $html);
        $this->assertStringNotContainsString('class="tbu"', $html);
    }

    public function test_verified_placement_figures_appear_once_added(): void
    {
        $this->setContent('department.placement_stats', [['value' => '85%', 'label' => 'Students placed, 2025 batch']]);

        foreach (['/achievements', '/careers'] as $url) {
            $this->get($url)->assertSee('stat-cards--spaced', false)->assertSee('85%')->assertSee('Students placed, 2025 batch');
        }
    }

    public function test_numbers_on_home_are_counted_from_the_data(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('<dd>2007</dd>', $html);
        $this->assertStringContainsString('<dd>'.count(config('achievements.items')).'</dd>', $html);
        $this->assertStringContainsString('<dd>'.count(config('department.recruiters')).'</dd>', $html);

        $this->setContent('department.recruiters', array_slice(config('department.recruiters'), 0, 3));
        $this->assertStringContainsString('<dd>3</dd>', $this->get('/')->getContent());
    }

    // ---- News & Student Corner ---------------------------------------------------------------

    public function test_news_page_lists_announcements_and_only_real_downloads(): void
    {
        $html = $this->get('/news')->assertOk()->getContent();

        $this->assertSame(count(config('news.announcements')), substr_count($html, '<li class="notice">'));
        $this->assertStringContainsString('href="'.route('events').'#competitions"', $html);

        // a download without a file is not listed; the newsletter section waits for its first issue
        $available = count(array_filter(config('news.downloads'), fn ($d) => filled($d['url'])));
        $this->assertSame($available, substr_count($html, '<li class="doc">'));
        $this->assertStringNotContainsString('B.Sc. IT syllabus', $html);
        $this->assertStringNotContainsString('id="newsletters"', $html);
        $this->assertStringNotContainsString('class="tbu"', $html);
    }

    public function test_downloads_and_newsletters_appear_once_added(): void
    {
        $this->setContent('news.downloads.0.url', 'https://example.org/syllabus.pdf');
        $this->setContent('news.newsletters', [['title' => 'Newsletter - Odd semester 2026', 'date' => '2026-11-30', 'url' => 'https://example.org/news.pdf']]);

        $this->get('/news')
            ->assertSee('B.Sc. IT syllabus')
            ->assertSee('href="https://example.org/syllabus.pdf"', false)
            ->assertSee('id="newsletters"', false)
            ->assertSee('Newsletter - Odd semester 2026');
    }

    public function test_student_corner_shows_projects_and_the_spyder_web_team(): void
    {
        $html = $this->get('/student-life')->assertOk()->getContent();

        $this->assertStringContainsString('Visitor Management System', $html);
        $this->assertStringContainsString('Automatic E-Certificate Generator', $html);
        $this->assertStringContainsString('SPYDER event website', $html);
        $this->assertStringContainsString('id="web-team"', $html);
        // The two website developers get featured cards; the maintainers keep the regular cards
        $this->assertSame(2, substr_count($html, '<li class="dev-card">'));
        $this->assertSame(2, substr_count($html, '<li class="team-card">'));
        $this->assertStringContainsString('Website maintainers', $html);
        foreach (['karthick-n', 'syed-riyaas-s', 'pravinth-n', 'kalaiselvi-s'] as $photo) {
            $this->assertStringContainsString("assets/images/people/{$photo}.webp", $html);
        }
    }

    // ---- Helper ---------------------------------------------------------------------------------

    public function test_site_link_turns_route_names_into_addresses(): void
    {
        $this->assertSame(route('events'), SiteLink::href('events'));
        $this->assertSame(route('events').'#schedule', SiteLink::href('events#schedule'));
        $this->assertSame('https://www.itspyder.in/', SiteLink::href('https://www.itspyder.in/'));
        $this->assertTrue(SiteLink::isExternal('https://nptel.ac.in/'));
        $this->assertFalse(SiteLink::isExternal('news#faq'));
    }

    public function test_every_announcement_link_points_to_a_real_page(): void
    {
        foreach (config('news.announcements') as $notice) {
            $url = SiteLink::href($notice['link']);
            $this->get(parse_url($url, PHP_URL_PATH))->assertOk();
        }
    }

    // ---- Event galleries: HiLARICAS and SPYDER are separate albums ---------------------------

    /** the slice of $html from the element with id="$id" to the end of its section / list */
    private function albumHtml(string $html, string $id, string $end = '</ul>'): string
    {
        $start = strpos($html, 'id="'.$id.'"');
        $this->assertNotFalse($start, $id);

        return substr($html, $start, strpos($html, $end, $start) - $start);
    }

    public function test_gallery_page_has_separate_hilaricas_and_spyder_sections(): void
    {
        $html = $this->get('/gallery')->assertOk()->getContent();
        $this->assertStringContainsString('<h2 id="gx-hilaricas-title">HiLARICAS Gallery</h2>', $html);
        $this->assertStringContainsString('<h2 id="gx-spyder-title">SPYDER Gallery</h2>', $html);
        $this->assertStringContainsString('data-gx-start="gx-album-hilaricas"', $html);
        $this->assertStringContainsString('data-gx-start="gx-album-spyder"', $html);
        // HiLARICAS first, then SPYDER, then the department photos
        $this->assertLessThan(strpos($html, 'id="spyder"'), strpos($html, 'id="hilaricas"'));
        $this->assertLessThan(strpos($html, 'id="gx-browse"'), strpos($html, 'id="spyder"'));

        $this->assertAlbumHolds($this->albumHtml($html, 'gx-album-hilaricas'), 'hilaricas', 'spyder');
        $this->assertAlbumHolds($this->albumHtml($html, 'gx-album-spyder'), 'spyder', 'hilaricas');
    }

    public function test_each_event_page_has_its_own_photo_popup(): void
    {
        foreach (['hilaricas' => 'hx-gallery', 'spyder' => 'sp-gallery'] as $event => $id) {
            $other = $event === 'spyder' ? 'hilaricas' : 'spyder';
            $html = $this->get('/'.$event)->assertOk()->getContent();
            $this->assertStringContainsString('data-pg-open="'.$id.'"', $html);
            $this->assertStringContainsString('<dialog class="pg-popup" id="'.$id.'"', $html);
            $this->assertStringContainsString('<dialog class="gx-viewer" data-gx-viewer', $html);
            $this->assertStringContainsString('js/photo-viewer.js', $html);
            $this->assertStringNotContainsString('data-pg-open="'.($event === 'spyder' ? 'hx-gallery' : 'sp-gallery').'"', $html);
            $this->assertAlbumHolds($this->albumHtml($html, $id, '</dialog>'), $event, $other);

            // the popup and viewer sit inside the page wrapper, so they use that page's colours only
            $wrapper = $event === 'spyder' ? '<div class="sp-page">' : '<div class="hx-page">';
            $this->assertLessThan(strpos($html, '<dialog class="pg-popup"'), strpos($html, $wrapper));
            $this->assertLessThan(strpos($html, '</main>'), strpos($html, '<dialog class="gx-viewer"'));
        }
        // no other page gets a popup or the viewer script
        foreach (['/', '/about', '/faculty', '/events', '/contact'] as $url) {
            $this->get($url)->assertDontSee('data-pg-open', false)->assertDontSee('js/photo-viewer.js', false);
        }
    }

    public function test_album_photos_exist_and_are_never_shared_between_events(): void
    {
        foreach (['hilaricas', 'spyder'] as $album) {
            $this->assertNotEmpty(config('gallery.'.$album));
            foreach (config('gallery.'.$album) as $photo) {
                $this->assertFileExists(public_path($photo['image']['sm']));
                $this->assertFileExists(public_path($photo['image']['lg']));
                $this->assertStringContainsStringIgnoringCase($album, $photo['caption']);
            }
        }
        $hx = collect(config('gallery.hilaricas'))->pluck('image.lg');
        $sp = collect(config('gallery.spyder'))->pluck('image.lg');
        $this->assertEmpty($hx->intersect($sp)->all());
    }

    public function test_about_page_opens_with_the_college_management(): void
    {
        $html = $this->get('/about')->assertOk()->getContent();

        // the management section comes first, before the department overview
        $mgmt = strpos($html, 'Our Management');
        $this->assertNotFalse($mgmt);
        $this->assertLessThan(strpos($html, 'Department Overview'), $mgmt);

        $members = config('management.members');
        $this->assertCount(4, $members);
        $last = 0;
        foreach ($members as $member) {
            $at = strpos($html, e($member['name']));
            $this->assertNotFalse($at, $member['name']);
            $this->assertGreaterThan($last, $at, 'members keep the official order');
            $last = $at;
            $this->assertStringContainsString(asset($member['photo']), $html);
            $this->assertFileExists(public_path($member['photo']));
            if ($member['role']) {
                $this->assertStringContainsString(e($member['role']), $html);
            }
        }
        $this->assertStringContainsString(config('management.source'), $html);
    }

    public function test_spyder_and_events_pages_show_the_gold_who_can_take_part_cards(): void
    {
        $categories = config('spyder.categories');
        $deadline = \Illuminate\Support\Carbon::parse(config('spyder.registration_deadline'));
        $this->assertFileExists(public_path('assets/images/ornaments/gold-corner.svg'));

        foreach (['/spyder', '/events'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            // one card per category + the registration-deadline card, each with its gold frame
            $this->assertSame(count($categories) + 1, substr_count($html, '<article class="gold-card'), $url);
            $this->assertSame(count($categories) + 1, substr_count($html, 'class="gold-card__frame" aria-hidden="true"'), $url);
            foreach ($categories as $category) {
                $this->assertStringContainsString(e($category['title']), $html, $url);
                $this->assertStringContainsString(e($category['dates']), $html, $url);
            }
            $this->assertStringContainsString('Last Date for Registration', $html, $url);
            $this->assertStringContainsString('<time datetime="'.$deadline->toDateString().'">'.$deadline->format('d F Y').'</time>', $html, $url);
        }
    }

    public function test_home_page_has_the_rankings_marquee_and_calendar_style_notices(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $items = config('rankings.items');

        // two copies of the list (seamless loop); the copy is hidden from screen readers
        $this->assertSame(2 * count($items), substr_count($html, '<li class="rank-card">'));
        $this->assertSame(1, substr_count($html, '<ul class="rankings__list" aria-hidden="true">'));
        foreach ($items as $item) {
            $this->assertFileExists(public_path($item['logo']));
            $this->assertSame(1, substr_count($html, 'alt="'.e($item['alt']).'"'), $item['label']);
            $this->assertStringContainsString(e($item['label']), $html);
        }
        // the strip sits right after the key facts, before the news section
        $this->assertLessThan(strpos($html, 'id="news-title"'), strpos($html, 'id="rankings-title"'));
        $this->assertGreaterThan(strpos($html, 'class="facts"'), strpos($html, 'id="rankings-title"'));

        // notices: month strip, day and year from the announcement date
        foreach (['/', '/news'] as $url) {
            $page = $this->get($url)->getContent();
            $first = config('news.announcements')[0];
            $date = \Illuminate\Support\Carbon::parse($first['date']);
            $this->assertStringContainsString('<span class="notice__month">'.$date->format('M').'</span>', $page, $url);
            $this->assertStringContainsString('<span class="notice__year">'.$date->format('Y').'</span>', $page, $url);
        }
    }

    public function test_every_research_profile_link_is_public_and_has_its_vidwan_details(): void
    {
        $people = array_merge([config('department.hod')], config('department.faculty'));
        $linked = array_filter($people, fn ($p) => ! empty($p['profile']));
        $this->assertCount(9, $linked); // HOD + the 8 staff the official page links to Vidwan

        $html = $this->get('/faculty')->assertOk()->getContent();
        foreach ($linked as $person) {
            // public profile address, never Vidwan's private /admin/ edit page
            $this->assertMatchesRegularExpression('~^https://vidwan\.inflibnet\.ac\.in/profile/\d+$~', $person['profile'], $person['name']);
            $id = (int) basename($person['profile']);
            $r = config('faculty_research.profiles.'.$id);
            $this->assertNotNull($r, 'research details stored for '.$person['name']);
            $this->assertSame('Hindusthan College of Arts and Science', $r['institution'], $person['name']);
            $this->assertNotEmpty($r['expertise'], $person['name']);

            // the card's link opens this person's panel, and the panel names the same person
            $this->assertStringContainsString('data-rp-open="rp-'.$id.'"', $html);
            $this->assertMatchesRegularExpression('~<dialog class="rp" id="rp-'.$id.'"[^>]*>.*?<h2 class="rp__name"[^>]*>'.preg_quote(e($person['name']), '~').'</h2>~s', $html);
        }
        $this->assertSame(count($linked), substr_count($html, '<dialog class="rp"'));
    }

    /** every photo of $album is in $part, none of $other */
    private function assertAlbumHolds(string $part, string $album, string $other): void
    {
        $this->assertSame(count(config('gallery.'.$album)), substr_count($part, 'data-gx-open'), $album);
        foreach (config('gallery.'.$album) as $photo) {
            $this->assertStringContainsString(asset($photo['image']['lg']), $part);
        }
        foreach (config('gallery.'.$other) as $photo) {
            $this->assertStringNotContainsString(asset($photo['image']['lg']), $part, $album.' album shows a '.$other.' photo');
        }
    }
}
