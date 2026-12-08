<?php

namespace Tests\Feature;

use Illuminate\Testing\TestResponse;
use Tests\TestCase;

/**
 * The redesigned home page (About-page style).
 */
class HomePageTest extends TestCase
{
    private function home(): TestResponse
    {
        return $this->get('/')->assertOk();
    }

    public function test_all_sections_are_shown_in_order(): void
    {
        $this->home()->assertSeeInOrder([
            'Hindusthan College of Arts &amp; Science',   // 1. hero
            'Latest',                                     // 2. ticker
            'A Legacy of Excellence Since 1998',          // 3. welcome
            'Knowledge Beyond Boundaries',                //    chairman quote
            'Programs That Shape Careers',                // 4. programs
            'Campus Events',                              // 5. events
            'Latest From Campus',                         //    news
            'Placements &amp; Industry Ties',             // 6. placements
            'Our Top Recruiters',
            'Moments That Define Us',                     // 7. gallery
            'Frequently Asked Questions',                 // 8. FAQ
            'Your Journey Starts Here',                   // 9. call to action
        ], false);
    }

    public function test_page_has_exactly_one_main_heading(): void
    {
        $this->assertSame(1, substr_count($this->home()->getContent(), '<h1'));
    }

    public function test_removed_content_is_gone(): void
    {
        $this->home()
            ->assertDontSee('Enter Site')                 // full-screen splash removed
            ->assertDontSee('since 1978')                 // wrong founding year
            ->assertDontSee('four decades')
            ->assertDontSee('Abdul Kalam')                // unverified quotes removed
            ->assertDontSee('Moments of pride')           // sections the user chose to drop
            ->assertDontSee('Explore our');
    }

    public function test_content_from_controller_is_listed(): void
    {
        $this->home()
            ->assertSee('B.Sc. Computer Science')
            ->assertSee('PG Diploma in Journalism')
            ->assertSee('Aarohan 2026')
            ->assertSee('Main Quadrangle')
            ->assertSee('Internal assessment schedule released')
            ->assertSee('Zoho')
            ->assertSee('Intercollegiate Athletics');
    }

    public function test_faq_questions_match_data_js_so_filters_keep_working(): void
    {
        $dataJs = file_get_contents(public_path('js/data.js'));
        $json = substr($dataJs, strpos($dataJs, '{'), strrpos($dataJs, '}') - strpos($dataJs, '{') + 1);
        $faqItems = json_decode($json, true)['faqItems'];

        $html = $this->home()->getContent();

        foreach ($faqItems as $faq) {
            $this->assertStringContainsString('<span>'.e($faq['question']).'</span>', $html, 'FAQ question missing or reworded');
        }
        foreach (['All', 'Admissions', 'Academics', 'Campus', 'Placements'] as $filter) {
            $this->assertMatchesRegularExpression('/<button type="button"[^>]*>'.$filter.'<\/button>/', $html);
        }
    }

    public function test_home_css_loads_after_shared_css(): void
    {
        $this->home()->assertSeeInOrder(['css/style.css', 'css/enhancements.css', 'css/home.css'], false);

        // Other pages must not load the home page styles.
        $this->get('/contact')->assertDontSee('css/home.css', false);
    }

    public function test_ticker_duplicate_is_hidden_from_screen_readers(): void
    {
        $html = $this->home()->getContent();

        $this->assertSame(2, substr_count($html, 'class="hp-ticker__group"'));
        $this->assertSame(1, preg_match_all('/class="hp-ticker__group"\s+aria-hidden="true"/', $html));
    }

    public function test_has_meta_description(): void
    {
        $this->home()->assertSee('<meta name="description" content="Hindusthan College of Arts &amp; Science, Coimbatore', false);
    }

    public function test_important_links_point_to_real_pages(): void
    {
        $this->home()
            ->assertSee('href="'.route('admissions').'"', false)
            ->assertSee('href="'.route('academics').'"', false)
            ->assertSee('href="'.route('about').'"', false)
            ->assertSee('href="'.route('events.show', 1).'"', false)
            ->assertSee('href="'.route('placements').'"', false)
            ->assertSee('href="'.route('gallery').'"', false);
    }
}
