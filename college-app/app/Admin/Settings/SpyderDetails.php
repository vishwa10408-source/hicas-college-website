<?php

namespace App\Admin\Settings;

use App\Admin\Field;

class SpyderDetails extends SettingsPage
{
    public static function slug(): string
    {
        return 'spyder';
    }

    public static function label(): string
    {
        return 'SPYDER details';
    }

    public static function group(): string
    {
        return 'SPYDER & HiLARICAS';
    }

    public static function icon(): string
    {
        return 'sparkles';
    }

    public static function description(): ?string
    {
        return 'Key details of the SPYDER symposium. Its categories, paper tracks, schedule, prizes, organisers and web team stay exactly as published.';
    }

    public static function publicUrl(): ?string
    {
        return route('spyder');
    }

    public static function fields(): array
    {
        return [
            Field::text('spyder.name', 'Name')->required()->max(50),
            Field::number('spyder.edition', 'Edition (year)')->required()->rules(['between:2000,2100']),
            Field::text('spyder.tagline', 'Tagline')->required(),
            Field::text('spyder.organiser', 'Organiser')->required(),
            Field::textarea('spyder.about', 'About')->required()->max(3000),
            Field::date('spyder.date', 'Date')->required(),
            Field::text('spyder.venue', 'Venue')->required(),
            Field::date('spyder.registration_deadline', 'Registration deadline')->required(),
            Field::url('spyder.registration_url', 'Registration link')->required(),
            Field::url('spyder.certificate_url', 'E-certificate link')->required(),
            Field::url('spyder.website', 'SPYDER website')->required(),
            Field::email('spyder.email', 'Email')->required(),
            Field::email('spyder.submission_email', 'Submission email')->required(),
        ];
    }
}
