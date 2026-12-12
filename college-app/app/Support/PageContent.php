<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\HtmlString;

/**
 * The fixed wording of a public page (banner, headings, intro sentences, page photos),
 * stored in the database as site_settings group "pages" and edited in the admin panel.
 *
 * In a template:
 *     $page = PageContent::for('faculty', ['faculty_count' => $teamSize]);
 *     {{ $page->t('hero.title') }}          escaped text with {tokens} filled in and **bold** / *em* / [link](page)
 *     {{ $page->plain('hero.image_alt') }}  the same as plain text (for alt="", <title>, meta tags)
 *     $page->get('focus.items')             the raw value (lists for @foreach)
 *
 *     @include('partials.page-hero', $page->hero())
 *
 * Tokens such as {department} or {spyder_date} are facts stored elsewhere (Department profile,
 * SPYDER details, the lists), so a fact is typed once and every page shows the current value.
 * Everything is HTML-escaped; only the three markup forms above produce HTML.
 */
final class PageContent
{
    /**
     * Every editable page: key => [admin label, public route, page-only tokens].
     * Page-only tokens are numbers the template counts itself (e.g. faculty incl. the HOD).
     */
    public const PAGES = [
        'home' => ['Home', 'home', []],
        'about' => ['About the Department', 'about', []],
        'faq' => ['Frequently asked questions (Home and Programme)', 'home', []],
        'programme' => ['Programme', 'programme', []],
        'faculty' => ['Faculty', 'faculty', ['faculty_count']],
        'facilities' => ['Labs & Facilities', 'facilities', []],
        'events' => ['Events', 'events', []],
        'spyder' => ['SPYDER page', 'spyder', []],
        'hilaricas' => ['HiLARICAS page', 'hilaricas', []],
        'gallery' => ['Gallery', 'gallery', ['photo_count']],
        'achievements' => ['Achievements', 'achievements', ['first_year', 'last_year', 'best_department_year']],
        'student-life' => ['Student Corner', 'student-life', ['project_count', 'organiser_count']],
        'careers' => ['Placements & Careers', 'careers', []],
        'news' => ['News & Resources', 'news', ['announcement_count', 'download_count', 'resource_count']],
        'contact' => ['Contact', 'contact', []],
    ];

    /** Tokens whose value is a web address (allowed as a whole link value). */
    public const URL_TOKENS = ['source_url', 'admissions_url', 'college_url', 'certificate_url', 'management_source'];

    private const TOKEN = '/\{([a-z0-9_]+)\}/';

    /** @var array<string, array{0: int, 1: int}|null> */
    private static array $sizes = [];

    private array $content;

    private array $tokens;

    private function __construct(public readonly string $page, array $tokens)
    {
        $this->content = (array) config('pages.'.$page, []);
        $this->tokens = array_map(fn ($v) => (string) $v, $tokens + self::defaultTokens());
    }

    public static function for(string $page, array $tokens = []): self
    {
        return new self($page, $tokens);
    }

    /** Raw stored value (arrays for lists). */
    public function get(string $path, mixed $default = null): mixed
    {
        return Arr::get($this->content, $path, $default);
    }

    /** Escaped text of the value at $path, tokens filled in, markup applied. */
    public function t(string $path, string $em = 'em'): HtmlString
    {
        return $this->format((string) $this->get($path, ''), $em);
    }

    /** Plain text (no HTML) of the value at $path, for attributes and meta tags. */
    public function plain(string $path): string
    {
        return $this->plainText((string) $this->get($path, ''));
    }

