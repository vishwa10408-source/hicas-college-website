<?php

namespace App\Admin\Settings;

use App\Admin\Field;

/** Small headings, category names and the sources quoted on the website. */
class SectionSources extends SettingsPage
{
    public static function slug(): string
    {
        return 'sources';
    }

    public static function label(): string
    {
        return 'Categories & sources';
    }

    public static function icon(): string
    {
        return 'link';
    }

    public static function description(): ?string
    {
        return 'Category names used for achievements, gallery photos and HiLARICAS events, and the sources quoted on the website.';
    }

    public static function sections(): array
    {
        return [
            'rankings.title' => 'Rankings strip (Home page)',
            'management.trust' => 'Management (About page)',
            'achievements.source_url' => 'Sources',
            'achievements.categories.'.array_key_first(config('achievements.categories', ['x' => 1])) => 'Achievement categories',
            'gallery.categories.'.array_key_first(config('gallery.categories', ['x' => 1])) => 'Gallery categories',
            'hilaricas.categories.'.array_key_first(config('hilaricas.categories', ['x' => 1])) => 'HiLARICAS event categories',
        ];
    }

    public static function fields(): array
    {
        $fields = [
            Field::text('rankings.title', 'Heading')->required(),
            Field::text('rankings.group', 'Group name')->required(),
            Field::url('rankings.source', 'Source')->required(),
            Field::text('management.trust', 'Trust name')->required(),
            Field::number('management.trust_founded', 'Trust founded (year)')->required()->rules(['between:1900,2100']),
            Field::url('management.source', 'Source')->required(),
            Field::url('achievements.source_url', 'Achievements source')->required(),
            Field::url('gallery.source_url', 'Gallery source')->required(),
            Field::date('faculty_research.checked', 'Research profiles last checked on')->required(),
        ];

        foreach (['achievements', 'gallery', 'hilaricas'] as $group) {
            foreach (config("{$group}.categories", []) as $key => $label) {
                $fields[] = Field::text("{$group}.categories.{$key}", ucfirst(str_replace('-', ' ', $key)))->required()->max(50);
            }
        }

        return $fields;
    }
}
