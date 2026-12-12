<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Recruiter;
use Illuminate\Database\Eloquent\Model;

class RecruiterResource extends Resource
{
    public static function model(): string
    {
        return Recruiter::class;
    }

    public static function slug(): string
    {
        return 'recruiters';
    }

    public static function label(): string
    {
        return 'Recruiters';
    }

    public static function singular(): string
    {
        return 'recruiter';
    }

    public static function group(): string
    {
        return 'Media & recognition';
    }

    public static function icon(): string
    {
        return 'briefcase';
    }

    public static function description(): ?string
    {
        return '"Where our alumni work" logos on the Home and Careers pages. Without a logo the company name is shown.';
    }

    public static function fields(): array
    {
        return [
            Field::text('name', 'Company name')->required()->max(150),
            Field::image('logo', 'Logo')->folder('recruiters', 400)->help('A wide logo on a transparent or white background (PNG or WebP).'),
        ];
    }

    public static function columns(): array
    {
        return ['logo' => 'Logo', 'name' => 'Company'];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('careers');
    }
}
