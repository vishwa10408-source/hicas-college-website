<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Module 2: the public website served by Laravel.
 * Checks every page loads with the shared layout, and that old .html links redirect.
 */
class PublicPagesTest extends TestCase
{
    /** Every public URL with the route name we expect to be highlighted in the menu (or null). */
    public static function pages(): array
    {
        return [
            'home' => ['/', 'Hindusthan College of Arts & Science, Coimbatore | Since 1998'],
            'about' => ['/about', 'About Hindusthan | Hindusthan College'],
            'academics' => ['/academics', null],
            'achievements' => ['/achievements', null],
            'admissions' => ['/admissions', null],
            'alumni' => ['/alumni', null],
            'announcements' => ['/announcements', null],
            'calendar' => ['/calendar', null],
            'campus-life' => ['/campus-life', null],
            'college-life' => ['/college-life', null],
            'contact' => ['/contact', 'Contact Us | Hindusthan College'],
            'departments' => ['/departments', null],
            'events' => ['/events', null],
            'facilities' => ['/facilities', null],
            'gallery' => ['/gallery', null],
            'highlights' => ['/highlights', null],
            'placements' => ['/placements', null],
            'search' => ['/search', null],
            'student-life' => ['/student-life', null],
            'department: administration' => ['/departments/administration', null],
            'department: computer-science' => ['/departments/computer-science', null],
            'department: physical-education' => ['/departments/physical-education', null],
            'department: student-affairs' => ['/departments/student-affairs', null],
            'event 1' => ['/events/1', 'Aarohan 2026 | Hindusthan College'],
            'event 2' => ['/events/2', null],
            'event 3' => ['/events/3', null],
            'event 4' => ['/events/4', null],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_loads_with_shared_layout(string $url, ?string $expectedTitle): void
    {
        $response = $this->get($url);

        $response->assertOk();
        $response->assertSee('<header class="site-header', false);
        $response->assertSee('css/style.css', false);
        $response->assertSee('js/script.js', false);

        // No link to OUR site (relative, or starting with our own address) should still
        // point at an old .html page. External sites like hindusthan.net/index.html are fine.
        $ownSite = preg_quote(url('/').'/', '/');
        $this->assertDoesNotMatchRegularExpression(
            '/(href|src)=["\'](\/|'.$ownSite.')?[A-Za-z0-9\/_-]+\.html/',
            $response->getContent(),
            "Found an old .html link on {$url}"
        );

        if ($expectedTitle !== null) {
            $response->assertSee('<title>'.e($expectedTitle).'</title>', false);
        }
    }

    public function test_footer_is_shown_except_on_about_and_academics(): void
    {
        $this->get('/contact')->assertSee('<footer class="site-footer">', false);
        $this->get('/events/1')->assertSee('<footer class="site-footer">', false);

        // These two pages had their footer commented out in the original site.
        // The old footer markup is still there INSIDE an HTML comment (kept on purpose),
        // so check only the visible HTML, with comments removed.
        foreach (['/about', '/academics'] as $url) {
            $visibleHtml = $this->withoutHtmlComments($this->get($url)->getContent());
            $this->assertStringNotContainsString('<footer class="site-footer">', $visibleHtml, $url);
        }
    }

    private function withoutHtmlComments(string $html): string
    {
        return preg_replace('/<!--.*?-->/s', '', $html);
    }

    public function test_mobile_menu_button_is_hidden_only_where_the_original_hid_it(): void
    {
        $this->get('/contact')->assertSee('class="menu-toggle"', false);

        $this->get('/events')->assertDontSee('class="menu-toggle"', false);
        $this->get('/departments')->assertDontSee('class="menu-toggle"', false);
    }

    public function test_current_page_is_highlighted_in_menu(): void
    {
        // \s+ allows any spacing between attributes (browsers ignore extra spaces).
        $this->assertMatchesRegularExpression(
            '/class="active"\s+aria-current="page"\s+href="'.preg_quote(route('about'), '/').'"/',
            $this->get('/about')->getContent()
        );

        $this->assertMatchesRegularExpression(
            '/class="home-link active"\s+aria-current="page"/',
            $this->get('/')->getContent()
        );

        // Detail pages highlight nothing, same as the original site.
        $this->get('/events/1')->assertDontSee('aria-current="page"', false);
    }

    public function test_home_page_starts_with_transparent_header_and_college_logo(): void
    {
        $this->get('/')
            ->assertSee('<header class="site-header ">', false)
            ->assertSee('alt="Hindusthan College" class="college-logo"', false);

        $this->get('/contact')
            ->assertSee('<header class="site-header scrolled">', false);
    }

    public function test_unknown_pages_show_custom_404(): void
    {
        foreach (['/no-such-page', '/departments/unknown', '/events/99'] as $url) {
            $this->get($url)
                ->assertNotFound()
                ->assertSee('Page not found')
                ->assertSee('<header class="site-header', false);
        }
    }

    public static function legacyUrls(): array
    {
        return [
            ['/index.html', '/'],
            ['/about.html', '/about'],
            ['/events/1.html', '/events/1'],
            ['/departments/computer-science.html', '/departments/computer-science'],
            ['/events.html?category=Sports', '/events?category=Sports'],
        ];
    }

    #[DataProvider('legacyUrls')]
    public function test_old_html_urls_redirect_permanently(string $old, string $new): void
    {
        $this->get($old)->assertStatus(301)->assertRedirect(url($new));
    }

    public function test_legacy_redirect_cannot_send_visitors_to_another_site(): void
    {
        foreach (['//evil.example.html', '/evil.example.html', '/a/../b.html'] as $url) {
            $response = $this->get($url);

            $location = $response->headers->get('Location');
            if ($location !== null) {
                $this->assertStringStartsWith(url('/'), $location, "Unsafe redirect for {$url}");
            } else {
                $response->assertNotFound();
            }
        }
    }
}
