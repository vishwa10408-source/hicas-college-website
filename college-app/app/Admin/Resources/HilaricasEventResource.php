<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\FestEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class HilaricasEventResource extends Resource
{
    public static function model(): string
    {
        return FestEvent::class;
    }

    public static function slug(): string
    {
        return 'hilaricas-events';
    }

    public static function label(): string
    {
        return 'HiLARICAS events';
    }

    public static function singular(): string
    {
        return 'HiLARICAS event';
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
        return 'The cultural fest\'s events on the HiLARICAS page. General rules, teams and organisers stay as published.';
    }

    public static function query(): Builder
    {
        return FestEvent::query()->where('festival', 'hilaricas');
    }

    public static function defaults(): array
    {
        return ['festival' => 'hilaricas'];
    }

    public static function fields(): array
    {
        return [
            Field::text('code', 'Event code')->max(10)->help('As in the brochure, e.g. "E01".'),
            Field::text('slug', 'Web address name')->required()->max(100)->rules(['regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'])->help('Also names the event artwork file: assets/images/hilaricas/events/<name>.webp'),
            Field::text('name', 'Event name')->required()->max(150),
            Field::text('subtitle', 'Subtitle')->max(150),
            Field::text('english', 'English name (for Tamil events)')->max(150),
            Field::text('lang', 'Language code (for Tamil events)')->max(10)->help('e.g. "ta".'),
            Field::select('category', 'Category')->required()->options(config('hilaricas.categories', [])),
            Field::select('stage', 'Stage')->required()->options(['On-stage' => 'On-stage', 'Off-stage' => 'Off-stage']),
            Field::text('time', 'Time')->max(100),
            Field::text('team', 'Team size')->max(100),
            Field::text('duration', 'Duration')->max(100),
            Field::text('topic', 'Topic'),
            Field::lines('rules', 'Rules')->help('One rule per line, shown exactly as written.'),
            Field::select('fit', 'Artwork fit')->options(['contain' => 'Show the whole artwork (contain)'])->help('Leave empty to fill the card (default).'),
            Field::lines('prizes', 'Prizes (₹)')->integers()->help('One amount per line in rupees, first prize first, e.g. 3000.'),
        ];
    }

    public static function columns(): array
    {
        return ['code' => 'Code', 'name' => 'Event', 'category' => 'Category', 'stage' => 'Stage'];
    }

    public static function searchable(): array
    {
        return ['name', 'code', 'english'];
    }

    public static function filters(): array
    {
        return ['category' => ['Category', config('hilaricas.categories', [])]];
    }

    public static function extraRules(?Model $model): array
    {
        return ['slug' => [Rule::unique('fest_events', 'slug')->where('festival', 'hilaricas')->ignore($model?->getKey())]];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('hilaricas');
    }
}