    /**
     * Escapes $text, fills in tokens and turns **bold**, *em* and [text](link) into HTML.
     * $em: the tag used for *...*, e.g. 'span class="ry-shine"'.
     */
    public function format(?string $text, string $em = 'em'): HtmlString
    {
        $text = (string) $text;
        // tokens become placeholders first, so a value containing * or [ ] is never read as markup
        $values = [];
        $text = preg_replace_callback(self::TOKEN, function ($m) use (&$values) {
            if (! array_key_exists($m[1], $this->tokens)) {
                return $m[0];
            }
            $values[] = $this->tokens[$m[1]];

            return "\x01".(count($values) - 1)."\x02";
        }, $text);

        $html = e($text);
        $restore = fn (string $s, bool $escape) => preg_replace_callback("/\x01(\d+)\x02/", fn ($m) => $escape ? e($values[$m[1]]) : $values[$m[1]], $s);

        $html = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) use ($restore) {
            $link = trim(html_entity_decode($restore($m[2], false), ENT_QUOTES | ENT_HTML5));
            $href = self::href($link);
            if ($href === null) {
                return $m[1];
            }
            $external = SiteLink::isExternal($link);

            return '<a href="'.e($href).'"'.($external ? ' target="_blank" rel="noopener"' : '').'>'.$m[1].'</a>';
        }, $html);

        $tag = trim($em);
        $close = strtok($tag, ' ');
        $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);
        $html = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/s', '<'.$tag.'>$1</'.$close.'>', $html);

        return new HtmlString($restore($html, true));
    }

    /** $text with tokens filled in and markup removed. */
    public function plainText(?string $text): string
    {
        $text = preg_replace('/\[([^\]]+)\]\([^)\s]+\)/', '$1', (string) $text);
        $text = preg_replace('/\*\*(.+?)\*\*/s', '$1', $text);
        $text = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/s', '$1', $text);

        return preg_replace_callback(self::TOKEN, fn ($m) => $this->tokens[$m[1]] ?? $m[0], $text);
    }

    /** A link value ('events#schedule', 'https://...', '{admissions_url}') as an address. */
    public function link(string $path): ?string
    {
        return self::href($this->plainText((string) $this->get($path, '')));
    }

    /**
     * The values for partials.page-hero. A chip whose number is 0 shows its 'fallback'
     * text instead (or is left out when there is none).
     */
    public function hero(): array
    {
        $chips = [];
        foreach ((array) $this->get('hero.chips', []) as $chip) {
            $text = (string) ($chip['text'] ?? '');
            preg_match_all(self::TOKEN, $text, $m);
            $empty = collect($m[1])->contains(fn ($t) => in_array($this->tokens[$t] ?? '', ['', '0'], true));
            if ($empty || trim($text) === '') {
                $text = (string) ($chip['fallback'] ?? '');
            }
            if (trim($text) !== '') {
                $chips[] = ['icon' => Icons::exists((string) ($chip['icon'] ?? '')) ? $chip['icon'] : 'check', 'text' => $this->format($text)];
            }
        }

        return [
            'eyebrow' => $this->plain('hero.eyebrow'),
            'title' => $this->t('hero.title'),
            'lede' => $this->t('hero.lede'),
            'image' => $this->get('hero.image'),
            'chips' => $chips,
        ];
    }

    /** ' width="760" height="507"' for an image under public/ (empty when unknown). */
    public static function size(?string $path): HtmlString
    {
        $dims = self::dimensions($path);

        return new HtmlString($dims ? ' width="'.$dims[0].'" height="'.$dims[1].'"' : '');
    }

    /** @return array{0: int, 1: int}|null */
    public static function dimensions(?string $path): ?array
    {
        if (! $path) {
            return null;
        }
        if (! array_key_exists($path, self::$sizes)) {
            $file = public_path($path);
            $info = is_file($file) ? @getimagesize($file) : false;
            self::$sizes[$path] = $info ? [$info[0], $info[1]] : null;
        }

        return self::$sizes[$path];
    }

    /** The larger copy of a two-size photo (NAME-sm.webp -> NAME-lg.webp), when it exists. */
    public static function large(?string $path): ?string
    {
        if (! $path || ! str_ends_with($path, '-sm.webp')) {
            return null;
        }
        $lg = substr($path, 0, -8).'-lg.webp';

        return is_file(public_path($lg)) ? $lg : null;
    }

    /** Address for a link value, or null when it does not point anywhere valid. */
    public static function href(string $link): ?string
    {
        $link = trim($link);
        if (preg_match('~^https?://\S+$~i', $link)) {
            return $link;
        }
        if (preg_match('~^([a-z0-9-]+)(#[A-Za-z0-9_-]+)?$~', $link, $m) && Route::has($m[1]) && ! str_starts_with($m[1], 'admin')) {
            return SiteLink::href($link);
        }

        return null;
    }

    /** Token names a page may use (for the admin form check). */
    public static function tokenNames(string $page): array
    {
        return array_merge(array_keys(self::defaultTokens()), self::PAGES[$page][2] ?? []);
    }

    /**
     * Facts available on every page, from the other content (all from the database).
     *
     * @return array<string, string|int|null>
     */
    public static function defaultTokens(): array
    {
        $dept = (array) config('department', []);
        $facts = (array) ($dept['programme_facts'] ?? []);
        $contact = (array) ($dept['contact'] ?? []);
        $spyder = (array) config('spyder', []);
        $achievements = collect(config('achievements.items', []));
        $spyderPhotos = collect(config('gallery.spyder', []));

        try {
            $spyderDate = filled($spyder['date'] ?? null) ? Carbon::parse($spyder['date'], 'Asia/Kolkata') : null;
        } catch (\Throwable) {
            $spyderDate = null;
        }

        return [
            'department' => $dept['name'] ?? null,
            'short_name' => $dept['short_name'] ?? null,
            'college' => $dept['college'] ?? null,
            'city' => $dept['city'] ?? null,
            'programme' => $dept['programme'] ?? null,
            'programme_short' => $dept['programme_short'] ?? null,
            'pg_programme' => $dept['pg_programme'] ?? null,
            'department_founded' => $dept['department_founded'] ?? null,
            'college_founded' => $dept['college_founded'] ?? null,
            'trust_founded' => $dept['trust_founded'] ?? null,
            'graduates_per_year' => $dept['graduates_per_year'] ?? null,
            'graduates' => rtrim((string) ($dept['graduates_per_year'] ?? ''), '+'),
            'duration' => $facts['duration'] ?? null,
            'duration_phrase' => $facts['duration_phrase'] ?? null,
            'semesters' => $facts['semesters'] ?? null,
            'level' => $facts['level'] ?? null,
            'affiliation' => $facts['affiliation'] ?? null,
            'address' => $contact['address'] ?? null,
            'postcode' => $contact['postcode'] ?? null,
            'phone' => $contact['phone'] ?? null,
            'spyder_email' => $contact['spyder_email'] ?? null,
            'source_url' => $dept['source_url'] ?? null,
            'admissions_url' => $dept['links']['admissions'] ?? null,
            'college_url' => $dept['links']['college'] ?? null,
            'trust' => config('management.trust'),
            'management_source' => config('management.source'),
            'spyder_name' => $spyder['name'] ?? null,
            'spyder_edition' => $spyder['edition'] ?? null,
            'spyder_tagline' => $spyder['tagline'] ?? null,
            'spyder_tagline_lower' => strtolower((string) ($spyder['tagline'] ?? '')),
            'spyder_organiser' => $spyder['organiser'] ?? null,
            'spyder_venue' => $spyder['venue'] ?? null,
            'spyder_date' => $spyderDate?->format('j F Y'),
            'spyder_date_short' => $spyderDate?->format('j M Y'),
            'spyder_event_count' => count($spyder['events'] ?? []),
            'spyder_editions' => $spyderPhotos->pluck('year')->unique()->count(),
            'first_spyder_year' => $spyderPhotos->min('year'),
            'certificate_url' => $spyder['certificate_url'] ?? null,
            'hilaricas_name' => config('hilaricas.name'),
            'hilaricas_edition' => config('hilaricas.edition'),
            'achievement_count' => $achievements->count(),
            'first_achievement_year' => substr((string) $achievements->min('date'), 0, 4),
            'recruiter_count' => count($dept['recruiters'] ?? []),
        ];
    }
}
