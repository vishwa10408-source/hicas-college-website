<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\LearningResource;
use Illuminate\Database\Eloquent\Model;

class LearningResourceResource extends Resource
{
    public static function model(): string
    {
        return LearningResource::class;
    }

    public static function slug(): string
    {
        return 'learning-resources';
    }

    public static function label(): string
    {
        return 'Learning resources';
    }

    public static function singular(): string
    {
        return 'learning resource';
    }

    public static function group(): string
    {
        return 'News & events';
    }

    public static function icon(): string
    {
        return 'layers';
    }

    public static function description(): ?string
    {
        return 'Free academic resource links on the News page.';
    }

    public static function fields(): array
    {
        return [
            Field::text('title', 'Title')->required(),
            Field::textarea('text', 'Description')->max(500),
            Field::url('url', 'Web address')->required(),
            Field::icon('icon', 'Icon')->required(),
        ];
    }

    public static function columns(): array
    {
        return ['title' => 'Title', 'url' => 'Address'];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('news');
    }
}
