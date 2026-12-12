<?php

namespace App\Admin;

use App\Rules\PageTextRule;
use App\Support\PageContent;
use App\Support\SiteContent;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Builds the admin form for one page's text (Website pages > Page text & banners).
 *
 * The form is worked out from the shape of the page's content in config/pages.php:
 * text becomes a text box, lists of short items one-per-line boxes, lists of cards
 * repeating groups, 'image' a photo upload with preview, 'icon' an icon list, 'link'
 * a checked link. Field names are paths in site_settings ("pages.home.hero.title"),
 * saved with App\Admin\SettingsStore, so nothing outside the form's fields changes.
 */
final class PageEditor
{
    /** Readable names for the keys used in config/pages.php. */
    private const LABELS = [
        'title' => 'Title', 'lede' => 'Intro sentence', 'label' => 'Small heading above the title',
        'eyebrow' => 'Name in the breadcrumb', 'kicker' => 'Line above the title', 'image' => 'Photo',
        'alt' => 'Photo description (read aloud to blind visitors)', 'caption' => 'Photo caption',
        'chips' => 'Small facts under the intro', 'button' => 'Button text', 'link' => 'Link',
        'text' => 'Text', 'description' => 'Search-engine description', 'note' => 'Small print',
        'fallback' => 'Text when the number is 0', 'question' => 'Question', 'answer' => 'Answer',
        'items' => 'Items', 'icon' => 'Icon', 'tags' => 'Topics (one per line)', 'skills' => 'Skills (one per line)',
        'builds_on' => 'Builds on', 'link_text' => 'Link text', 'track' => 'Area', 'achievement' => 'Linked achievement',
        'primary_button' => 'Main button text', 'secondary_button' => 'Second button text',
    ];

    /** Section headings for the top-level parts of a page. */
    private const SECTIONS = [
        'meta' => 'Browser tab and search engines', 'hero' => 'Banner at the top of the page',
        'intro' => 'Opening screen (college name and emblem)', 'facts' => 'Programme at a glance',
        'cta' => 'Closing call to action', 'faq' => 'Questions & answers heading',
        'quick' => 'Quick access links', 'stats' => 'Numbers', 'items' => 'Questions and answers',
    ];

    private const LONG_KEYS = ['lede', 'text', 'answer', 'description', 'note', 'draft_aim', 'spotlight_text'];

    public static function exists(string $page): bool
    {
        return array_key_exists($page, PageContent::PAGES);
    }

    public static function label(string $page): string
    {
        return PageContent::PAGES[$page][0];
    }

    /** @return list<Field> */
    public static function fields(string $page): array
    {
        $fields = [];
        foreach (self::schema($page) as $key => $value) {
            self::walk($page, $value, "pages.{$page}.{$key}", (string) $key, $fields);
        }

        return $fields;
    }

    /** First field of each part => heading shown before it. */
    public static function sections(string $page): array
    {
        $sections = [];
        foreach (self::schema($page) as $key => $value) {
            $first = [];
            self::walk($page, $value, "pages.{$page}.{$key}", (string) $key, $first);
            if ($first) {
                $sections[$first[0]->name] = self::SECTIONS[$key] ?? Str::ucfirst(str_replace(['_', '-'], ' ', (string) $key));
            }
        }

        return $sections;
    }

    /** The shape of the page's content: the original file (never changes when content is edited). */
    private static function schema(string $page): array
    {
        return (array) (app(SiteContent::class)->file('pages')[$page] ?? []);
    }

    /** @param  list<Field>  $fields */
    private static function walk(string $page, mixed $value, string $path, string $key, array &$fields, string $prefix = ''): void
    {
        if (is_array($value) && ! array_is_list($value)) {
            foreach ($value as $childKey => $child) {
                $inner = in_array($key, ['meta', 'hero', 'intro'], true) || substr_count($path, '.') <= 2 ? '' : self::name((string) $key).': ';
                self::walk($page, $child, "{$path}.{$childKey}", (string) $childKey, $fields, $prefix.$inner);
            }

            return;
        }

        if (is_array($value)) {
            $fields[] = self::listField($page, $value, $path, $key, $prefix);

            return;
        }

        $fields[] = self::scalarField($page, $value, $path, $key, $prefix.self::name($key));
    }

