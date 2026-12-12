<?php

namespace Tests\Feature;

use Illuminate\Support\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

/**
 * The HiLARICAS cultural fest page (/hilaricas) and its data file, config/hilaricas.php.
 */
class HilaricasPageTest extends TestCase
{
    // pages are built from the database, filled with the real content (DatabaseSeeder -> ContentSeeder)
    use RefreshDatabase;
    use SeedsSiteContent;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_event_data_is_complete_and_has_no_duplicates(): void
    {
        $events = collect(config('hilaricas.events'));
        $categories = array_keys(config('hilaricas.categories'));

        $this->assertCount(16, $events);                       // codes H01-H16 in the official brochure
        $this->assertSame($events->count(), $events->pluck('slug')->unique()->count());
        $this->assertSame($events->count(), $events->pluck('code')->unique()->count());

        foreach ($events as $event) {
            $this->assertContains($event['category'], $categories, $event['slug']);
            $this->assertCount(3, $event['prizes'], $event['slug']);
            $this->assertFileExists(public_path("assets/images/hilaricas/events/{$event['slug']}.webp"));
        }

        foreach (config('hilaricas.teams') as $team) {
            $this->assertFileExists(public_path($team['photo'].'-sm.webp'));
            $this->assertFileExists(public_path($team['photo'].'-lg.webp'));
        }
        foreach (['hero_video', 'video'] as $key) {
            $this->assertFileExists(public_path(config("hilaricas.media.$key")));
        }
    }

    public function test_page_lists_every_event_with_its_details(): void
    {
        $html = $this->get('/hilaricas')->assertOk()->getContent();

        $this->assertSame(16, substr_count($html, 'class="hx-card"'));
        $this->assertSame(16, substr_count($html, '<details class="hx-more">'));
        foreach (['Group Dance', 'Fashion Show', 'Pencil Sketching', 'Reels', 'Photography', 'Nail Art', 'Facial Painting',
            'Rangoli', 'Mehandi', 'Web Designing', 'Quiz', 'Tamil Poetry Competition', 'Tamil Speech Competition',
            'Dumb Charades', 'Adaptune', 'Paattukuu Paattu'] as $name) {
            $this->assertStringContainsString($name, $html);
        }

        // filters: All + one button per category
        $this->assertSame(1 + count(config('hilaricas.categories')), substr_count($html, 'type="button" data-filter='));
        // prize total counted from the data (1,85,000 for the 2026 brochure)
        $this->assertStringContainsString('₹1,85,000', $html);
    }

    public function test_a_past_edition_is_not_shown_as_upcoming_and_has_no_registration_link(): void
    {
        Carbon::setTestNow('2026-12-11 10:00:00');
        $html = $this->get('/hilaricas')->getContent();

        $this->assertStringContainsString('Registration for this edition has closed', $html);
        $this->assertStringNotContainsString('Upcoming', $html);
        $this->assertStringNotContainsString('forms.gle', $html);
    }

    public function test_an_upcoming_edition_is_marked_upcoming(): void
    {
        Carbon::setTestNow('2026-02-01 10:00:00');
        $html = $this->get('/hilaricas')->getContent();

        $this->assertStringContainsString('Upcoming', $html);
        $this->assertStringNotContainsString('Registration for this edition has closed', $html);
    }

    public function test_page_is_linked_from_the_menu_and_the_events_page(): void
    {
        $this->get('/')->assertSee('href="'.route('hilaricas').'"', false);
        $this->get('/events')->assertSee('href="'.route('hilaricas').'"', false);
    }

    public function test_organisers_are_shown_with_their_photos(): void
    {
        $this->get('/hilaricas')
            ->assertOk()
            ->assertSee('assets/images/hilaricas/organisers/patron-ponnusamy.webp', false)
            ->assertSee('assets/images/hilaricas/organisers/coordinator-saravanan.webp', false)
            ->assertSee('Dr. A. Ponnusamy, Patron of HiLARICAS', false)
            ->assertSee('Dr. V. Saravanan, Co-ordinator of HiLARICAS', false);

        foreach (config('hilaricas.organisers') as $person) {
            $this->assertFileExists(public_path($person['photo']));
        }
    }

    public function test_about_section_opens_with_the_campus_photo_and_the_official_introduction(): void
    {
        $html = $this->get('/hilaricas')->assertOk()->getContent();
        $about = substr($html, strpos($html, 'id="about"'));
        // the photo and introduction come first in the About section, before the existing content
        $this->assertLessThan(strpos($about, 'A spectacular cultural extravaganza'), strpos($about, 'class="container hx-showcase"'));
        $this->assertStringContainsString('campus-aerial.jpg', $about);
        $this->assertFileExists(public_path(config('hilaricas.intro_photo.src')));
        $this->assertStringContainsString('Hosted by the prestigious <strong>Hindusthan College of Arts &amp; Science</strong>, <img class="hx-inline-logo"', $about);
        $this->assertStringContainsString('renewed appreciation for cultural and artistic expression.', $about);
        $this->assertStringNotContainsString(':college', $about);
        $this->assertStringNotContainsString(':logo', $about);
    }
}
