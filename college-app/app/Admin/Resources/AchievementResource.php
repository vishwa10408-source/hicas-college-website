<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\Achievement;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class AchievementResource extends Resource
{
    public static function model(): string
    {
        return Achievement::class;
    }

    public static function slug(): string
    {
        return 'achievements';
    }

    public static function label(): string
    {
        return 'Achievements';
    }

    public static function singular(): string
    {
        return 'achievement';
    }

    public static function group(): string
    {
        return 'Media & recognition';
    }

    public static function icon(): string
    {
        return 'trophy';
    }

    public static function description(): ?string
    {
        return 'The Achievements page (newest first) and the achievement highlights on the Home page.';
    }

    public static function fields(): array
    {
        return [
            Field::text('slug', 'Web address name')->required()->max(100)->rules(['regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'])->help('Lower-case letters, digits and dashes, e.g. "sih-2025-internal". Used in links such as achievements#sih-2025-internal.'),
            Field::date('date', 'Date')->required(),
            Field::select('category', 'Category')->required()->options(config('achievements.categories', [])),
            Field::text('title', 'Title')->required(),
            Field::text('result', 'Result')->help('e.g. "First prize".'),
            Field::textarea('people', 'Students / people')->max(1000),
            Field::textarea('event', 'Event')->max(1000),
            Field::textarea('text', 'Description')->max(2000),
            Field::imagepair('image', 'Photo')->required()->folder('achievements')->help('Saved in two sizes automatically (card and full-screen view).'),
        ];
    }

    public static function columns(): array
    {
        return ['image' => 'Photo', 'date' => 'Date', 'title' => 'Title', 'category' => 'Category'];
    }

    public static function searchable(): array
    {
        return ['title', 'people', 'event', 'slug'];
    }

    public static function filters(): array
    {
        return ['category' => ['Category', config('achievements.categories', [])]];
    }

    public static function extraRules(?Model $model): array
    {
        return ['slug' => [Rule::unique('achievements', 'slug')->ignore($model?->getKey())]];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('achievements').'#'.$model->slug;
    }
}
