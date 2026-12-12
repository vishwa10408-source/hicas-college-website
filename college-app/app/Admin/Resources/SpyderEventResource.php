<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Models\FestEvent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class SpyderEventResource extends Resource
{
    public static function model(): string
    {
        return FestEvent::class;
    }

    public static function slug(): string
    {
        return 'spyder-events';
    }

    public static function label(): string
    {
        return 'SPYDER events';
    }

    public static function singular(): string
    {
        return 'SPYDER event';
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
        return 'The symposium\'s competitions on the SPYDER and Events pages. Schedule, prizes and organisers stay as published.';
    }

    public static function query(): Builder
    {
        return FestEvent::query()->where('festival', 'spyder');
    }

    public static function defaults(): array
    {
        return ['festival' => 'spyder'];
    }

    public static function fields(): array
    {
        return [
            Field::text('slug', 'Web address name')->required()->max(100)->rules(['regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'])->help('e.g. "paper-presentation".'),
            Field::text('name', 'Event name')->required()->max(150),
            Field::text('kind', 'Kind')->max(100)->help('e.g. "Technical", "Non-technical".'),
            Field::icon('icon', 'Icon')->required(),
            Field::text('team', 'Team size')->max(100),
            Field::text('duration', 'Duration')->max(100),
            Field::textarea('summary', 'Summary')->max(1000),
            Field::lines('rules', 'Rules')->help('One rule per line, shown exactly as written.'),
        ];
    }

    public static function columns(): array
    {
        return ['name' => 'Event', 'kind' => 'Kind', 'team' => 'Team'];
    }

    public static function extraRules(?Model $model): array
    {
        return ['slug' => [Rule::unique('fest_events', 'slug')->where('festival', 'spyder')->ignore($model?->getKey())]];
    }

    public static function publicUrl(Model $model): ?string
    {
        return route('spyder');
    }
}
