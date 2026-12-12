<?php

namespace App\Admin\Settings;

use App\Admin\Field;

class HilaricasDetails extends SettingsPage
{
    public static function slug(): string
    {
        return 'hilaricas';
    }

    public static function label(): string
    {
        return 'HiLARICAS details';
    }

    public static function group(): string
    {
        return 'SPYDER & HiLARICAS';
    }

    public static function icon(): string
    {
        return 'music';
    }

    public static function description(): ?string
    {
        return 'Key details and descriptions of the HiLARICAS cultural fest. General rules, past teams, organisers, logos and videos stay exactly as published.';
    }

    public static function publicUrl(): ?string
    {
        return route('hilaricas');
    }

    public static function sections(): array
    {
        return [
            'hilaricas.name' => 'Event details',
            'hilaricas.intro' => 'Descriptions',
            'hilaricas.registration.fee' => 'Registration',
            'hilaricas.links.website' => 'Links',
        ];
    }

    public static function fields(): array
    {
        return [
            Field::text('hilaricas.name', 'Name')->required()->max(50),
            Field::number('hilaricas.edition', 'Edition (year)')->required()->rules(['between:2000,2100']),
            Field::text('hilaricas.tagline', 'Tagline')->required(),
            Field::text('hilaricas.type', 'Type')->required(),
            Field::text('hilaricas.college', 'College')->required(),
            Field::date('hilaricas.date', 'Date')->required(),
            Field::text('hilaricas.start_time', 'Start time')->required()->max(20)->help('e.g. "9:30 AM".'),
            Field::text('hilaricas.registration_time', 'Registration time')->required()->max(20),
            Field::text('hilaricas.venue', 'Venue')->required(),
            Field::number('hilaricas.legacy_years', 'Years of legacy')->required(),
            Field::text('hilaricas.audience', 'Audience')->required()->max(50),

            Field::lines('hilaricas.intro', 'Introduction')->required()->help('One paragraph per line.'),
            Field::textarea('hilaricas.welcome', 'Welcome line')->required()->max(500),
            Field::lines('hilaricas.about', 'About')->required()->help('One paragraph per line.'),
            Field::lines('hilaricas.includes', 'The fest includes')->required()->help('One per line.'),

            Field::text('hilaricas.registration.fee', 'Registration fee')->required()->max(20),
            Field::lines('hilaricas.registration.notes', 'Registration notes')->required()->help('One per line.'),

            Field::url('hilaricas.links.website', 'Website')->required(),
            Field::url('hilaricas.links.brochure', 'Brochure')->required(),
            Field::url('hilaricas.links.instagram', 'Instagram')->required(),
            Field::url('hilaricas.links.telegram', 'Telegram')->required(),
            Field::email('hilaricas.email', 'Email')->required(),
        ];
    }
}
