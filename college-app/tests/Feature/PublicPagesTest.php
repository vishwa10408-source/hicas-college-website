<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\SeedsSiteContent;
use Tests\TestCase;

/**
 * The public B.Sc. IT department website.
 * Checks every page, the navigation, placeholders, redirects from old URLs,
 * links/images, and that the brand loader is still wired in unchanged.
 */
class PublicPagesTest extends TestCase
{
    // pages are built from the database, filled with the real content (DatabaseSeeder -> ContentSeeder)
    use RefreshDatabase;
    use SeedsSiteContent;

    /** URL => [route name, expected <title>] */
    public static function pages(): array
    {
        return [
            'home' => ['/', 'home', 'B.Sc. Information Technology | Hindusthan College of Arts &amp; Science'],
            'about' => ['/about', 'about', 'About the Department | Department of IT, Hindusthan College'],
            'programme' => ['/programme', 'programme', 'B.Sc. Information Technology Programme | Department of IT, Hindusthan College'],
            'faculty' => ['/faculty', 'faculty', 'Faculty | Department of IT, Hindusthan College'],
            'facilities' => ['/facilities', 'facilities', 'Labs &amp; Facilities | Department of IT, Hindusthan College'],
            'events' => ['/events', 'events', 'Events &amp; SPYDER Symposium | Department of IT, Hindusthan College'],
            'gallery' => ['/gallery', 'gallery', 'Photo Gallery | Department of IT, Hindusthan College'],
            'hilaricas' => ['/hilaricas', 'hilaricas', 'HiLARICAS 2026 Cultural Fest | Department of IT, Hindusthan College'],
            'spyder' => ['/spyder', 'spyder', 'SPYDER 2026 Technical Symposium | Department of IT, Hindusthan College'],
            'achievements' => ['/achievements', 'achievements', 'Achievements &amp; Placements | Department of IT, Hindusthan College'],
            'student-life' => ['/student-life', 'student-life', 'Student Corner | Department of IT, Hindusthan College'],
            'careers' => ['/careers', 'careers', 'Placements &amp; Careers | Department of IT, Hindusthan College'],
            'news' => ['/news', 'news', 'News &amp; Resources | Department of IT, Hindusthan College'],
            'contact' => ['/contact', 'contact', 'Contact | Department of IT, Hindusthan College'],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_loads_with_shared_layout(string $url, string $route, string $title): void
    {
        $html = $this->get($url)->assertOk()->getContent();

        $this->assertStringContainsString("<title>{$title}</title>", $html);
        $this->assertSame(1, substr_count($html, '<h1'), 'Each page needs exactly one <h1>.');
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('class="site-header"', $html);
        $this->assertStringContainsString('class="site-footer"', $html);
        $this->assertStringContainsString('<main id="main"', $html);
        $this->assertStringContainsString('href="#main"', $html, 'Skip link missing.');
    }

    #[DataProvider('pages')]
    public function test_current_page_is_highlighted_in_menu(string $url, string $route): void
    {
        $html = $this->get($url)->getContent();

        $this->assertMatchesRegularExpression(
            '/class="(primary-nav__link|nav-more__link)( nav-more__link--logo)? is-active"\s+aria-current="page"\s+href="'.preg_quote(route($route), '/').'"/',
            $html
        );
        $this->assertSame(1, preg_match_all('/aria-current="page"\s+href=/', $html), 'Only one menu link may be active.');
    }

    public function test_menu_has_every_page_and_a_more_menu(): void
    {
        $html = $this->get('/contact')->getContent();
        $nav = substr($html, strpos($html, '<nav class="primary-nav"'));
        $nav = substr($nav, 0, strpos($nav, '</nav>'));

        foreach (array_keys(self::pages()) as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $nav, "Menu link to {$route} missing.");
        }
        $this->assertStringContainsString('aria-controls="primary-nav"', $html, 'Mobile menu button missing.');

        // less-used pages sit in the "Quick Links" menu; its button is highlighted when one of them is open
        $this->assertMatchesRegularExpression('#<button type="button" class="primary-nav__link nav-more__btn is-active" aria-expanded="false" aria-controls="nav-more-menu">\s*Quick Links#', $html);
        $this->assertStringNotContainsString('More <', $nav);
        foreach (['facilities', 'careers', 'news', 'contact'] as $route) {
            $this->assertMatchesRegularExpression('#class="nav-more__link[^"]*"\s+(aria-current="page"\s+)?href="'.preg_quote(route($route), '#').'"#', $nav);
        }
        // Gallery moved into "More" with the new navbar; main-bar pages leave the button plain
        $this->assertStringContainsString('nav-more__btn is-active', $this->get('/gallery')->getContent());
        $this->assertStringNotContainsString('nav-more__btn is-active', $this->get('/about')->getContent());

        // the two event pages sit in the "Events" dropdown, highlighted when one of them is open
        foreach (['/hilaricas', '/spyder'] as $url) {
            $this->assertMatchesRegularExpression('#class="primary-nav__link nav-more__btn is-active" aria-expanded="false" aria-controls="nav-events-menu">\s*Events#', $this->get($url)->getContent());
        }
    }

    public function test_home_page_opens_with_the_college_name_intro(): void
    {
        $html = $this->get('/')->getContent();

        $intro = strpos($html, 'class="brand-intro"');
        $this->assertNotFalse($intro, 'Brand intro section missing.');
        $this->assertLessThan(strpos($html, 'class="hero grid-bg"'), $intro, 'Intro must come before the hero.');
        $this->assertStringContainsString('<p class="brand-intro__name"><span>Hindusthan</span></p>', $html);

        // the down-arrow at the bottom of the cover scrolls to the programme hero
        $this->assertStringContainsString('class="brand-intro__scroll" href="#programme-intro"', $html);
        $this->assertStringContainsString('<section class="hero grid-bg" id="programme-intro">', $html);
        $this->assertStringContainsString('data-cursor-trail', $html);

        // the trust emblem artwork sits right under the name, before the subtitle, and exists on disk
        $name = strpos($html, 'class="brand-intro__name"');
        $art = strpos($html, 'class="brand-intro__art"');
        $this->assertNotFalse($art, 'Emblem artwork missing under the name.');
        $this->assertGreaterThan($name, $art);
        $this->assertLessThan(strpos($html, 'class="brand-intro__sub"'), $art);
        $this->assertStringContainsString('assets/images/site/hindusthan-design.webp', $html);
        $this->assertFileExists(public_path('assets/images/site/hindusthan-design.webp'));

        // the background photo and splash artwork used by the intro (referenced from site.css) must exist
        $css = file_get_contents(public_path('css/site.css'));
        foreach (['campus-green.jpg', 'gold-splash.svg', 'geometric-pattern.svg'] as $file) {
            $this->assertStringContainsString($file, $css);
            $this->assertFileExists(public_path('assets/images/site/'.$file));
        }
    }

    public function test_home_page_career_cards_have_details_and_a_filter(): void
    {
        $html = $this->get('/')->getContent();

        // eight cards, each with a title linking to the careers page, a description, skills and "Builds on"
        $this->assertSame(8, substr_count($html, '<li class="career-card"'));
        $this->assertSame(8, substr_count($html, 'class="career-card__text"'));
        $this->assertSame(8, substr_count($html, 'class="career-card__skills"'));
        $this->assertSame(8, substr_count($html, '<strong>Builds on:</strong>'));
        $this->assertSame(8, preg_match_all('#<h3 class="career-card__title"><a href="'.preg_quote(route('careers'), '#').'">#', $html));

        // filter tabs: hidden until site.js shows them, "All roles" pressed first, one tab per track
        $this->assertMatchesRegularExpression('#<div class="career-filter"[^>]*data-career-filter hidden>#', $html);
        $this->assertStringContainsString('data-track="all" aria-pressed="true"', $html);
        foreach (['development', 'infrastructure', 'data', 'security'] as $track) {
            $this->assertStringContainsString('class="career-filter__btn" data-track="'.$track.'"', $html);
            $this->assertStringContainsString('<li class="career-card" data-track="'.$track.'"', $html);
        }
    }

    public function test_content_sections_have_a_name_label_above_the_heading(): void
    {
        $expected = ['/' => 13, '/about' => 11, '/programme' => 13, '/faculty' => 5, '/facilities' => 5,
            '/events' => 8, '/gallery' => 3, '/achievements' => 3, '/student-life' => 9, '/careers' => 9,
            '/news' => 5, '/contact' => 4];   // contact: + the enquiry form section (M4)

        foreach ($expected as $url => $count) {
            $html = $this->get($url)->getContent();
            // each label sits directly before its <h2>
            $this->assertSame($count, preg_match_all('#<p class="section-label">[^<]+</p>\s*<h2#', $html), $url);
            $this->assertStringNotContainsString('class="eyebrow', $html, $url);
        }
    }

    public function test_paragraph_font_is_lexend_without_changing_the_loader_font(): void
    {
        $css = file_get_contents(public_path('css/site.css'));

        // registered under its own name and served from the project
        $this->assertStringContainsString('font-family: "Lexend Text";', $css);
        foreach (['lexend-latin.woff2', 'lexend-latin-ext.woff2', 'OFL.txt'] as $file) {
            $this->assertFileExists(public_path('fonts/lexend/'.$file));
        }

        // the loader asks for 'Lexend', which must stay unavailable (as on the old site):
        // no @font-face named exactly "Lexend" and no Google Fonts request for it
        $this->assertDoesNotMatchRegularExpression('/font-family:\s*["\']Lexend["\']\s*;/', $css);
        $this->assertStringNotContainsString('family=Lexend', $this->get('/')->getContent());
    }

    public function test_home_cover_opening_effect_waits_for_the_loader(): void
    {
        $css = file_get_contents(public_path('css/site.css'));
        $js = file_get_contents(public_path('js/site.js'));

        // site.js holds the cover with .is-waiting until the loader starts leaving (with a fallback)
        $this->assertStringContainsString('intro.classList.add("is-waiting")', $js);
        $this->assertStringContainsString('loader.classList.contains("is-leaving")', $js);
        $this->assertMatchesRegularExpression('/setTimeout\(run, \d+\)/', $js); // fallback in afterLoader()

        // while waiting the effects are off and hidden; the splashes must not get a corner
        // transform-origin (it would flip them outside the cover)
        $this->assertStringContainsString('.brand-intro.is-waiting .brand-intro__name', $css);
        $this->assertMatchesRegularExpression('/\.brand-intro__scroll \{ animation: none; opacity: 0; \}/', $css);
        $this->assertDoesNotMatchRegularExpression('/\.brand-intro::(before|after) \{[^}]*transform-origin/', $css);
    }

    // ---- The brand loader must stay exactly as it was -------------------------

    public function test_loader_files_are_loaded_before_the_site_styles(): void
    {
        $html = $this->get('/')->getContent();

        $loaderCss = strpos($html, 'css/loader.css');
        $siteCss = strpos($html, 'css/site.css');
        $this->assertNotFalse($loaderCss);
        $this->assertNotFalse($siteCss);
        $this->assertLessThan($siteCss, $loaderCss);
        $this->assertStringContainsString('js/loader.js', $html);
        $this->assertStringContainsString('<link rel="preload" as="image" href="'.asset('assets/images/hindusthan_logo.png').'">', $html);
    }

    public function test_loader_code_is_complete(): void
    {
        $css = file_get_contents(public_path('css/loader.css'));
        $js = file_get_contents(public_path('js/loader.js'));

        // A cut-off copy once dropped the end of a @keyframes block - make sure that never returns.
        $this->assertSame(substr_count($css, '{'), substr_count($css, '}'), 'Unbalanced braces in loader.css');
        foreach (['brand-loader-spin', 'brand-loader-arrive', 'brand-loader-progress', 'brand-loader-dots'] as $keyframes) {
            $this->assertStringContainsString("@keyframes {$keyframes} {", $css);
        }
        $this->assertStringContainsString('75%, 100% { content: "..."; }', $css);
        $this->assertStringContainsString('A tradition of excellence', $js);
        $this->assertStringContainsString('Preparing your experience', $js);
        $this->assertStringContainsString('/assets/images/hindusthan_logo.png', $js);
        $this->assertFileExists(public_path('assets/images/hindusthan_logo.png'));
    }

    // ---- Missing facts: left out, never faked, never shown as placeholders ------

    public function test_no_page_shows_a_placeholder_badge(): void
    {
        foreach (['/', '/about', '/programme', '/faculty', '/facilities', '/events', '/gallery',
            '/achievements', '/student-life', '/careers', '/news', '/contact'] as $url) {
            $html = $this->get($url)->getContent();
            $this->assertStringNotContainsString('class="tbu"', $html, $url);
            $this->assertStringNotContainsString('photo-slot', $html, $url);
            $this->assertDoesNotMatchRegularExpression('/to be (updated|added|confirmed)|\bTBA\b|N\/A/i', strip_tags($html), $url);
        }
    }

    public function test_unconfirmed_facts_are_left_out(): void
    {
        $this->setContent('department.programme_facts.intake', null);
        $this->setContent('department.hod.qualification', null);
        $this->setContent('department.faculty', []);

        $this->get('/programme')->assertDontSee('<dt>Intake</dt>', false)->assertSee('<dt>Duration</dt>', false);
        $this->get('/faculty')
            ->assertDontSee('<dt>Qualification</dt>', false)
            ->assertDontSee('<li class="person">', false)          // no empty faculty cards
            ->assertSee('Individual faculty profiles are coming soon');  // one short message instead
        $this->get('/contact')->assertDontSee('<dt>Office hours</dt>', false)->assertSee('Call the college office');
    }

    public function test_faculty_page_shows_the_official_faculty_list(): void
    {
        $faculty = config('department.faculty');
        $html = $this->get('/faculty')->assertOk()->getContent();

        // one portrait card per member; the HOD has the leadership card and is not repeated
        $this->assertSame(count($faculty), substr_count($html, '<li class="faculty-card">'));
        $this->assertSame(1, substr_count($html, 'Dr. V. Saravanan</p>'));
        $this->assertStringContainsString('Professor &amp; Head', $html);
        $this->assertStringContainsString((count($faculty) + 1).' faculty members', $html);
        $this->assertStringNotContainsString('Individual faculty profiles are coming soon', $html);

        foreach ($faculty as $member) {
            $this->assertStringContainsString(e($member['name']), $html);
            if ($member['photo']) {
                $this->assertFileExists(public_path($member['photo']), $member['name']);
            } else {
                // no official photo: initials instead of an empty image
                $this->assertStringContainsString('class="faculty-card__initials" aria-hidden="true">AR<', $html);
            }
        }

        // official programme facts and wording from the same college page
        $this->get('/programme')->assertSee('120 seats')->assertSee('Mathematics or Computer Science');
        $this->get('/about')->assertSee('Vision &amp; Mission', false)->assertSee('globally recognized centre of excellence');
    }

    public function test_confirmed_facts_appear_automatically(): void
    {
        $this->setContent('department.programme_facts.intake', '60 seats');
        $this->setContent('department.hod.name', 'Dr. Example Name');
        $this->setContent('department.hod.qualification', 'M.Sc., Ph.D.');
        $this->setContent('department.faculty', [
            ['name' => 'Ms. Example Teacher', 'designation' => 'Assistant Professor', 'qualification' => 'M.Sc., M.Phil.', 'specialisation' => null, 'photo' => null],
        ]);
        $this->setContent('department.contact.office_hours', 'Mon-Sat, 9:00 AM - 4:30 PM');

        $this->get('/programme')->assertSee('<dt>Intake</dt>', false)->assertSee('60 seats');
        $this->get('/about')->assertSee('Dr. Example Name');
        $this->get('/faculty')
            ->assertSee('Dr. Example Name')
            ->assertSee('M.Sc., Ph.D.')
            ->assertSee('Ms. Example Teacher')
            ->assertSee('Assistant Professor')
            ->assertDontSee('Specialisation:')                    // the empty field stays hidden
            ->assertDontSee('Individual faculty profiles are coming soon');
        $this->get('/contact')->assertSee('Mon-Sat, 9:00 AM - 4:30 PM');
    }

    public function test_fact_values_are_html_escaped(): void
    {
        $this->setContent('department.programme_facts.intake', '<script>alert(1)</script>');

        $this->get('/programme')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_dated_event_is_shown_with_its_date(): void
    {
        $this->setContent('department.events', [
            ['title' => 'Cloud Computing Workshop', 'date' => '2027-01-20', 'type' => 'Workshop', 'summary' => 'Hands-on session.'],
        ]);

        $this->get('/events')
            ->assertSee('Cloud Computing Workshop')
            ->assertSee('datetime="2027-01-20"', false)
            ->assertSee('Jan 2027');
    }

    public function test_featured_department_event_hilaricas_is_shown(): void
    {
        $html = $this->get('/events')->getContent();

        // feature block with the facts from the official post, a poster and the source link
        $this->assertStringContainsString('id="hilaricas-2026"', $html);
        $this->assertStringContainsString('Hilaricas 2026', $html);
        $this->assertStringContainsString('Infusing the Spirit of Youth', $html);
        $this->assertStringContainsString('<time datetime="2026-02-14">14 February 2026</time>', $html);
        $this->assertStringContainsString('Open Auditorium', $html);
        $this->assertStringContainsString('href="https://www.hindusthan.net/blog-details.php?id=12" target="_blank" rel="noopener"', $html);
        $this->assertFileExists(public_path('assets/images/site/hilaricas-2026.jpg'));

        // it is not repeated in the event list (which only holds other dated events); Home links to it
        $this->assertStringNotContainsString('id="calendar"', $html);
        $this->assertStringContainsString('events#hilaricas-2026', $this->get('/')->getContent());
    }

    public function test_featured_event_status_follows_its_date(): void
    {
        $this->setContent('department.featured_events.0.date', '2026-02-14');
        $this->travelTo('2026-12-09');
        $this->get('/events')->assertSee('Past event');

        $this->travelTo('2026-01-20');
        $this->get('/events')->assertSee('event-feature__status is-upcoming', false)->assertDontSee('Past event');
    }

    // ---- Links and images ------------------------------------------------------

    public function test_every_internal_link_and_image_works(): void
    {
        $base = rtrim(url('/'), '/');

        foreach (self::pages() as [$url]) {
            $html = $this->get($url)->getContent();

            preg_match_all('/href="('.preg_quote($base, '/').'[^"#]*)/', $html, $links);
            foreach (array_unique($links[1]) as $link) {
                $path = substr($link, strlen($base)) ?: '/';
                if (str_starts_with($path, '/css/') || str_starts_with($path, '/js/') || str_starts_with($path, '/assets/') || str_starts_with($path, '/fonts/')) {
                    $this->assertFileExists(public_path(ltrim($path, '/')), "Missing file {$path} (linked from {$url})");

                    continue;
                }
                $this->get($path)->assertOk();
            }

            preg_match_all('/(?:src|data-full)="'.preg_quote($base, '/').'(\/[^"]+)"/', $html, $images);
            foreach (array_unique($images[1]) as $image) {
                $this->assertFileExists(public_path(ltrim($image, '/')), "Missing image {$image} (on {$url})");
            }
        }
    }

    public function test_links_opening_a_new_tab_are_safe(): void
    {
        foreach (self::pages() as [$url]) {
            preg_match_all('/<a [^>]*target="_blank"[^>]*>/', $this->get($url)->getContent(), $matches);
            foreach ($matches[0] as $tag) {
                $this->assertStringContainsString('rel="noopener"', $tag, "Missing rel=noopener on {$url}: {$tag}");
            }
        }
    }

    public function test_old_college_site_content_is_gone(): void
    {
        foreach (self::pages() as [$url]) {
            $this->get($url)
                ->assertDontSee('Aarohan')
                ->assertDontSee('Physical Education')
                ->assertDontSee('data.js');
        }
    }

    // ---- Old addresses ---------------------------------------------------------

    public static function oldUrls(): array
    {
        return [
            ['/academics', '/programme'],
            ['/admissions', '/programme#admissions'],
            ['/placements', '/careers'],
            ['/alumni', '/careers'],
            ['/departments', '/about'],
            ['/departments/computer-science', '/about'],
            ['/events/2', '/events'],
            ['/announcements', '/news'],
            ['/calendar', '/events'],
            ['/highlights', '/achievements'],
            ['/college-life', '/student-life'],
            ['/search', '/'],
        ];
    }

    #[DataProvider('oldUrls')]
    public function test_old_url_redirects_permanently(string $old, string $new): void
    {
        $this->get($old)->assertStatus(301)->assertRedirect($new);
    }

    public function test_old_html_links_redirect_permanently(): void
    {
        $this->get('/index.html')->assertStatus(301)->assertRedirect(url('/'));
        $this->get('/contact.html')->assertStatus(301)->assertRedirect(url('contact'));
        $this->get('/about.html?ref=old')->assertStatus(301)->assertRedirect(url('about').'?ref=old');
    }

    public function test_html_redirect_cannot_send_visitors_to_another_site(): void
    {
        // "//evil.com/x.html" must never turn into a redirect to https://evil.com
        $response = $this->get('//evil.com/x.html');
        $this->assertNotSame('evil.com', parse_url((string) $response->headers->get('Location'), PHP_URL_HOST));
    }

    public function test_unknown_page_shows_branded_404_without_reflecting_html(): void
    {
        $this->get('/no-such-page-<b>x</b>')
            ->assertNotFound()
            ->assertSee('This page could not be found')
            ->assertSee('class="site-header"', false)
            ->assertDontSee('<b>x</b>', false);
    }

    // ---- Navbar ----------------------------------------------------------------------------

    public function test_navbar_shows_the_main_items_and_keeps_faculty_under_quick_links(): void
    {
        $html = $this->get('/about')->getContent();
        $main = substr($html, strpos($html, 'class="primary-nav__list"'), strpos($html, 'data-nav-more') - strpos($html, 'class="primary-nav__list"'));

        preg_match_all('/class="primary-nav__link[^"]*"[^>]*>([^<]+)</', $main, $labels);
        $this->assertSame(['Home', 'About', 'Academics'], array_map('trim', $labels[1]));

        // dropdown buttons in screen order
        preg_match_all('/aria-controls="(nav-[a-z]+-menu)">\s*([^<]+?)\s*</', $html, $buttons);
        $this->assertSame(['nav-events-menu', 'nav-more-menu'], $buttons[1]);
        $this->assertSame(['Events', 'Quick Links'], $buttons[2]);

        $events = substr($html, strpos($html, 'id="nav-events-menu"'));
        $events = substr($events, 0, strpos($events, '</ul>'));
        preg_match_all('/href="([^"]+)"/', $events, $eventLinks);
        $this->assertSame([route('hilaricas'), route('spyder')], $eventLinks[1]);

        // the Events dropdown shows only the official logos: no icons, the event name as alt text
        $this->assertStringNotContainsString('<svg', $events);
        foreach (['hilaricas-logo.webp' => 'Hi LARICAS', 'spyder-logo.webp' => 'SPYDER'] as $file => $name) {
            $this->assertStringContainsString('src="'.asset('assets/images/nav/'.$file).'" alt="'.$name.'"', $events);
            $this->assertFileExists(public_path('assets/images/nav/'.$file));
        }

        $menu = substr($html, strpos($html, 'id="nav-more-menu"'));
        foreach (['faculty', 'events', 'gallery', 'achievements', 'student-life', 'facilities', 'careers', 'news', 'contact'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $menu, "More menu misses {$route}");
        }
    }

    public function test_brand_intro_is_only_on_the_hilaricas_page(): void
    {
        $this->get('/hilaricas')->assertSee('data-hx-intro', false)->assertSee('logo-red-black.webp', false);
        foreach (['/', '/about', '/programme', '/faculty', '/spyder', '/events'] as $url) {
            $this->get($url)->assertDontSee('data-hx-intro', false)->assertDontSee('js/hilaricas.js', false);
        }
    }

    public function test_spyder_page_lists_every_spyder_event_and_no_hilaricas_content(): void
    {
        $html = $this->get('/spyder')->assertOk()->getContent();

        $this->assertSame(count(config('spyder.events')), substr_count($html, 'class="sp-card"'));
        foreach (config('spyder.events') as $event) {
            $this->assertStringContainsString(e($event['name']), $html);
        }
        // the page content (header and footer are shared by every page) has nothing of HiLARICAS
        $main = substr($html, strpos($html, '<main'), strpos($html, '</main>') - strpos($html, '<main'));
        $this->assertStringNotContainsStringIgnoringCase('hilaricas', $main);
    }

    public function test_spyder_opens_with_the_site_loader_then_its_own_loader_like_hilaricas(): void
    {
        $html = $this->get('/spyder')->assertOk()->getContent();
        // step 1: the site loader, wired in exactly as on every other page
        $this->assertStringContainsString('js/loader.js', $html);
        $this->assertStringContainsString('css/loader.css', $html);
        // step 2: the SPYDER loader, inside the page and hidden until spyder.js plays it
        $this->assertStringContainsString('<div class="sp-loader" hidden aria-hidden="true" data-sp-loader>', $html);
        $this->assertSame(1, substr_count($html, 'data-sp-loader'));
        $this->assertStringContainsString('spyder-emblem-mark-white.webp', $html);
        $this->assertStringContainsString('spyder-wordmark-white.webp', $html);
        $this->assertFileExists(public_path('assets/images/spyder/brand/spyder-emblem-mark-white.webp'));
        // it sits just under the site loader, like the HiLARICAS intro
        $this->assertMatchesRegularExpression('/\.sp-loader \{[^}]*z-index: 1990;/', file_get_contents(public_path('css/site.css')));
        $this->assertStringContainsString('siteLoader.classList.contains("is-leaving")', file_get_contents(public_path('js/spyder.js')));

        foreach (['/', '/about', '/faculty', '/hilaricas', '/events', '/contact'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('js/loader.js', false)
                ->assertDontSee('data-sp-loader', false);
        }
    }
}