    private static function listField(string $page, array $items, string $path, string $key, string $prefix): Field
    {
        $label = $prefix.self::name($key);

        if ($items === [] || ! is_array($items[0])) {
            return Field::lines($path, $label)->rules([new PageTextRule($page)])->help('One per line.');
        }

        $subKeys = array_values(array_unique(array_merge(...array_map('array_keys', $items))));
        $subs = [];
        $hasImage = false;
        foreach ($subKeys as $subKey) {
            $sample = collect($items)->pluck($subKey)->first(fn ($v) => $v !== null);
            if (is_array($sample)) {
                $subs[] = Field::lines($subKey, self::name($subKey))->rules([new PageTextRule($page)])->help('One per line.');

                continue;
            }
            // required only when every item has it (milestone titles may be left empty on purpose)
            $allFilled = collect($items)->every(fn ($item) => filled($item[$subKey] ?? null));
            $sub = self::scalarField($page, $allFilled ? $sample : '', $subKey, $subKey, self::name($subKey), $path);
            $hasImage = $hasImage || $sub->type === 'image';
            $subs[] = $sub;
        }

        $field = Field::repeater($path, $label)->fields($subs);

        // photo sets are part of the page layout: their photos can be replaced, not added or removed
        return $hasImage
            ? $field->fixed()->help('Replace a photo by choosing a new file under it.')
            : $field->help('Change, remove or add items. Leave the empty item at the end blank to add nothing.');
    }

    private static function scalarField(string $page, mixed $value, string $path, string $key, string $label, ?string $listPath = null): Field
    {
        $required = in_array($key, ['title', 'question', 'eyebrow', 'description'], true) && filled($value);

        if ($key === 'icon') {
            return Field::icon($path, $label)->required();
        }
        if ($key === 'image' || str_ends_with($key, '_image')) {
            return Field::image($path, $label)->required()->folder('pages', 1600)
                ->help('JPG, PNG or WebP, up to 5 MB. Choose a new file to replace the photo; it is resized and saved as WebP.');
        }
        if ($key === 'link') {
            return Field::text($path, $label)->required(filled($value))->max(500)->rules([new PageTextRule($page, link: true)])
                ->help('A page of this site such as "events" or "news#downloads", an https:// address, mailto:/tel:, or {admissions_url} / {certificate_url}.'.(filled($value) ? '' : ' Leave empty for no link.'));
        }
        if ($key === 'achievement') {
            return Field::text($path, $label)->max(100)->rules([Rule::exists('achievements', 'slug')])
                ->help('Optional: the web address name of an Achievements entry (e.g. "mass-green-2019"). Its title and description are used when the boxes above are empty.');
        }
        if ($key === 'track' && $listPath !== null) {
            $tracks = (array) config(preg_replace('/\.roles$/', '.tracks', $listPath), []);

            return Field::select($path, $label)->required()->options($tracks);
        }
        if (is_int($value)) {
            return Field::number($path, $label);
        }

        $long = in_array($key, self::LONG_KEYS, true) || str_ends_with($key, '_lede') || mb_strlen((string) $value) > 110
            || str_contains((string) $value, "\n");   // a one-line box would drop the line break
        $field = ($long ? Field::textarea($path, $label)->max(3000) : Field::text($path, $label)->max(300))
            ->required($required)
            ->rules([new PageTextRule($page)]);

        if ($key === 'title' && str_ends_with($path, 'meta.title')) {
            $field->help('Shown in the browser tab, followed by the department name.'.($value === '' ? ' Leave empty to use the department name only.' : ''));
        }
        if ($key === 'description') {
            $field->max(300)->help('One or two sentences shown by search engines under the page title.');
        }

        return $field;
    }

    private static function name(string $key): string
    {
        return self::LABELS[$key] ?? Str::ucfirst(str_replace(['_', '-'], ' ', $key));
    }
}
